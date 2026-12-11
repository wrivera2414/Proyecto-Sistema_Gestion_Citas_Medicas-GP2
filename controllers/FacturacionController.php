<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/api_security.php';
require_once dirname(__DIR__) . '/models/FacturaModel.php';
require_once dirname(__DIR__) . '/models/PagoModel.php';

/**
 * Controlador API para la gestión de facturas y pagos médicos.
 */
class FacturacionController
{
    private FacturaModel $facturaModel;
    private PagoModel $pagoModel;

    public function __construct(?FacturaModel $facturaModel = null, ?PagoModel $pagoModel = null)
    {
        $this->facturaModel = $facturaModel ?? new FacturaModel();
        $this->pagoModel = $pagoModel ?? new PagoModel();
    }

    /**
     * Procesa la petición HTTP (GET/POST) y responde en formato JSON.
     */
    public function handleRequest(): never
    {
        $metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if ($metodo !== 'GET' && $metodo !== 'POST') {
            header('Allow: GET, POST');
            $this->responderError('Método no permitido.', 405);
        }

        $errorAcceso = apiAccessError(
            ['Administrador'],
            $metodo === 'POST'
        );
        if ($errorAcceso !== null) {
            $this->responderError($errorAcceso['message'], $errorAcceso['status']);
        }

        try {
            if ($metodo === 'GET') {
                $this->handleGet($_GET);
            }

            $payload = $this->getRequestData();
            $this->handlePost($payload, $_GET);
        } catch (InvalidArgumentException $e) {
            $this->responderError($e->getMessage(), 400);
        } catch (RuntimeException $e) {
            $this->responderError($e->getMessage(), 422);
        } catch (Throwable $e) {
            error_log('Error inesperado en FacturacionController: ' . $e->getMessage());
            $this->responderError('Ocurrió un error interno al procesar la solicitud.', 500);
        }
    }

    /**
     * @param array<string, mixed> $query
     */
    private function handleGet(array $query): never
    {
        $accion = strtolower(trim((string) ($query['accion'] ?? $query['action'] ?? 'listar')));

        switch ($accion) {
            case 'listar':
                $estado = isset($query['estado']) ? trim((string) $query['estado']) : null;
                $facturas = $this->facturaModel->obtenerTodas($estado);
                $this->responderExito($facturas, 'Listado de facturas obtenido.');

            case 'detalle':
            case 'obtener':
                $idFactura = $this->requirePositiveInt($query, 'id_factura');
                $factura = $this->facturaModel->obtenerPorId($idFactura);
                if ($factura === null) {
                    $this->responderError('Factura no encontrada.', 404);
                }
                $factura['pagos'] = $this->pagoModel->listarPorFactura($idFactura);
                $this->responderExito($factura, 'Detalle de factura obtenido.');

            case 'historial_paciente':
                $idPaciente = $this->requirePositiveInt($query, 'id_paciente');
                $data = [
                    'id_paciente' => $idPaciente,
                    'facturas' => $this->facturaModel->listarHistorialPorPaciente($idPaciente),
                    'pagos' => $this->pagoModel->listarHistorialPorPaciente($idPaciente),
                ];
                $this->responderExito($data, 'Historial financiero del paciente obtenido.');

            case 'pagos':
                if (isset($query['id_factura']) && $query['id_factura'] !== '') {
                    $idFactura = $this->requirePositiveInt($query, 'id_factura');
                    $pagos = $this->pagoModel->listarPorFactura($idFactura);
                } else {
                    $pagos = $this->pagoModel->obtenerTodos();
                }
                $this->responderExito($pagos, 'Listado de pagos obtenido.');

            case 'pago_detalle':
                $idPago = $this->requirePositiveInt($query, 'id_pago');
                $pago = $this->pagoModel->obtenerPorId($idPago);
                if ($pago === null) {
                    $this->responderError('Pago no encontrado.', 404);
                }
                $this->responderExito($pago, 'Detalle de pago obtenido.');

            default:
                $this->responderError('Acción GET no válida.', 400);
        }
    }

    /**
     * @param array<string, mixed> $body
     * @param array<string, mixed> $query
     */
    private function handlePost(array $body, array $query): never
    {
        $accion = strtolower(trim((string) ($body['accion'] ?? $body['action'] ?? $query['accion'] ?? $query['action'] ?? '')));

        switch ($accion) {
            case 'crear_factura':
            case 'generar_factura':
                $idCita = $this->requirePositiveInt($body, 'id_cita');
                $total = $this->requireFloat($body, 'total');
                $fechaFactura = $this->optionalDate($body, 'fecha_factura');
                $estado = isset($body['estado']) && trim((string) $body['estado']) !== ''
                    ? (string) $body['estado']
                    : 'Pendiente';

                $idFactura = $this->facturaModel->crear($idCita, $total, $fechaFactura, $estado);
                $factura = $this->facturaModel->obtenerPorId($idFactura);
                $this->responderExito(
                    ['id_factura' => $idFactura, 'factura' => $factura],
                    'Factura generada correctamente.',
                    201
                );

            case 'actualizar_factura':
                $idFactura = $this->requirePositiveInt($body, 'id_factura');
                if ($this->facturaModel->obtenerPorId($idFactura) === null) {
                    $this->responderError('Factura no encontrada.', 404);
                }
                $idCita = $this->requirePositiveInt($body, 'id_cita');
                $fechaFactura = $this->requireDate($body, 'fecha_factura');
                $total = $this->requireFloat($body, 'total');
                $estado = $this->requireString($body, 'estado');

                $this->facturaModel->actualizar($idFactura, $idCita, $fechaFactura, $total, $estado);
                $this->responderExito(
                    $this->facturaModel->obtenerPorId($idFactura),
                    'Factura actualizada correctamente.'
                );

            case 'cambiar_estado':
                $idFactura = $this->requirePositiveInt($body, 'id_factura');
                if ($this->facturaModel->obtenerPorId($idFactura) === null) {
                    $this->responderError('Factura no encontrada.', 404);
                }
                $estado = $this->requireString($body, 'estado');

                $this->facturaModel->cambiarEstado($idFactura, $estado);
                $this->responderExito(
                    $this->facturaModel->obtenerPorId($idFactura),
                    'Estado de la factura actualizado.'
                );

            case 'eliminar_factura':
                $idFactura = $this->requirePositiveInt($body, 'id_factura');
                if (!$this->facturaModel->eliminar($idFactura)) {
                    $this->responderError('Factura no encontrada.', 404);
                }
                $this->responderExito(['id_factura' => $idFactura], 'Factura eliminada correctamente.');

            case 'registrar_pago':
                $idFactura = $this->requirePositiveInt($body, 'id_factura');
                $monto = $this->requireFloat($body, 'monto');
                $metodoPago = $this->requireString($body, 'metodo_pago');
                $fechaPago = $this->optionalDate($body, 'fecha_pago');

                $idPago = $this->pagoModel->registrarPago($idFactura, $monto, $metodoPago, $fechaPago);
                $this->responderExito([
                    'id_pago' => $idPago,
                    'pago' => $this->pagoModel->obtenerPorId($idPago),
                    'factura' => $this->facturaModel->obtenerPorId($idFactura),
                ], 'Pago registrado correctamente.', 201);

            case 'actualizar_pago':
                $idPago = $this->requirePositiveInt($body, 'id_pago');
                $idFactura = $this->requirePositiveInt($body, 'id_factura');
                $fechaPago = $this->requireDate($body, 'fecha_pago');
                $monto = $this->requireFloat($body, 'monto');
                $metodoPago = $this->requireString($body, 'metodo_pago');

                if (!$this->pagoModel->actualizar($idPago, $idFactura, $fechaPago, $monto, $metodoPago)) {
                    $this->responderError('Pago no encontrado.', 404);
                }
                $this->responderExito(
                    $this->pagoModel->obtenerPorId($idPago),
                    'Pago actualizado correctamente.'
                );

            case 'eliminar_pago':
                $idPago = $this->requirePositiveInt($body, 'id_pago');
                if (!$this->pagoModel->eliminar($idPago)) {
                    $this->responderError('Pago no encontrado.', 404);
                }
                $this->responderExito(['id_pago' => $idPago], 'Pago eliminado correctamente.');

            default:
                $this->responderError('Acción POST no válida.', 400);
        }
    }

    /**
     * @param array<string, mixed> $data
     */
    private function responderExito(array $data, string $mensaje, int $status = 200): never
    {
        jsonResponse([
            'ok' => true,
            'success' => true,
            'mensaje' => $mensaje,
            'message' => $mensaje,
            'data' => $data,
        ], $status);
    }

    private function responderError(string $mensaje, int $status): never
    {
        jsonResponse([
            'ok' => false,
            'success' => false,
            'mensaje' => $mensaje,
            'message' => $mensaje,
        ], $status);
    }

    /**
     * @return array<string, mixed>
     */
    private function getRequestData(): array
    {
        $contenido = file_get_contents('php://input');
        if (!is_string($contenido) || trim($contenido) === '') {
            throw new InvalidArgumentException('El cuerpo de la solicitud está vacío.');
        }

        try {
            $datos = json_decode($contenido, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $error) {
            throw new InvalidArgumentException('El cuerpo JSON no es válido.', 0, $error);
        }

        if (!is_array($datos)) {
            throw new InvalidArgumentException('El cuerpo JSON debe ser un objeto.');
        }

        return $datos;
    }

    /**
     * @param array<string, mixed> $source
     */
    private function requirePositiveInt(array $source, string $key): int
    {
        if (!isset($source[$key]) || filter_var($source[$key], FILTER_VALIDATE_INT) === false) {
            throw new InvalidArgumentException("El campo '{$key}' es obligatorio y debe ser un entero.");
        }

        $value = (int) $source[$key];
        if ($value <= 0) {
            throw new InvalidArgumentException("El campo '{$key}' debe ser mayor que cero.");
        }

        return $value;
    }

    /**
     * @param array<string, mixed> $source
     */
    private function requireFloat(array $source, string $key): float
    {
        if (!isset($source[$key]) || !is_numeric($source[$key])) {
            throw new InvalidArgumentException("El campo '{$key}' es obligatorio y debe ser numérico.");
        }

        return (float) $source[$key];
    }

    /**
     * @param array<string, mixed> $source
     */
    private function requireString(array $source, string $key): string
    {
        $value = trim((string) ($source[$key] ?? ''));
        if ($value === '') {
            throw new InvalidArgumentException("El campo '{$key}' es obligatorio.");
        }

        return $value;
    }

    /**
     * @param array<string, mixed> $source
     */
    private function requireDate(array $source, string $key): string
    {
        $date = parseOptionalIsoDate($source[$key] ?? null, $key);
        if ($date === null) {
            throw new InvalidArgumentException("El campo '{$key}' es obligatorio.");
        }

        return $date;
    }

    /**
     * @param array<string, mixed> $source
     */
    private function optionalDate(array $source, string $key): ?string
    {
        return parseOptionalIsoDate($source[$key] ?? null, $key);
    }
}

if (PHP_SAPI !== 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    $controller = new FacturacionController();
    $controller->handleRequest();
}
