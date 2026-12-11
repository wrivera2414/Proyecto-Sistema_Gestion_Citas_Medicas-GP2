<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once dirname(__DIR__) . '/config/api_security.php';

function responderHorarios(array $datos, int $codigo = 200): void
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($metodo !== 'GET' && $metodo !== 'POST') {
        header('Allow: GET, POST');
        responderHorarios([
            'error' => true,
            'mensaje' => 'Método no permitido.'
        ], 405);
    }

    $rolesPermitidos = $metodo === 'GET'
        ? ['Administrador', 'Medico']
        : ['Administrador'];
    $errorAcceso = apiAccessError($rolesPermitidos, $metodo === 'POST');
    if ($errorAcceso !== null) {
        responderHorarios([
            'error' => true,
            'mensaje' => $errorAcceso['message']
        ], $errorAcceso['status']);
    }

    require_once dirname(__DIR__) . '/controllers/HorarioController.php';
    $controlador = new HorarioController();
    $usuario = $_SESSION['usuario'] ?? [];
    $rol = is_array($usuario) ? rolCanonico($usuario) : '';
    $idMedico = null;
    if ($rol === 'Medico') {
        $idMedico = $controlador->idMedicoPorUsuario((int) ($usuario['id'] ?? 0));
        if ($idMedico === null) {
            responderHorarios([
                'error' => true,
                'mensaje' => 'No tienes un perfil médico asignado.'
            ], 403);
        }
    }

    if ($metodo === 'GET') {
        responderHorarios([
            'error' => false,
            'datos' => $controlador->listar($idMedico)
        ]);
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
