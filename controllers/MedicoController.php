<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/models/MedicoModel.php';

class MedicoController
{
    private MedicoModel $modelo;

    public function __construct()
    {
        $this->modelo = new MedicoModel(Database::getConnection());
    }

    public function listar(): array
    {
        return $this->modelo->obtenerTodos();
    }

    public function obtenerPorUsuario(int $idUsuario): ?array
    {
        return $this->modelo->obtenerPorUsuario($idUsuario);
    }

    public function crear(array $entrada): array
    {
        $validacion = $this->validarDatos($entrada);
        if (!empty($validacion['error'])) {
            return $validacion;
        }

        $datos = $validacion['datos'];

        if (!$this->modelo->existeEspecialidad($datos[':id_especialidad'])) {
            return ['error' => true, 'mensaje' => 'La especialidad seleccionada no existe.'];
        }

        if ($this->modelo->existeColegiado($datos[':colegiado'] ?? '')) {
            return ['error' => true, 'mensaje' => 'Ese número de colegiado ya está registrado.'];
        }

        $idMedico = $this->modelo->crear($datos);

        return [
            'error' => false,
            'mensaje' => 'Médico registrado correctamente.',
            'id_medico' => $idMedico
        ];
    }

    public function editar(int $idMedico, array $entrada): array
    {
        if ($idMedico <= 0 || !$this->modelo->existe($idMedico)) {
            return ['error' => true, 'mensaje' => 'El médico seleccionado no existe.'];
        }

        $validacion = $this->validarDatos($entrada);
        if (!empty($validacion['error'])) {
            return $validacion;
        }

        $datos = $validacion['datos'];

        if (!$this->modelo->existeEspecialidad($datos[':id_especialidad'])) {
            return ['error' => true, 'mensaje' => 'La especialidad seleccionada no existe.'];
        }

        if ($this->modelo->existeColegiado($datos[':colegiado'] ?? '', $idMedico)) {
            return ['error' => true, 'mensaje' => 'Ese número de colegiado ya está registrado.'];
        }

        if (!$this->modelo->actualizar($idMedico, $datos)) {
            return ['error' => true, 'mensaje' => 'No se pudo actualizar el médico.'];
        }

        return ['error' => false, 'mensaje' => 'Médico actualizado correctamente.'];
    }

    public function eliminar(int $idMedico): array
    {
        if ($idMedico <= 0 || !$this->modelo->existe($idMedico)) {
            return ['error' => true, 'mensaje' => 'El médico seleccionado no existe.'];
        }

        if (!$this->modelo->eliminar($idMedico)) {
            return ['error' => true, 'mensaje' => 'No se pudo eliminar el médico.'];
        }

        return ['error' => false, 'mensaje' => 'Médico y sus datos asociados eliminados correctamente.'];
    }

    private function validarDatos(array $entrada): array
    {
        $leer = static function (string $campo) use ($entrada): string {
            $valor = $entrada[$campo] ?? '';

            return is_string($valor) || is_numeric($valor)
                ? trim((string)$valor)
                : '';
        };

        $idEspecialidadEntrada = $entrada['id_especialidad'] ?? null;
        $idEspecialidad = is_scalar($idEspecialidadEntrada)
            ? filter_var($idEspecialidadEntrada, FILTER_VALIDATE_INT)
            : false;

        $datos = [
            ':id_especialidad' => $idEspecialidad,
            ':colegiado' => $leer('colegiado'),
            ':nombres' => $leer('nombres'),
            ':apellidos' => $leer('apellidos'),
            ':telefono' => $leer('telefono'),
            ':correo' => $leer('correo'),
        ];

        $errores = [];
        $longitud = static fn(string $valor): int =>
            function_exists('mb_strlen') ? mb_strlen($valor) : strlen($valor);

        if ($datos[':nombres'] === '' || $longitud($datos[':nombres']) > 100) {
            $errores[] = 'Los nombres son obligatorios y no pueden superar 100 caracteres.';
        }

        if ($datos[':apellidos'] === '' || $longitud($datos[':apellidos']) > 100) {
            $errores[] = 'Los apellidos son obligatorios y no pueden superar 100 caracteres.';
        }

        if ($idEspecialidad === false || $idEspecialidad === null || $idEspecialidad <= 0) {
            $errores[] = 'Selecciona una especialidad válida.';
        }

        if ($longitud($datos[':colegiado']) > 50) {
            $errores[] = 'El número de colegiado no puede superar 50 caracteres.';
        }

        if ($longitud($datos[':telefono']) > 20) {
            $errores[] = 'El teléfono no puede superar 20 caracteres.';
        }

        if (
            $longitud($datos[':correo']) > 100
            || ($datos[':correo'] !== '' && !filter_var($datos[':correo'], FILTER_VALIDATE_EMAIL))
        ) {
            $errores[] = 'Ingresa un correo válido de hasta 100 caracteres.';
        }

        if ($errores !== []) {
            return ['error' => true, 'mensaje' => implode(' ', $errores)];
        }

        $datos[':colegiado'] = $datos[':colegiado'] !== '' ? $datos[':colegiado'] : null;
        $datos[':telefono'] = $datos[':telefono'] !== '' ? $datos[':telefono'] : null;
        $datos[':correo'] = $datos[':correo'] !== '' ? $datos[':correo'] : null;

        return ['error' => false, 'datos' => $datos];
    }
}
