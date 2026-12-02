<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';
require_once __DIR__ . '/FacturaModel.php';

/**
 * Modelo PDO para la gestión de pagos de facturas médicas.
 */
class PagoModel
{
    public const METODOS_VALIDOS = ['Efectivo', 'Tarjeta', 'Transferencia'];

    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    /**
     * Registra un pago para una factura y actualiza su estado a 'Pagada' si cubre el total.
     *
     * @throws InvalidArgumentException|RuntimeException Si los datos o el estado de la factura no permiten el pago.
     */
    public function registrarPago(
        int $idFactura,
        float $monto,
        string $metodoPago,
        ?string $fechaPago = null,
        bool $actualizarEstadoFactura = true
    ): int {
        if ($monto <= 0) {
            throw new InvalidArgumentException('El monto del pago debe ser mayor que cero.');
        }

        $metodoNormalizado = self::normalizarMetodoPago($metodoPago);
        $fecha = $fechaPago ?? date('Y-m-d');
        $transaccionPropia = !$this->pdo->inTransaction();

        if ($transaccionPropia) {
            $this->pdo->beginTransaction();
        }

        try {
            $stmtFactura = $this->pdo->prepare(
                'SELECT id_factura, total, estado
                 FROM facturas
                 WHERE id_factura = :id_factura'
            );
            $stmtFactura->execute([':id_factura' => $idFactura]);
            $factura = $stmtFactura->fetch();

            if ($factura === false) {
                throw new RuntimeException('La factura especificada no existe.');
            }

            if ($factura['estado'] === 'Anulada') {
                throw new RuntimeException('No se puede registrar un pago sobre una factura anulada.');
            }

            $stmtInsert = $this->pdo->prepare(
                'INSERT INTO pagos (id_factura, fecha_pago, monto, metodo_pago)
                 VALUES (:id_factura, :fecha_pago, :monto, :metodo_pago)'
            );
            $stmtInsert->execute([
                ':id_factura' => $idFactura,
                ':fecha_pago' => $fecha,
                ':monto' => $monto,
                ':metodo_pago' => $metodoNormalizado,
            ]);

            $idPago = (int) $this->pdo->lastInsertId();

            if ($actualizarEstadoFactura) {
                $this->sincronizarEstadoFactura($idFactura, (float) $factura['total'], (string) $factura['estado']);
            }

            if ($transaccionPropia) {
                $this->pdo->commit();
            }

            return $idPago;
        } catch (Throwable $e) {
            if ($transaccionPropia && $this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Obtiene un pago por su ID con datos de la factura y del paciente.
     *
     * @return array<string, mixed>|null
     */
    public function obtenerPorId(int $idPago): ?array
    {
        $sql = 'SELECT
                    pg.id_pago,
                    pg.id_factura,
                    pg.fecha_pago,
                    pg.monto,
                    pg.metodo_pago,
                    f.total AS total_factura,
                    f.estado AS estado_factura,
                    c.id_paciente,
                    CONCAT(p.nombres, \' \', p.apellidos) AS paciente
                FROM pagos pg
                INNER JOIN facturas f ON f.id_factura = pg.id_factura
                INNER JOIN citas c ON c.id_cita = f.id_cita
                INNER JOIN pacientes p ON p.id_paciente = c.id_paciente
                WHERE pg.id_pago = :id_pago';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_pago' => $idPago]);
        $pago = $stmt->fetch();

        return $pago !== false ? $pago : null;
    }

    /**
     * Lista todos los pagos registrados.
     *
     * @return array<int, array<string, mixed>>
     */
    public function obtenerTodos(): array
    {
        $sql = 'SELECT
                    pg.id_pago,
                    pg.id_factura,
                    pg.fecha_pago,
                    pg.monto,
                    pg.metodo_pago,
                    f.total AS total_factura,
                    f.estado AS estado_factura,
                    c.id_paciente,
                    CONCAT(p.nombres, \' \', p.apellidos) AS paciente
                FROM pagos pg
                INNER JOIN facturas f ON f.id_factura = pg.id_factura
                INNER JOIN citas c ON c.id_cita = f.id_cita
                INNER JOIN pacientes p ON p.id_paciente = c.id_paciente
                ORDER BY pg.fecha_pago DESC, pg.id_pago DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Lista los pagos asociados a una factura específica.
     *
     * @return array<int, array<string, mixed>>
     */
    public function listarPorFactura(int $idFactura): array
    {
        $sql = 'SELECT id_pago, id_factura, fecha_pago, monto, metodo_pago
                FROM pagos
                WHERE id_factura = :id_factura
                ORDER BY fecha_pago DESC, id_pago DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_factura' => $idFactura]);

        return $stmt->fetchAll();
    }

    /**
     * Lista el historial de pagos realizados por un paciente.
     *
     * @return array<int, array<string, mixed>>
     */
    public function listarHistorialPorPaciente(int $idPaciente): array
    {
        $sql = 'SELECT
                    pg.id_pago,
                    pg.id_factura,
                    pg.fecha_pago,
                    pg.monto,
                    pg.metodo_pago,
                    f.fecha_factura,
                    f.total AS total_factura,
                    f.estado AS estado_factura,
                    c.id_cita,
                    c.fecha AS fecha_cita
                FROM pagos pg
                INNER JOIN facturas f ON f.id_factura = pg.id_factura
                INNER JOIN citas c ON c.id_cita = f.id_cita
                WHERE c.id_paciente = :id_paciente
                ORDER BY pg.fecha_pago DESC, pg.id_pago DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_paciente' => $idPaciente]);

        return $stmt->fetchAll();
    }

    /**
     * Actualiza un registro de pago existente y sincroniza el estado de la factura.
     */
    public function actualizar(
        int $idPago,
        int $idFactura,
        string $fechaPago,
        float $monto,
        string $metodoPago
    ): bool {
        if ($monto <= 0) {
            throw new InvalidArgumentException('El monto del pago debe ser mayor que cero.');
        }

        $metodoNormalizado = self::normalizarMetodoPago($metodoPago);
        $transaccionPropia = !$this->pdo->inTransaction();

        if ($transaccionPropia) {
            $this->pdo->beginTransaction();
        }

        try {
            $pagoActual = $this->obtenerPorId($idPago);
            if ($pagoActual === null) {
                if ($transaccionPropia) {
                    $this->pdo->rollBack();
                }
                return false;
            }

            $stmt = $this->pdo->prepare(
                'UPDATE pagos
                 SET id_factura = :id_factura,
                     fecha_pago = :fecha_pago,
                     monto = :monto,
                     metodo_pago = :metodo_pago
                 WHERE id_pago = :id_pago'
            );

            $ok = $stmt->execute([
                ':id_factura' => $idFactura,
                ':fecha_pago' => $fechaPago,
                ':monto' => $monto,
                ':metodo_pago' => $metodoNormalizado,
                ':id_pago' => $idPago,
            ]);

            $this->recalcularEstadoFactura((int) $pagoActual['id_factura']);
            if ((int) $pagoActual['id_factura'] !== $idFactura) {
                $this->recalcularEstadoFactura($idFactura);
            }

            if ($transaccionPropia) {
                $this->pdo->commit();
            }

            return $ok;
        } catch (Throwable $e) {
            if ($transaccionPropia && $this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Elimina un pago por su ID y recalcula el estado de la factura asociada.
     */
    public function eliminar(int $idPago): bool
    {
        $transaccionPropia = !$this->pdo->inTransaction();

        if ($transaccionPropia) {
            $this->pdo->beginTransaction();
        }

        try {
            $stmtSelect = $this->pdo->prepare('SELECT id_factura FROM pagos WHERE id_pago = :id_pago');
            $stmtSelect->execute([':id_pago' => $idPago]);
            $row = $stmtSelect->fetch();

            if ($row === false) {
                if ($transaccionPropia) {
                    $this->pdo->rollBack();
                }
                return false;
            }

            $stmtDelete = $this->pdo->prepare('DELETE FROM pagos WHERE id_pago = :id_pago');
            $stmtDelete->execute([':id_pago' => $idPago]);
            $eliminado = $stmtDelete->rowCount() > 0;

            if ($eliminado) {
                $this->recalcularEstadoFactura((int) $row['id_factura']);
            }

            if ($transaccionPropia) {
                $this->pdo->commit();
            }

            return $eliminado;
        } catch (Throwable $e) {
            if ($transaccionPropia && $this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Cambia el estado de una factura asociada desde el flujo de pagos.
     */
    public function cambiarEstadoFactura(int $idFactura, string $estado): bool
    {
        $facturaModel = new FacturaModel($this->pdo);
        return $facturaModel->cambiarEstado($idFactura, $estado);
    }

    /**
     * Normaliza y valida el método de pago según el ENUM de la tabla `pagos`.
     *
     * @throws InvalidArgumentException Si el método de pago no es válido.
     */
    public static function normalizarMetodoPago(string $metodoPago): string
    {
        $clave = mb_strtolower(trim($metodoPago), 'UTF-8');

        $mapa = [
            'efectivo' => 'Efectivo',
            'tarjeta' => 'Tarjeta',
            'transferencia' => 'Transferencia',
        ];

        if (!isset($mapa[$clave])) {
            throw new InvalidArgumentException(
                'Método de pago inválido. Valores permitidos: ' . implode(', ', self::METODOS_VALIDOS)
            );
        }

        return $mapa[$clave];
    }

    private function recalcularEstadoFactura(int $idFactura): void
    {
        $stmt = $this->pdo->prepare('SELECT total, estado FROM facturas WHERE id_factura = :id_factura');
        $stmt->execute([':id_factura' => $idFactura]);
        $factura = $stmt->fetch();

        if ($factura === false || $factura['estado'] === 'Anulada') {
            return;
        }

        $this->sincronizarEstadoFactura($idFactura, (float) $factura['total'], (string) $factura['estado']);
    }

    private function sincronizarEstadoFactura(int $idFactura, float $totalFactura, string $estadoActual): void
    {
        if ($estadoActual === 'Anulada') {
            return;
        }

        $stmtSuma = $this->pdo->prepare(
            'SELECT COALESCE(SUM(monto), 0) AS total_pagado
             FROM pagos
             WHERE id_factura = :id_factura'
        );
        $stmtSuma->execute([':id_factura' => $idFactura]);
        $totalPagado = (float) ($stmtSuma->fetch()['total_pagado'] ?? 0);

        $nuevoEstado = $totalPagado >= $totalFactura ? 'Pagada' : 'Pendiente';

        if ($nuevoEstado !== $estadoActual) {
            $stmtUpdate = $this->pdo->prepare('UPDATE facturas SET estado = :estado WHERE id_factura = :id_factura');
            $stmtUpdate->execute([
                ':estado' => $nuevoEstado,
                ':id_factura' => $idFactura,
            ]);
        }
    }
}
