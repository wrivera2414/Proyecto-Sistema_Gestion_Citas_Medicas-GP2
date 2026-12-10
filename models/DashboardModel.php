<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';
/**
 * Modelo PDO con consultas de agregación para las métricas clave del dashboard.
 */
class DashboardModel
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    /**
     * Obtiene el total de citas programadas para una fecha (por defecto, hoy).
     */
    public function obtenerTotalCitasDelDia(?string $fecha = null): int
    {
        $fechaObjetivo = $fecha ?? date('Y-m-d');

        $sql = 'SELECT COUNT(*) AS total
                FROM citas
                WHERE fecha = :fecha';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':fecha' => $fechaObjetivo]);

        return (int) ($stmt->fetch()['total'] ?? 0);
    }

    /**
     * Obtiene las cinco próximas citas pendientes o confirmadas.
     *
     * Excluye citas canceladas, atendidas y citas cuya fecha u hora
     * ya haya pasado.
     *
     * @return array<int, array<string, mixed>>
     */
    public function obtenerProximasCitas(): array
    {
        $fechaActual = date('Y-m-d');
        $horaActual = date('H:i:s');

        $sql = "SELECT
                    c.id_cita,
                    CONCAT_WS(' ', p.nombres, p.apellidos) AS paciente,
                    CONCAT_WS(' ', m.nombres, m.apellidos) AS medico,
                    c.fecha,
                    c.hora,
                    c.estado
                FROM citas c
                INNER JOIN pacientes p
                    ON p.id_paciente = c.id_paciente
                INNER JOIN medicos m
                    ON m.id_medico = c.id_medico
                WHERE (
                    c.fecha > :fecha_actual
                    OR (
                        c.fecha = :fecha_hoy
                        AND c.hora >= :hora_actual
                    )
                )
                AND c.estado IN ('Pendiente', 'Confirmada')
                ORDER BY c.fecha ASC, c.hora ASC
                LIMIT 5";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':fecha_actual' => $fechaActual,
            ':fecha_hoy' => $fechaActual,
            ':hora_actual' => $horaActual,
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Obtiene el total de ingresos cobrados en el mes indicado
     * (excluyendo facturas anuladas).
     */
    public function obtenerIngresosDelMes(?int $anio = null, ?int $mes = null): float
    {
        [$inicioMes, $siguienteMes] = $this->obtenerRangoMes($anio, $mes);

        $sql = "SELECT COALESCE(SUM(pg.monto), 0) AS total_ingresos
                FROM pagos pg
                INNER JOIN facturas f ON f.id_factura = pg.id_factura
                WHERE f.estado <> 'Anulada'
                  AND pg.fecha_pago >= :inicio_mes
                  AND pg.fecha_pago < :siguiente_mes";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':inicio_mes' => $inicioMes,
            ':siguiente_mes' => $siguienteMes,
        ]);

        return (float) ($stmt->fetch()['total_ingresos'] ?? 0);
    }

    /**
     * Obtiene el conteo de citas agrupadas por estado.
     *
     * @return array<string, mixed>
     */
    public function obtenerCitasPendientesVsCompletadas(
        ?string $fechaInicio = null,
        ?string $fechaFin = null
    ): array {
        [$where, $params] = $this->construirFiltroFechas(
            'fecha',
            $fechaInicio,
            $fechaFin
        );

        $sql = "SELECT estado, COUNT(*) AS total
                FROM citas
                {$where}
                GROUP BY estado";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $filas = $stmt->fetchAll();

        $resumen = [
            'pendientes' => 0,
            'confirmadas' => 0,
            'completadas' => 0,
            'canceladas' => 0,
            'total' => 0,
            'desglose_por_estado' => $filas,
        ];

        $mapa = [
            'Pendiente' => 'pendientes',
            'Confirmada' => 'confirmadas',
            'Atendida' => 'completadas',
            'Cancelada' => 'canceladas',
        ];

        foreach ($filas as $fila) {
            $cantidad = (int) $fila['total'];
            $estado = (string) $fila['estado'];
            $resumen['total'] += $cantidad;

            if (isset($mapa[$estado])) {
                $resumen[$mapa[$estado]] = $cantidad;
            }
        }

        return $resumen;
    }

    /**
     * Obtiene los ingresos del mes agrupados por método de pago.
     *
     * @return array<int, array<string, mixed>>
     */
    public function obtenerIngresosPorMetodoPago(
        ?int $anio = null,
        ?int $mes = null
    ): array {
        [$inicioMes, $siguienteMes] = $this->obtenerRangoMes($anio, $mes);

        $sql = "SELECT
                    pg.metodo_pago,
                    COUNT(pg.id_pago) AS cantidad_pagos,
                    COALESCE(SUM(pg.monto), 0) AS total_ingresos
                FROM pagos pg
                INNER JOIN facturas f ON f.id_factura = pg.id_factura
                WHERE f.estado <> 'Anulada'
                  AND pg.fecha_pago >= :inicio_mes
                  AND pg.fecha_pago < :siguiente_mes
                GROUP BY pg.metodo_pago
                ORDER BY total_ingresos DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':inicio_mes' => $inicioMes,
            ':siguiente_mes' => $siguienteMes,
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Obtiene el volumen de citas agrupado por especialidad médica.
     *
     * @return array<int, array<string, mixed>>
     */
    public function obtenerCitasPorEspecialidad(
        ?string $fechaInicio = null,
        ?string $fechaFin = null
    ): array {
        [$where, $params] = $this->construirFiltroFechas(
            'c.fecha',
            $fechaInicio,
            $fechaFin
        );

        $sql = "SELECT
                    e.id_especialidad,
                    e.nombre AS especialidad,
                    COUNT(c.id_cita) AS total_citas
                FROM especialidades e
                INNER JOIN medicos m ON m.id_especialidad = e.id_especialidad
                INNER JOIN citas c ON c.id_medico = m.id_medico
                {$where}
                GROUP BY e.id_especialidad, e.nombre
                ORDER BY total_citas DESC, e.nombre ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Obtiene el resumen de facturación agrupado por estado.
     *
     * @return array<int, array<string, mixed>>
     */
    public function obtenerResumenFacturacion(): array
    {
        $sql = 'SELECT
                    estado,
                    COUNT(*) AS cantidad_facturas,
                    COALESCE(SUM(total), 0) AS monto_total
                FROM facturas
                GROUP BY estado';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Consolida todas las métricas clave del dashboard.
     *
     * @return array<string, mixed>
     */
    public function obtenerMetricasClave(?string $fecha = null): array
    {
        $fechaReferencia = $fecha ?? date('Y-m-d');
        $marcaTiempo = strtotime($fechaReferencia) ?: time();
        $anio = (int) date('Y', $marcaTiempo);
        $mes = (int) date('n', $marcaTiempo);

        $citasEstado = $this->obtenerCitasPendientesVsCompletadas();

        $stmtTotales = $this->pdo->prepare(
            'SELECT
                (SELECT COUNT(*) FROM pacientes) AS total_pacientes,
                (SELECT COUNT(*) FROM medicos) AS total_medicos'
        );

        $stmtTotales->execute();

        $totales = $stmtTotales->fetch() ?: [
            'total_pacientes' => 0,
            'total_medicos' => 0,
        ];

        return [
            'fecha_referencia' => $fechaReferencia,
            'citas_del_dia' => $this->obtenerTotalCitasDelDia($fechaReferencia),
            'ingresos_del_mes' => $this->obtenerIngresosDelMes($anio, $mes),
            'citas_pendientes' => $citasEstado['pendientes'],
            'citas_confirmadas' => $citasEstado['confirmadas'],
            'citas_completadas' => $citasEstado['completadas'],
            'citas_canceladas' => $citasEstado['canceladas'],
            'total_citas' => $citasEstado['total'],
            'total_pacientes' => (int) $totales['total_pacientes'],
            'total_medicos' => (int) $totales['total_medicos'],
            'facturacion_por_estado' => $this->obtenerResumenFacturacion(),
            'ingresos_por_metodo_pago' => $this->obtenerIngresosPorMetodoPago($anio, $mes),
            'citas_por_especialidad' => $this->obtenerCitasPorEspecialidad(),
        ];
    }

    /**
     * Calcula el rango [inicioMes, inicioSiguienteMes).
     *
     * @return array{0: string, 1: string}
     */
    private function obtenerRangoMes(?int $anio, ?int $mes): array
    {
        $anioFinal = $anio ?? (int) date('Y');
        $mesFinal = $mes ?? (int) date('n');

        if ($mesFinal < 1 || $mesFinal > 12) {
            throw new InvalidArgumentException(
                'El mes debe estar entre 1 y 12.'
            );
        }

        $inicio = new DateTimeImmutable(
            sprintf('%04d-%02d-01', $anioFinal, $mesFinal)
        );

        $siguiente = $inicio->modify('+1 month');

        return [
            $inicio->format('Y-m-d'),
            $siguiente->format('Y-m-d'),
        ];
    }

    /**
     * Construye una cláusula WHERE opcional por rango de fechas.
     *
     * @return array{0: string, 1: array<string, string>}
     */
    private function construirFiltroFechas(
        string $columna,
        ?string $fechaInicio,
        ?string $fechaFin
    ): array {
        $condiciones = [];
        $params = [];

        if ($fechaInicio !== null && trim($fechaInicio) !== '') {
            $condiciones[] = "{$columna} >= :fecha_inicio";
            $params[':fecha_inicio'] = $fechaInicio;
        }

        if ($fechaFin !== null && trim($fechaFin) !== '') {
            $condiciones[] = "{$columna} <= :fecha_fin";
            $params[':fecha_fin'] = $fechaFin;
        }

        $where = $condiciones !== []
            ? 'WHERE ' . implode(' AND ', $condiciones)
            : '';

        return [$where, $params];
    }
}
