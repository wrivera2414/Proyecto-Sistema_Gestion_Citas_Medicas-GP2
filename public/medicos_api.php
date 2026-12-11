<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once dirname(__DIR__) . '/config/api_security.php';

function responderMedicos(array $datos, int $codigo = 200): void
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($metodo !== 'GET' && $metodo !== 'POST') {
        header('Allow: GET, POST');
        responderMedicos([
            'error' => true,
            'mensaje' => 'Método no permitido.'
        ], 405);
    }

    $rolesPermitidos = $metodo === 'GET'
        ? ['Administrador', 'Medico']
        : ['Administrador'];
    $errorAcceso = apiAccessError($rolesPermitidos, $metodo === 'POST');
    if ($errorAcceso !== null) {
        responderMedicos([
            'error' => true,
            'mensaje' => $errorAcceso['message']
        ], $errorAcceso['status']);
    }

    require_once dirname(__DIR__) . '/controllers/MedicoController.php';
    $controlador = new MedicoController();

    if ($metodo === 'GET') {
        $usuario = $_SESSION['usuario'] ?? [];
        $rol = is_array($usuario) ? rolCanonico($usuario) : '';
        $medicos = $rol === 'Medico'
            ? $controlador->obtenerPorUsuario((int) ($usuario['id'] ?? 0))
            : $controlador->listar();
        if ($medicos === null) {
            responderMedicos([
                'error' => true,
                'mensaje' => 'No tienes un perfil médico asignado.'
            ], 403);
        }

        responderMedicos([
            'error' => false,
            'datos' => $rol === 'Medico' ? [$medicos] : $medicos
        ]);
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
} catch (DomainException $e) {
    responderMedicos([
        'error' => true,
        'mensaje' => $e->getMessage()
    ], 409);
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
