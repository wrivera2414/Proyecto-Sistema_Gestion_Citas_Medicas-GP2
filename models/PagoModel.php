<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';

class PagoModel
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    public function registrarPago(
        int $idFactura,
        float $monto,
        string $metodoPago,
        ?string $fechaPago = null
    ): int {
        if ($monto <= 0) {
            throw new InvalidArgumentException('El monto del pago debe ser mayor que cero.');
        }

        $metodoPago = $this->normalizarMetodo($metodoPago);
        $fecha = $fechaPago ?? date('Y-m-d');
        $transaccionPropia = !$this->pdo->inTransaction();

        if ($transaccionPropia) {
            $this->pdo->beginTransaction();
        }

        try {
            $stmt = $this->pdo->prepare(
                'SELECT total, estado
                 FROM facturas
                 WHERE id_factura = :id_factura
                 FOR UPDATE'
            );
            $stmt->execute([':id_factura' => $idFactura]);
            $factura = $stmt->fetch();

            if ($factura === false) {
                throw new InvalidArgumentException('La factura seleccionada no existe.');
            }
            if ($factura['estado'] === 'Anulada') {
                throw new InvalidArgumentException('No se pueden registrar pagos en una factura anulada.');
            }

            $pagado = $this->totalPagadoPorFactura($idFactura);
            $saldo = round((float) $factura['total'] - $pagado, 2);

            if (round($monto, 2) > $saldo) {
                throw new InvalidArgumentException('El pago supera el saldo pendiente de la factura.');
            }

            $stmt = $this->pdo->prepare(
                'INSERT INTO pagos (id_factura, fecha_pago, monto, metodo_pago)
                 VALUES (:id_factura, :fecha_pago, :monto, :metodo_pago)'
            );
            $stmt->execute([
                ':id_factura' => $idFactura,
                ':fecha_pago' => $fecha,
                ':monto' => $monto,
                ':metodo_pago' => $metodoPago,
            ]);
            $idPago = (int) $this->pdo->lastInsertId();

            $nuevoPagado = round($pagado + $monto, 2);
            $nuevoEstado = $nuevoPagado >= round((float) $factura['total'], 2)
                ? 'Pagada'
                : 'Pendiente';

            $stmt = $this->pdo->prepare(
                'UPDATE facturas SET estado = :estado WHERE id_factura = :id_factura'
            );
            $stmt->execute([
                ':estado' => $nuevoEstado,
                ':id_factura' => $idFactura,
            ]);

            if ($transaccionPropia) {
                $this->pdo->commit();
            }

            return $idPago;
        } catch (Throwable $error) {
            if ($transaccionPropia && $this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
    }

    public function listarPorFactura(int $idFactura): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_pago, id_factura, fecha_pago, monto, metodo_pago
             FROM pagos
             WHERE id_factura = :id_factura
             ORDER BY fecha_pago DESC, id_pago DESC'
        );
        $stmt->execute([':id_factura' => $idFactura]);
        return $stmt->fetchAll();
    }

    public function listarHistorialPorPaciente(int $idPaciente): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT pg.id_pago, pg.id_factura, pg.fecha_pago, pg.monto, pg.metodo_pago
             FROM pagos pg
             INNER JOIN facturas f ON f.id_factura = pg.id_factura
             INNER JOIN citas c ON c.id_cita = f.id_cita
             WHERE c.id_paciente = :id_paciente
             ORDER BY pg.fecha_pago DESC, pg.id_pago DESC'
        );
        $stmt->execute([':id_paciente' => $idPaciente]);
        return $stmt->fetchAll();
    }

    public function obtenerTodos(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id_pago, id_factura, fecha_pago, monto, metodo_pago
             FROM pagos
             ORDER BY fecha_pago DESC, id_pago DESC'
        );
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $idPago): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_pago, id_factura, fecha_pago, monto, metodo_pago
             FROM pagos
             WHERE id_pago = :id_pago'
        );
        $stmt->execute([':id_pago' => $idPago]);
        $pago = $stmt->fetch();
        return $pago !== false ? $pago : null;
    }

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

        $metodoPago = $this->normalizarMetodo($metodoPago);
        $stmt = $this->pdo->prepare(
            'UPDATE pagos
             SET id_factura = :id_factura,
                 fecha_pago = :fecha_pago,
                 monto = :monto,
                 metodo_pago = :metodo_pago
             WHERE id_pago = :id_pago'
        );
        $stmt->execute([
            ':id_factura' => $idFactura,
            ':fecha_pago' => $fechaPago,
            ':monto' => $monto,
            ':metodo_pago' => $metodoPago,
            ':id_pago' => $idPago,
        ]);

        if ($stmt->rowCount() === 0) {
            return false;
        }

        $this->actualizarEstadoFactura($idFactura);
        return true;
    }

    public function eliminar(int $idPago): bool
    {
        $pago = $this->obtenerPorId($idPago);
        if ($pago === null) {
            return false;
        }

        $stmt = $this->pdo->prepare('DELETE FROM pagos WHERE id_pago = :id_pago');
        $stmt->execute([':id_pago' => $idPago]);
        $eliminado = $stmt->rowCount() > 0;

        if ($eliminado) {
            $this->actualizarEstadoFactura((int) $pago['id_factura']);
        }

        return $eliminado;
    }

    private function totalPagadoPorFactura(int $idFactura): float
    {
        $stmt = $this->pdo->prepare(
            'SELECT COALESCE(SUM(monto), 0)
             FROM pagos
             WHERE id_factura = :id_factura'
        );
        $stmt->execute([':id_factura' => $idFactura]);
        return (float) $stmt->fetchColumn();
    }

    private function actualizarEstadoFactura(int $idFactura): void
    {
        $stmt = $this->pdo->prepare(
            'SELECT total, estado FROM facturas WHERE id_factura = :id_factura'
        );
        $stmt->execute([':id_factura' => $idFactura]);
        $factura = $stmt->fetch();
        if ($factura === false || $factura['estado'] === 'Anulada') {
            return;
        }

        $pagado = $this->totalPagadoPorFactura($idFactura);
        $estado = round($pagado, 2) >= round((float) $factura['total'], 2)
            ? 'Pagada'
            : 'Pendiente';

        $stmt = $this->pdo->prepare(
            'UPDATE facturas SET estado = :estado WHERE id_factura = :id_factura'
        );
        $stmt->execute([
            ':estado' => $estado,
            ':id_factura' => $idFactura,
        ]);
    }

    private function normalizarMetodo(string $metodoPago): string
    {
        $metodoPago = trim($metodoPago);
        if (!in_array($metodoPago, ['Efectivo', 'Tarjeta', 'Transferencia'], true)) {
            throw new InvalidArgumentException(
                'Método de pago inválido. Valores permitidos: Efectivo, Tarjeta, Transferencia.'
            );
        }
        return $metodoPago;
    }
}
