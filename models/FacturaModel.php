<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';

/**
 * Modelo PDO para la gestión de facturas médicas.
 */
class FacturaModel
{
    public const ESTADOS_VALIDOS = ['Pendiente', 'Pagada', 'Anulada'];

    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    /**
     * Genera (crea) una nueva factura para una cita.
     *
     * @throws InvalidArgumentException Si el total o el estado no son válidos.
     */
    public function crear(
        int $idCita,
        float $total,
        ?string $fechaFactura = null,
        string $estado = 'Pendiente'
    ): int {
        if ($total <= 0) {
            throw new InvalidArgumentException('El total de la factura debe ser mayor que cero.');
        }

        $estadoNormalizado = self::normalizarEstado($estado);
        if ($estadoNormalizado !== 'Pendiente') {
            throw new InvalidArgumentException('Las facturas nuevas deben crearse en estado Pendiente.');
        }

        $fecha = $fechaFactura ?? date('Y-m-d');

        $transaccionPropia = !$this->pdo->inTransaction();
        if ($transaccionPropia) {
            $this->pdo->beginTransaction();
        }

        try {
            $cita = $this->pdo->prepare(
                'SELECT estado FROM citas WHERE id_cita = :id_cita FOR UPDATE'
            );
            $cita->execute([':id_cita' => $idCita]);
            $estadoCita = $cita->fetchColumn();
            if ($estadoCita === false) {
                throw new InvalidArgumentException('La cita seleccionada no existe.');
            }
            if (!in_array($estadoCita, ['Pendiente', 'Confirmada', 'Atendida'], true)) {
                throw new InvalidArgumentException('Solo se pueden facturar citas Pendientes, Confirmadas o Atendidas.');
            }

            $facturaExistente = $this->pdo->prepare(
                "SELECT id_factura
                 FROM facturas
                 WHERE id_cita = :id_cita
                   AND (estado IS NULL OR estado <> 'Anulada')
                 LIMIT 1
                 FOR UPDATE"
            );
            $facturaExistente->execute([':id_cita' => $idCita]);
            if ($facturaExistente->fetchColumn() !== false) {
                throw new RuntimeException('La cita ya tiene una factura activa.');
            }

            $stmt = $this->pdo->prepare(
                'INSERT INTO facturas (id_cita, fecha_factura, total, estado)
                 VALUES (:id_cita, :fecha_factura, :total, :estado)'
            );
            $stmt->execute([
                ':id_cita' => $idCita,
                ':fecha_factura' => $fecha,
                ':total' => $total,
                ':estado' => 'Pendiente',
            ]);

            $idFactura = (int) $this->pdo->lastInsertId();
            if ($transaccionPropia) {
                $this->pdo->commit();
            }

            return $idFactura;
        } catch (Throwable $error) {
            if ($transaccionPropia && $this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
    }

    /**
     * Obtiene una factura por su ID con información del paciente y total pagado.
     *
     * @return array<string, mixed>|null
     */
    public function obtenerPorId(int $idFactura): ?array
    {
        $sql = $this->construirConsultaConPagos(
            "c.id_paciente,
            c.id_medico,
            c.fecha AS fecha_cita,
            c.hora AS hora_cita,
            CONCAT(p.nombres, ' ', p.apellidos) AS paciente,
            p.identidad",
            'INNER JOIN pacientes p ON p.id_paciente = c.id_paciente',
            'WHERE f.id_factura = :id_factura'
        );

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_factura' => $idFactura]);
        $factura = $stmt->fetch();

        return $factura !== false ? $factura : null;
    }

    /**
     * Lista todas las facturas, con filtro opcional por estado.
     *
     * @return array<int, array<string, mixed>>
     */
    public function obtenerTodas(?string $estado = null): array
    {
        $where = '';
        $params = [];

        if ($estado !== null && trim($estado) !== '') {
            $where = 'WHERE f.estado = :estado';
            $params[':estado'] = self::normalizarEstado($estado);
        }

        $sql = $this->construirConsultaConPagos(
            "c.id_paciente,
            CONCAT(p.nombres, ' ', p.apellidos) AS paciente",
            'INNER JOIN pacientes p ON p.id_paciente = c.id_paciente',
            $where,
            'ORDER BY f.fecha_factura DESC, f.id_factura DESC'
        );

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Lista el historial de facturas de un paciente específico.
     *
     * @return array<int, array<string, mixed>>
     */
    public function listarHistorialPorPaciente(int $idPaciente): array
    {
        $sql = $this->construirConsultaConPagos(
            "c.fecha AS fecha_cita,
            c.hora AS hora_cita,
            c.motivo,
            CONCAT(m.nombres, ' ', m.apellidos) AS medico",
            'INNER JOIN medicos m ON m.id_medico = c.id_medico',
            'WHERE c.id_paciente = :id_paciente',
            'ORDER BY f.fecha_factura DESC, f.id_factura DESC'
        );

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_paciente' => $idPaciente]);

        return $stmt->fetchAll();
    }

    /**
     * Construye la consulta base de facturas incluyendo el cálculo de pagos y saldo pendiente.
     */
    private function construirConsultaConPagos(
        string $columnasExtra,
        string $joinsExtra,
        string $where = '',
        string $orderBy = ''
    ): string {
        return "SELECT
                    f.id_factura,
                    f.id_cita,
                    f.fecha_factura,
                    f.total,
                    f.estado,
                    {$columnasExtra},
                    COALESCE(pg.total_pagado, 0) AS total_pagado,
                    (f.total - COALESCE(pg.total_pagado, 0)) AS saldo_pendiente
                FROM facturas f
                INNER JOIN citas c ON c.id_cita = f.id_cita
                {$joinsExtra}
                LEFT JOIN (
                    SELECT id_factura, SUM(monto) AS total_pagado
                    FROM pagos
                    GROUP BY id_factura
                ) pg ON pg.id_factura = f.id_factura
                {$where}
                {$orderBy}";
    }

    /**
     * Actualiza todos los datos de una factura existente.
     */
    public function actualizar(
        int $idFactura,
        int $idCita,
        string $fechaFactura,
        float $total,
        string $estado
    ): bool {
        if ($total <= 0) {
            throw new InvalidArgumentException('El total de la factura debe ser mayor que cero.');
        }

        $estadoNormalizado = self::normalizarEstado($estado);
        if ($estadoNormalizado === 'Pagada') {
            $this->validarPagosSuficientes($idFactura, $total);
        }

        $sql = 'UPDATE facturas
                SET id_cita = :id_cita,
                    fecha_factura = :fecha_factura,
                    total = :total,
                    estado = :estado
                WHERE id_factura = :id_factura';

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id_cita' => $idCita,
            ':fecha_factura' => $fechaFactura,
            ':total' => $total,
            ':estado' => $estadoNormalizado,
            ':id_factura' => $idFactura,
        ]);
    }

    /**
     * Cambia el estado de una factura (Pendiente, Pagada, Anulada).
     */
    public function cambiarEstado(int $idFactura, string $estado): bool
    {
        $estadoNormalizado = self::normalizarEstado($estado);
        if ($estadoNormalizado === 'Pagada') {
            $factura = $this->pdo->prepare(
                'SELECT total FROM facturas WHERE id_factura = :id_factura'
            );
            $factura->execute([':id_factura' => $idFactura]);
            $total = $factura->fetchColumn();
            if ($total === false) {
                return false;
            }
            $this->validarPagosSuficientes($idFactura, (float) $total);
        }

        $sql = 'UPDATE facturas
                SET estado = :estado
                WHERE id_factura = :id_factura';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':estado' => $estadoNormalizado,
            ':id_factura' => $idFactura,
        ]);

        return $stmt->rowCount() > 0;
    }

    private function validarPagosSuficientes(int $idFactura, float $totalFactura): void
    {
        $stmt = $this->pdo->prepare(
            'SELECT COALESCE(SUM(monto), 0)
             FROM pagos
             WHERE id_factura = :id_factura'
        );
        $stmt->execute([':id_factura' => $idFactura]);
        $totalPagado = (float) $stmt->fetchColumn();

        if (round($totalPagado, 2) < round($totalFactura, 2)) {
            throw new InvalidArgumentException(
                'La factura solo puede marcarse como Pagada cuando los pagos registrados cubran el total.'
            );
        }
    }

    /**
     * Elimina una factura por su ID.
     */
    public function eliminar(int $idFactura): bool
    {
        $sql = 'DELETE FROM facturas WHERE id_factura = :id_factura';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_factura' => $idFactura]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Normaliza y valida el estado según el ENUM de la tabla `facturas`.
     *
     * @throws InvalidArgumentException Si el estado no es válido.
     */
    public static function normalizarEstado(string $estado): string
    {
        $clave = mb_strtolower(trim($estado), 'UTF-8');

        $mapa = [
            'pendiente' => 'Pendiente',
            'pagada' => 'Pagada',
            'pagado' => 'Pagada',
            'anulada' => 'Anulada',
            'anulado' => 'Anulada',
        ];

        if (!isset($mapa[$clave])) {
            throw new InvalidArgumentException(
                'Estado de factura inválido. Valores permitidos: ' . implode(', ', self::ESTADOS_VALIDOS)
            );
        }

        return $mapa[$clave];
    }
}
