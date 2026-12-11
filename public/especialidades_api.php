<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once dirname(__DIR__) . '/config/api_security.php';

function responder(array $datos, int $codigo = 200): void
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($metodo !== 'GET' && $metodo !== 'POST') {
        header('Allow: GET, POST');
        responder([
            'error' => true,
            'mensaje' => 'Método no permitido.'
        ], 405);
    }

    $errorAcceso = apiAccessError(['Administrador'], $metodo === 'POST');
    if ($errorAcceso !== null) {
        responder([
            'error' => true,
            'mensaje' => $errorAcceso['message']
        ], $errorAcceso['status']);
    }

    require_once dirname(__DIR__) . '/controllers/EspecialidadController.php';

    $controlador = new EspecialidadController();

    if ($metodo === 'GET') {
        $buscar = trim((string)($_GET['buscar'] ?? ''));
        $estado = trim((string)($_GET['estado'] ?? ''));

        $especialidades = $controlador->listar($buscar, $estado);

        responder([
            'error' => false,
            'datos' => $especialidades
        ]);
    }

    $contenido = file_get_contents('php://input');
    $datos = json_decode($contenido, true);

    if (!is_array($datos)) {
        responder([
            'error' => true,
            'mensaje' => 'Los datos enviados no tienen un formato válido.'
        ], 400);
    }

    $accion = (string)($datos['accion'] ?? '');

    switch ($accion) {
        case 'crear':
            $resultado = $controlador->crear($datos);
            break;

        case 'editar':
            $id = filter_var(
                $datos['id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if ($id === false || $id === null) {
                responder([
                    'error' => true,
                    'mensaje' => 'El identificador no es válido.'
                ], 400);
            }

            $resultado = $controlador->editar($id, $datos);
            break;

        case 'estado':
            $id = filter_var(
                $datos['id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if ($id === false || $id === null) {
                responder([
                    'error' => true,
                    'mensaje' => 'El identificador no es válido.'
                ], 400);
            }

            $estado = (string)($datos['estado'] ?? '');
            $resultado = $controlador->cambiarEstado($id, $estado);
            break;

        default:
            responder([
                'error' => true,
                'mensaje' => 'La acción solicitada no es válida.'
            ], 400);
    }

    responder($resultado, !empty($resultado['error']) ? 400 : 200);

} catch (Throwable $e) {
    error_log('Error en especialidades_api.php: ' . $e->getMessage());

    responder([
        'error' => true,
        'mensaje' => 'Ocurrió un error interno al procesar la solicitud. Revisa el registro de errores de PHP.'
    ], 500);
}