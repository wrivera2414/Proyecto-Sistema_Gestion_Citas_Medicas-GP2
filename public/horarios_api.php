<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

function responderHorarios(array $datos, int $codigo = 200): void
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
        responderHorarios([
            'error' => true,
            'mensaje' => 'La sesión ha expirado. Inicia sesión nuevamente.'
        ], 401);
    }

    if (($_SESSION['usuario']['rol'] ?? '') !== 'Administrador') {
        responderHorarios([
            'error' => true,
            'mensaje' => 'No tienes permisos para realizar esta acción.'
        ], 403);
    }

    require_once dirname(__DIR__) . '/controllers/HorarioController.php';
    $controlador = new HorarioController();

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        responderHorarios([
            'error' => false,
            'datos' => $controlador->listar()
        ]);
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        responderHorarios([
            'error' => true,
            'mensaje' => 'Método no permitido.'
        ], 405);
    }

    $contenido = file_get_contents('php://input');
    $entrada = is_string($contenido) ? json_decode($contenido, true) : null;

    if (!is_array($entrada)) {
        responderHorarios([
            'error' => true,
            'mensaje' => 'Los datos enviados no tienen un formato válido.'
        ], 400);
    }

    $accion = $entrada['accion'] ?? '';

    if ($accion === 'crear') {
        $resultado = $controlador->crear($entrada);
    } elseif ($accion === 'editar' || $accion === 'eliminar') {
        $idEntrada = $entrada['id_horario'] ?? null;
        $idHorario = is_scalar($idEntrada)
            ? filter_var($idEntrada, FILTER_VALIDATE_INT)
            : false;

        if ($idHorario === false || $idHorario === null || $idHorario <= 0) {
            responderHorarios([
                'error' => true,
                'mensaje' => 'El identificador del horario no es válido.'
            ], 400);
        }

        $resultado = $accion === 'editar'
            ? $controlador->editar($idHorario, $entrada)
            : $controlador->eliminar($idHorario);
    } else {
        responderHorarios([
            'error' => true,
            'mensaje' => 'La acción solicitada no es válida.'
        ], 400);
    }

    responderHorarios($resultado, !empty($resultado['error']) ? 422 : 200);
} catch (PDOException $e) {
    $codigoMysql = (int)($e->errorInfo[1] ?? 0);

    if ($codigoMysql === 1452) {
        responderHorarios([
            'error' => true,
            'mensaje' => 'El médico seleccionado no existe.'
        ], 422);
    }

    if ($codigoMysql === 1451) {
        responderHorarios([
            'error' => true,
            'mensaje' => 'No se puede eliminar este horario porque tiene registros asociados.'
        ], 409);
    }

    error_log('Error de base de datos en horarios_api.php: ' . $e->getMessage());
    responderHorarios([
        'error' => true,
        'mensaje' => 'No se pudo completar la operación con la base de datos.'
    ], 500);
} catch (Throwable $e) {
    error_log('Error inesperado en horarios_api.php: ' . $e->getMessage());
    responderHorarios([
        'error' => true,
        'mensaje' => 'Ocurrió un error inesperado al procesar la solicitud.'
    ], 500);
}
