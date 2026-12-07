<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

function responder(array $datos, int $codigo = 200): void
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (
        !isset($_SESSION['usuario']) ||
        !is_array($_SESSION['usuario'])
    ) {
        responder([
            'error' => true,
            'mensaje' => 'La sesión ha expirado. Inicia sesión nuevamente.'
        ], 401);
    }

    if (($_SESSION['usuario']['rol'] ?? '') !== 'Administrador') {
        responder([
            'error' => true,
            'mensaje' => 'No tienes permisos para realizar esta acción.'
        ], 403);
    }

    require_once dirname(__DIR__) . '/controllers/EspecialidadController.php';

    $controlador = new EspecialidadController();

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $buscar = trim((string)($_GET['buscar'] ?? ''));
        $estado = trim((string)($_GET['estado'] ?? ''));

        $especialidades = $controlador->listar($buscar, $estado);

        responder([
            'error' => false,
            'datos' => $especialidades
        ]);
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        responder([
            'error' => true,
            'mensaje' => 'Método no permitido.'
        ], 405);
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