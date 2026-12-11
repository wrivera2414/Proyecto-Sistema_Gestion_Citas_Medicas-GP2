<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/api_security.php';
require_once dirname(__DIR__) . '/models/DashboardModel.php';

/**
 * Controlador API para exponer las métricas y agregaciones del dashboard.
 */
class DashboardController
{
    private DashboardModel $dashboardModel;

    public function __construct(?DashboardModel $dashboardModel = null)
    {
        $this->dashboardModel = $dashboardModel ?? new DashboardModel();
    }

    /**
     * Procesa la petición HTTP (GET/POST) y responde en formato JSON.
     */
    public function handleRequest(): never
    {
        $errorAcceso = apiAccessError(['Administrador']);
        if ($errorAcceso !== null) {
            jsonResponse([
                'success' => false,
                'message' => $errorAcceso['message'],
                'ok' => false,
                'mensaje' => $errorAcceso['message'],
            ], $errorAcceso['status']);
        }

        $method = resolveApiMethod(['GET', 'POST']);

        try {
            $params = $method === 'POST'
                ? array_merge($_GET, getRequestData())
                : $_GET;

            $this->dispatch($params);
        } catch (InvalidArgumentException $e) {
            apiError($e->getMessage(), 400);
        } catch (Throwable $e) {
            error_log('Error inesperado en DashboardController: ' . $e->getMessage());
            jsonResponse([
                'success' => false,
                'message' => 'Ocurrió un error interno al procesar la solicitud.',
            ], 500);
        }
    }

    /**
     * @param array<string, mixed> $params
     */
    private function dispatch(array $params): never
    {
        $accion = strtolower(trim((string) ($params['accion'] ?? $params['action'] ?? 'resumen')));

        switch ($accion) {
            case 'resumen':
            case 'metricas':
                $fecha = parseOptionalIsoDate($params['fecha'] ?? null, 'fecha');
                $metricas = $this->dashboardModel->obtenerMetricasClave($fecha);
                apiSuccess($metricas, 'Métricas del dashboard obtenidas.');

            case 'citas_dia':
                $fecha = parseOptionalIsoDate($params['fecha'] ?? null, 'fecha');
                $fechaReferencia = $fecha ?? date('Y-m-d');
                apiSuccess([
                    'fecha' => $fechaReferencia,
                    'total_citas' => $this->dashboardModel->obtenerTotalCitasDelDia($fechaReferencia),
                ], 'Total de citas del día obtenido.');

            case 'ingresos_mes':
                $anio = $this->optionalInt($params, 'anio');
                $mes = $this->optionalInt($params, 'mes');
                $anioFinal = $anio ?? (int) date('Y');
                $mesFinal = $mes ?? (int) date('n');

                apiSuccess([
                    'anio' => $anioFinal,
                    'mes' => $mesFinal,
                    'total_ingresos' => $this->dashboardModel->obtenerIngresosDelMes($anioFinal, $mesFinal),
                    'por_metodo_pago' => $this->dashboardModel->obtenerIngresosPorMetodoPago($anioFinal, $mesFinal),
                ], 'Ingresos del mes obtenidos.');

            case 'citas_estado':
                $fechaInicio = parseOptionalIsoDate($params['fecha_inicio'] ?? null, 'fecha_inicio');
                $fechaFin = parseOptionalIsoDate($params['fecha_fin'] ?? null, 'fecha_fin');
                $resumen = $this->dashboardModel->obtenerCitasPendientesVsCompletadas($fechaInicio, $fechaFin);
                apiSuccess($resumen, 'Resumen de citas por estado obtenido.');

            case 'citas_especialidad':
                $fechaInicio = parseOptionalIsoDate($params['fecha_inicio'] ?? null, 'fecha_inicio');
                $fechaFin = parseOptionalIsoDate($params['fecha_fin'] ?? null, 'fecha_fin');
                $citasEspecialidad = $this->dashboardModel->obtenerCitasPorEspecialidad($fechaInicio, $fechaFin);
                apiSuccess($citasEspecialidad, 'Citas por especialidad obtenidas.');

            case 'facturacion':
                $facturacion = $this->dashboardModel->obtenerResumenFacturacion();
                apiSuccess($facturacion, 'Resumen de facturación obtenido.');

            default:
                apiError('Acción de dashboard no válida.', 400);
        }
    }

    /**
     * @param array<string, mixed> $source
     */
    private function optionalInt(array $source, string $key): ?int
    {
        if (!isset($source[$key]) || trim((string) $source[$key]) === '') {
            return null;
        }

        if (filter_var($source[$key], FILTER_VALIDATE_INT) === false) {
            throw new InvalidArgumentException("El parámetro '{$key}' debe ser un número entero.");
        }

        return (int) $source[$key];
    }
}

if (PHP_SAPI !== 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    $controller = new DashboardController();
    $controller->handleRequest();
}
