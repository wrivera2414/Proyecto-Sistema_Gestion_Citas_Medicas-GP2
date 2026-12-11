<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/models/HorarioModel.php';

class HorarioController
{
    private HorarioModel $modelo;

    public function __construct()
    {
        $this->modelo = new HorarioModel(Database::getConnection());
    }

    public function listar(?int $idMedico = null): array
    {
        return $this->modelo->obtenerTodos($idMedico);
    }

    public function idMedicoPorUsuario(int $idUsuario): ?int
    {
        return $this->modelo->idMedicoPorUsuario($idUsuario);
    }

    public function crear(array $entrada): array
    {
        $validacion = $this->validarDatos($entrada);
        if (!empty($validacion['error'])) {
            return $validacion;
        }

        $datos = $validacion['datos'];

        if (!$this->modelo->existeMedico($datos[':id_medico'])) {
            return ['error' => true, 'mensaje' => 'El médico seleccionado no existe.'];
        }

        if ($this->modelo->tieneConflicto($datos)) {
            return [
                'error' => true,
                'mensaje' => 'El médico ya tiene un horario superpuesto para ese día y fecha.'
            ];
        }

        $idHorario = $this->modelo->crear($datos);

        return [
            'error' => false,
            'mensaje' => 'Horario registrado correctamente.',
            'id_horario' => $idHorario
        ];
    }

    public function editar(int $idHorario, array $entrada): array
    {
        if ($idHorario <= 0 || !$this->modelo->existe($idHorario)) {
            return ['error' => true, 'mensaje' => 'El horario seleccionado no existe.'];
        }

        $validacion = $this->validarDatos($entrada);
        if (!empty($validacion['error'])) {
            return $validacion;
        }

        $datos = $validacion['datos'];

        if (!$this->modelo->existeMedico($datos[':id_medico'])) {
            return ['error' => true, 'mensaje' => 'El médico seleccionado no existe.'];
        }

        if ($this->modelo->tieneConflicto($datos, $idHorario)) {
            return [
                'error' => true,
                'mensaje' => 'El médico ya tiene un horario superpuesto para ese día y fecha.'
            ];
        }

        if (!$this->modelo->actualizar($idHorario, $datos)) {
            return ['error' => true, 'mensaje' => 'No se pudo actualizar el horario.'];
        }

        return ['error' => false, 'mensaje' => 'Horario actualizado correctamente.'];
    }

    public function eliminar(int $idHorario): array
    {
        if ($idHorario <= 0 || !$this->modelo->existe($idHorario)) {
            return ['error' => true, 'mensaje' => 'El horario seleccionado no existe.'];
        }

        if (!$this->modelo->eliminar($idHorario)) {
            return ['error' => true, 'mensaje' => 'No se pudo eliminar el horario.'];
        }

        return ['error' => false, 'mensaje' => 'Horario eliminado correctamente.'];
    }

    private function validarDatos(array $entrada): array
    {
        $leer = static function (string $campo) use ($entrada): string {
            $valor = $entrada[$campo] ?? '';

            return is_string($valor) || is_numeric($valor)
                ? trim((string)$valor)
                : '';
        };

        $idMedicoEntrada = $entrada['id_medico'] ?? null;
        $idMedico = is_scalar($idMedicoEntrada)
            ? filter_var($idMedicoEntrada, FILTER_VALIDATE_INT)
            : false;
        $dia = $leer('dia_semana');
        $fechaEntrada = $entrada['fecha_atencion'] ?? null;
        $fechaTexto = is_string($fechaEntrada) ? trim($fechaEntrada) : '';
        $fecha = $fechaTexto !== '' ? $fechaTexto : null;
        $horaInicio = $leer('hora_inicio');
        $horaFin = $leer('hora_fin');
        $errores = [];
        $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];

        if ($idMedico === false || $idMedico === null || $idMedico <= 0) {
            $errores[] = 'Selecciona un médico válido.';
        }

        if (!in_array($dia, $dias, true)) {
            $errores[] = 'Selecciona un día de la semana válido.';
        }

        if ($fechaEntrada !== null && !is_string($fechaEntrada)) {
            $errores[] = 'La fecha de atención no es válida.';
        } elseif ($fecha !== null) {
            $fechaParseada = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
            $erroresFecha = DateTimeImmutable::getLastErrors();

            if (
                $fechaParseada === false
                || ($erroresFecha !== false && ($erroresFecha['warning_count'] > 0 || $erroresFecha['error_count'] > 0))
                || $fechaParseada->format('Y-m-d') !== $fecha
            ) {
                $errores[] = 'La fecha de atención no tiene un formato válido.';
            } else {
                $diasPorNumero = [
                    1 => 'Lunes',
                    2 => 'Martes',
                    3 => 'Miércoles',
                    4 => 'Jueves',
                    5 => 'Viernes',
                    6 => 'Sábado',
                    7 => 'Domingo',
                ];

                if ($dia !== $diasPorNumero[(int)$fechaParseada->format('N')]) {
                    $errores[] = 'El día de la semana debe coincidir con la fecha de atención.';
                }
            }
        }

        if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $horaInicio)) {
            $errores[] = 'Ingresa una hora de inicio válida.';
        }

        if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $horaFin)) {
            $errores[] = 'Ingresa una hora de finalización válida.';
        } elseif ($horaFin <= $horaInicio) {
            $errores[] = 'La hora de finalización debe ser posterior a la hora de inicio.';
        }

        if ($errores !== []) {
            return ['error' => true, 'mensaje' => implode(' ', $errores)];
        }

        return [
            'error' => false,
            'datos' => [
                ':id_medico' => $idMedico,
                ':dia_semana' => $dia,
                ':fecha_atencion' => $fecha,
                ':hora_inicio' => $horaInicio,
                ':hora_fin' => $horaFin,
            ],
        ];
    }
}
