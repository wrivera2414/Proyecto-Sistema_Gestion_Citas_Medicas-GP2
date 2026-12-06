<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php'; // ajusta según cómo instancies tu conexión PDO
require_once __DIR__ . '/../models/PacienteModel.php';

$rawInput = file_get_contents('php://input');
$jsonInput = json_decode($rawInput, true);
$input = !empty($_POST)
    ? $_POST
    : (is_array($jsonInput) ? $jsonInput : []);
$accion = isset($input['accion']) && is_string($input['accion'])
    ? $input['accion']
    : '';

function validarDatosPaciente(array $input, bool $edicion = false): array
{
    $leer = static function (string $campo) use ($input): string {
        $valor = $input[$campo] ?? '';
        return is_string($valor) || is_numeric($valor) ? trim((string) $valor) : '';
    };

    $datos = [
        'identidad' => $leer('identidad'),
        'nombres' => $leer('nombres'),
        'apellidos' => $leer('apellidos'),
        'telefono' => $leer('telefono'),
        'fecha_nacimiento' => $leer('fecha_nacimiento'),
        'sexo' => strtolower($leer('sexo')),
        'direccion' => $leer('direccion'),
    ];
    $errores = [];

    if ($datos['nombres'] === '') {
        $errores[] = 'Los nombres son obligatorios.';
    } elseif ((function_exists('mb_strlen') ? mb_strlen($datos['nombres']) : strlen($datos['nombres'])) > 100) {
        $errores[] = 'Los nombres no pueden superar 100 caracteres.';
    }
    if ($datos['apellidos'] === '') {
        $errores[] = 'Los apellidos son obligatorios.';
    } elseif ((function_exists('mb_strlen') ? mb_strlen($datos['apellidos']) : strlen($datos['apellidos'])) > 100) {
        $errores[] = 'Los apellidos no pueden superar 100 caracteres.';
    }
    if ($edicion && $datos['identidad'] === '') {
        $errores[] = 'La identidad es obligatoria para editar.';
    }
    if ($datos['identidad'] !== '' && !preg_match('/^\d{13}$/', $datos['identidad'])) {
        $errores[] = 'La identidad debe contener exactamente 13 dígitos.';
    }
    if ($datos['telefono'] !== '' && !preg_match('/^\d{8}$/', $datos['telefono'])) {
        $errores[] = 'El teléfono debe contener exactamente 8 dígitos.';
    }
    if ($datos['direccion'] !== '' && (function_exists('mb_strlen') ? mb_strlen($datos['direccion']) : strlen($datos['direccion'])) > 200) {
        $errores[] = 'La dirección no puede superar 200 caracteres.';
    }
    if ($datos['fecha_nacimiento'] !== '') {
        $fecha = DateTimeImmutable::createFromFormat('!Y-m-d', $datos['fecha_nacimiento']);
        $erroresFecha = DateTimeImmutable::getLastErrors();
        if (
            $fecha === false
            || ($erroresFecha !== false && ($erroresFecha['warning_count'] > 0 || $erroresFecha['error_count'] > 0))
            || $fecha->format('Y-m-d') !== $datos['fecha_nacimiento']
        ) {
            $errores[] = 'La fecha de nacimiento no es válida.';
        } elseif ($datos['fecha_nacimiento'] > date('Y-m-d')) {
            $errores[] = 'La fecha de nacimiento no puede ser futura.';
        }
    }
    if ($datos['sexo'] !== '' && !in_array($datos['sexo'], ['masculino', 'femenino', 'otro'], true)) {
        $errores[] = 'Selecciona una opción de sexo válida.';
    }

    $datos['identidad'] = $datos['identidad'] !== '' ? $datos['identidad'] : null;
    $datos['telefono'] = $datos['telefono'] !== '' ? $datos['telefono'] : null;
    $datos['fecha_nacimiento'] = $datos['fecha_nacimiento'] !== '' ? $datos['fecha_nacimiento'] : null;
    $datos['sexo'] = $datos['sexo'] !== '' ? $datos['sexo'] : null;
    $datos['direccion'] = $datos['direccion'] !== '' ? $datos['direccion'] : null;

    return [$datos, $errores];
}

try {
    $modelo = new PacienteModel();

    if ($accion === 'crear') {
        [$datos, $errores] = validarDatosPaciente($input);
        if ($errores !== []) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'mensaje' => implode(' ', $errores), 'errores' => $errores]);
            exit;
        }

        $idPaciente = $modelo->crear($datos);

        echo json_encode([
            'ok'          => $idPaciente > 0,
            'mensaje'     => 'Paciente registrado correctamente',
            'id_paciente' => $idPaciente
        ]);
        exit;
    }

    if ($accion === 'editar') {
        $idEntrada = $input['id_paciente'] ?? null;
        $idPaciente = is_scalar($idEntrada) ? filter_var($idEntrada, FILTER_VALIDATE_INT) : false;
        [$datos, $errores] = validarDatosPaciente($input, true);

        if (!$idPaciente || $errores !== []) {
            if (!$idPaciente) {
                $errores[] = 'El identificador del paciente no es válido.';
            }
            http_response_code(422);
            echo json_encode(['ok' => false, 'mensaje' => implode(' ', $errores), 'errores' => $errores]);
            exit;
        }

        $ok = $modelo->actualizar($idPaciente, $datos);

        echo json_encode([
            'ok'      => $ok,
            'mensaje' => $ok ? 'Paciente actualizado correctamente' : 'No se pudo actualizar el paciente'
        ]);
        exit;
    }

    if ($accion === 'eliminar') {
        $idEntrada = $input['id_paciente'] ?? null;
        $idPaciente = is_scalar($idEntrada) ? filter_var($idEntrada, FILTER_VALIDATE_INT) : false;

        if (!$idPaciente) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'mensaje' => 'ID de paciente inválido']);
            exit;
        }

        $eliminado = $modelo->eliminar($idPaciente);

        if (!$eliminado) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'mensaje' => 'Paciente no encontrado']);
            exit;
        }

        echo json_encode(['ok' => true, 'mensaje' => 'Paciente eliminado correctamente']);
        exit;
    }

    http_response_code(400);
    echo json_encode(['ok' => false, 'mensaje' => 'Acción no válida']);
} catch (PDOException $e) {
    $codigoMysql = (int) ($e->errorInfo[1] ?? 0);
    if ($codigoMysql === 1062) {
        http_response_code(409);
        echo json_encode(['ok' => false, 'mensaje' => 'La identidad ya está registrada.']);
        exit;
    }

    if ($codigoMysql === 1451 && $accion === 'eliminar') {
        http_response_code(409);
        echo json_encode(['ok' => false, 'mensaje' => 'No se puede eliminar el paciente porque tiene citas u otros registros asociados.']);
        exit;
    }

    error_log('Error de base de datos en PacienteController: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'mensaje' => 'No se pudo completar la operación con la base de datos. Verifica la conexión e inténtalo de nuevo.']);
} catch (Throwable $e) {
    error_log('Error inesperado en PacienteController: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'mensaje' => 'Ocurrió un error inesperado al procesar la solicitud.']);
}