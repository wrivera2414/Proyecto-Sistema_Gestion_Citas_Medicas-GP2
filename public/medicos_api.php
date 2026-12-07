<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

function responderMedicos(array $datos, int $codigo = 200): void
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
        responderMedicos([
            'error' => true,
            'mensaje' => 'La sesión ha expirado. Inicia sesión nuevamente.'
        ], 401);
    }

    if (($_SESSION['usuario']['rol'] ?? '') !== 'Administrador') {
        responderMedicos([
            'error' => true,
            'mensaje' => 'No tienes permisos para realizar esta acción.'
        ], 403);
    }

    require_once dirname(__DIR__) . '/controllers/MedicoController.php';
    $controlador = new MedicoController();

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        responderMedicos([
            'error' => false,
            'datos' => $controlador->listar()
        ]);
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        responderMedicos([
            'error' => true,
            'mensaje' => 'Método no permitido.'
        ], 405);
    }

    $contenido = file_get_contents('php://input');
    $entrada = is_string($contenido) ? json_decode($contenido, true) : null;

    if (!is_array($entrada)) {
        responderMedicos([
            'error' => true,
            'mensaje' => 'Los datos enviados no tienen un formato válido.'
        ], 400);
    }

    $accion = $entrada['accion'] ?? '';

    if ($accion === 'crear') {
        $resultado = $controlador->crear($entrada);
    } elseif ($accion === 'editar' || $accion === 'eliminar') {
        $idEntrada = $entrada['id_medico'] ?? null;
        $idMedico = is_scalar($idEntrada)
            ? filter_var($idEntrada, FILTER_VALIDATE_INT)
            : false;

        if ($idMedico === false || $idMedico === null || $idMedico <= 0) {
            responderMedicos([
                'error' => true,
                'mensaje' => 'El identificador del médico no es válido.'
            ], 400);
        }

        $resultado = $accion === 'editar'
            ? $controlador->editar($idMedico, $entrada)
            : $controlador->eliminar($idMedico);
    } else {
        responderMedicos([
            'error' => true,
            'mensaje' => 'La acción solicitada no es válida.'
        ], 400);
    }

    responderMedicos($resultado, !empty($resultado['error']) ? 422 : 200);
} catch (PDOException $e) {
    $codigoMysql = (int)($e->errorInfo[1] ?? 0);

    if ($codigoMysql === 1062) {
        responderMedicos([
            'error' => true,
            'mensaje' => 'El número de colegiado ya está registrado.'
        ], 409);
    }

    if ($codigoMysql === 1451) {
        responderMedicos([
            'error' => true,
            'mensaje' => 'No se puede eliminar el médico porque tiene citas u otros registros asociados.'
        ], 409);
    }

    error_log('Error de base de datos en medicos_api.php: ' . $e->getMessage());
    responderMedicos([
        'error' => true,
        'mensaje' => 'No se pudo completar la operación con la base de datos.'
    ], 500);
} catch (Throwable $e) {
    error_log('Error inesperado en medicos_api.php: ' . $e->getMessage());
    responderMedicos([
        'error' => true,
        'mensaje' => 'Ocurrió un error inesperado al procesar la solicitud.'
    ], 500);
}
