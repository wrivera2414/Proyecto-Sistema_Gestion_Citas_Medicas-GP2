<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/models/especialidad.php';

class EspecialidadController
{
    private Especialidad $modelo;

    public function __construct()
    {
        $db = Database::getConnection();
        $this->modelo = new Especialidad($db);
    }

    public function listar(string $buscar = '', string $estado = ''): array
    {
        return $this->modelo->listar(trim($buscar), trim($estado));
    }

    public function crear(array $datos): array
    {
        $nombre = trim((string)($datos['nombre'] ?? ''));
        $descripcion = trim((string)($datos['descripcion'] ?? ''));
        $duracion = $this->obtenerDuracion($datos);

        $error = $this->validar($nombre, $descripcion, $duracion);

        if ($error !== null) {
            return ['error' => true, 'mensaje' => $error];
        }

        if ($this->modelo->existeNombre($nombre)) {
            return [
                'error' => true,
                'mensaje' => 'Ya existe una especialidad con ese nombre.'
            ];
        }

        if (!$this->modelo->crear($nombre, $descripcion, $duracion)) {
            return [
                'error' => true,
                'mensaje' => 'No se pudo registrar la especialidad.'
            ];
        }

        return [
            'error' => false,
            'mensaje' => 'Especialidad registrada correctamente.'
        ];
    }

    public function editar(int $id, array $datos): array
    {
        if ($id <= 0 || !$this->modelo->obtenerPorId($id)) {
            return [
                'error' => true,
                'mensaje' => 'La especialidad seleccionada no existe.'
            ];
        }

        $nombre = trim((string)($datos['nombre'] ?? ''));
        $descripcion = trim((string)($datos['descripcion'] ?? ''));
        $duracion = $this->obtenerDuracion($datos);

        $error = $this->validar($nombre, $descripcion, $duracion);

        if ($error !== null) {
            return ['error' => true, 'mensaje' => $error];
        }

        if ($this->modelo->existeNombre($nombre, $id)) {
            return [
                'error' => true,
                'mensaje' => 'Otra especialidad ya utiliza ese nombre.'
            ];
        }

        if (!$this->modelo->editar($id, $nombre, $descripcion, $duracion)) {
            return [
                'error' => true,
                'mensaje' => 'No se pudo actualizar la especialidad.'
            ];
        }

        return [
            'error' => false,
            'mensaje' => 'Especialidad actualizada correctamente.'
        ];
    }

    public function cambiarEstado(int $id, string $estado): array
    {
        if ($id <= 0 || !$this->modelo->obtenerPorId($id)) {
            return [
                'error' => true,
                'mensaje' => 'La especialidad no existe.'
            ];
        }

        if (!in_array($estado, ['Activa', 'Inactiva'], true)) {
            return [
                'error' => true,
                'mensaje' => 'El estado seleccionado no es válido.'
            ];
        }

        if (!$this->modelo->cambiarEstado($id, $estado)) {
            return [
                'error' => true,
                'mensaje' => 'No se pudo cambiar el estado.'
            ];
        }

        return [
            'error' => false,
            'mensaje' => 'Estado actualizado correctamente.'
        ];
    }

    private function validar(
        string $nombre,
        string $descripcion,
        mixed $duracion
    ): ?string {
        if ($nombre === '') {
            return 'El nombre de la especialidad es obligatorio.';
        }

        if (mb_strlen($nombre) > 100) {
            return 'El nombre no puede superar los 100 caracteres.';
        }

        if (mb_strlen($descripcion) > 500) {
            return 'La descripción no puede superar los 500 caracteres.';
        }

        if (
            $duracion === false ||
            $duracion === null ||
            $duracion < 5 ||
            $duracion > 480
        ) {
            return 'La duración debe ser un número entre 5 y 480 minutos.';
        }

        return null;
    }

    private function obtenerDuracion(array $datos): int|false
    {
        $valor = $datos['duracion'] ?? null;

        if (!is_string($valor) && !is_int($valor)) {
            return false;
        }

        $duracion = filter_var($valor, FILTER_VALIDATE_INT);

        return is_int($duracion) ? $duracion : false;
    }
}