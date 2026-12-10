<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/CitaModel.php';

class CitaController
{
    public function handleRequest(): never
    {
        $metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        if (!in_array($metodo, ['GET', 'POST'], true)) {
            header('Allow: GET, POST');

            jsonResponse([
                'success' => false,
                'message' => 'Método no permitido.'
            ], 405);
        }

        try {
            if ($metodo === 'GET') {
                $cita = $_GET;
            } else {
                $contenido = file_get_contents('php://input');

                $cita = json_decode(
                    $contenido ?: '{}',
                    true,
                    512,
                    JSON_THROW_ON_ERROR
                );

                if (!is_array($cita)) {
                    throw new InvalidArgumentException(
                        'Los datos enviados no son válidos.'
                    );
                }
            }

            $modelo = new CitaModel(Database::getConnection());

            // BUSCAR PACIENTE POR NÚMERO DE IDENTIDAD
            if ($metodo === 'GET' && ($cita['accion'] ?? '') === 'buscar_paciente') {
                $identidad = trim((string) ($cita['identidad'] ?? ''));

                if ($identidad === '') {
                    throw new InvalidArgumentException('Escribe el número de identidad del paciente.');
                }

                $paciente = $modelo->obtenerPacientePorIdentidad($identidad);

                if ($paciente === null) {
                    jsonResponse([
                        'success' => false,
                        'message' => 'No existe un paciente registrado con esa identidad.'
                    ], 404);
                }

                jsonResponse([
                    'success' => true,
                    'data' => $paciente
                ], 200);
            }

            // BUSCAR MÉDICO POR NÚMERO DE COLEGIADO
            if ($metodo === 'GET' && ($cita['accion'] ?? '') === 'buscar_medico') {
                $colegiado = trim((string) ($cita['colegiado'] ?? ''));

                if ($colegiado === '') {
                    throw new InvalidArgumentException('Escribe el número de colegiado del médico.');
                }

                $medico = $modelo->obtenerMedicoPorColegiado($colegiado);

                if ($medico === null) {
                    jsonResponse([
                        'success' => false,
                        'message' => 'No existe un médico registrado con ese número de colegiado.'
                    ], 404);
                }

                jsonResponse([
                    'success' => true,
                    'data' => $medico
                ], 200);
            }

            // LISTAR CITAS
            if ($metodo === 'GET' && ($cita['accion'] ?? '') === 'listar') {
                jsonResponse([
                    'success' => true,
                    'data' => $modelo->listar()
                ], 200);
            }

            // CONSULTAR DISPONIBILIDAD
            if ($metodo === 'GET') {
                $this->validarHorario($cita);

                jsonResponse([
                    'success' => true,
                    'disponible' => !$modelo->hayCruce($cita)
                ], 200);
            }

            // VALIDAR ID PARA LAS ACCIONES
            if (
                in_array(
                    $cita['accion'] ?? '',
                    ['editar', 'eliminar', 'actualizar_estado'],
                    true
                )
            ) {
                $idCita = $this->validarId(
                    $cita['id_cita'] ?? null,
                    'cita'
                );
            }

            // ACTUALIZAR ESTADO
            if (($cita['accion'] ?? '') === 'actualizar_estado') {

                $estado = trim((string) ($cita['estado'] ?? ''));

                if (!in_array(
                    $estado,
                    ['Confirmada', 'Cancelada', 'Atendida'],
                    true
                )) {
                    throw new InvalidArgumentException(
                        'El estado solicitado no es válido.'
                    );
                }

                $modelo->actualizarEstado($idCita, $estado);

                jsonResponse([
                    'success' => true,
                    'message' => 'Estado de la cita actualizado correctamente.'
                ], 200);
            }

            // EDITAR CITA
            if (($cita['accion'] ?? '') === 'editar') {

                $this->validarHorario($cita);

                $datos = $this->validarDatosCita($cita);

                $modelo->actualizar($idCita, $datos);

                jsonResponse([
                    'success' => true,
                    'message' => 'Cita actualizada correctamente.'
                ], 200);
            }

            // ELIMINAR CITA
            if (($cita['accion'] ?? '') === 'eliminar') {

                $modelo->eliminar($idCita);

                jsonResponse([
                    'success' => true,
                    'message' => 'Cita eliminada correctamente.'
                ], 200);
            }

            // REGISTRAR CITA
            $this->validarHorario($cita);

            $datos = $this->validarDatosCita($cita);

            $id = $modelo->crear($datos);

            if ($id === null) {
                jsonResponse([
                    'success' => false,
                    'message' => 'El médico ya tiene una cita en ese horario.'
                ], 409);
            }

            jsonResponse([
                'success' => true,
                'message' => 'Cita registrada correctamente.',
                'id_cita' => $id
            ], 201);

        } catch (JsonException | InvalidArgumentException $error) {
            jsonResponse([
                'success' => false,
                'message' => $error->getMessage()
            ], 400);

        } catch (Throwable $error) {
            error_log($error->getMessage());

            jsonResponse([
                'success' => false,
                'message' => 'No se pudo procesar la cita.'
            ], 500);
        }
    }

    private function validarDatosCita(array $cita): array
    {
        $identidad = trim((string) ($cita['identidad'] ?? ''));
        $colegiado = trim((string) ($cita['colegiado'] ?? ''));

        if ($identidad === '') {
            throw new InvalidArgumentException('Debes ingresar la identidad del paciente.');
        }

        if ($colegiado === '') {
            throw new InvalidArgumentException('Debes ingresar el número de colegiado del médico.');
        }

        $conexion = Database::getConnection();

        $stmtPaciente = $conexion->prepare(
            'SELECT id_paciente
             FROM pacientes
             WHERE identidad = :identidad
             LIMIT 1'
        );

        $stmtPaciente->execute(['identidad' => $identidad]);

        $idPaciente = $stmtPaciente->fetchColumn();

        if ($idPaciente === false) {
            throw new InvalidArgumentException('No existe un paciente registrado con esa identidad.');
        }

        $stmtMedico = $conexion->prepare(
            'SELECT id_medico
             FROM medicos
             WHERE numero_colegiado = :colegiado
             LIMIT 1'
        );

        $stmtMedico->execute(['colegiado' => $colegiado]);

        $idMedico = $stmtMedico->fetchColumn();

        if ($idMedico === false) {
            throw new InvalidArgumentException('No existe un médico registrado con ese número de colegiado.');
        }

        $idPaciente = (int) $idPaciente;
        $idMedico = (int) $idMedico;

        $motivo = trim((string) ($cita['motivo'] ?? ''));

        if (mb_strlen($motivo) > 200) {
            throw new InvalidArgumentException(
                'El motivo no puede superar los 200 caracteres.'
            );
        }

        return [
            'id_paciente' => $idPaciente,
            'id_medico' => $idMedico,
            'fecha' => $cita['fecha'],
            'hora' => $cita['hora'],
            'hora_fin' => $cita['hora_fin'],
            'motivo' => $motivo === '' ? null : $motivo
        ];
    }

    private function validarHorario(array $cita): void
    {
        $fecha = $cita['fecha'] ?? '';
        $hora = $cita['hora'] ?? '';
        $horaFin = $cita['hora_fin'] ?? '';

        if (
            !is_string($fecha) ||
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)
        ) {
            throw new InvalidArgumentException('La fecha no es válida.');
        }

        $fechaObjeto = DateTime::createFromFormat('!Y-m-d', $fecha);

        if (
            !$fechaObjeto ||
            $fechaObjeto->format('Y-m-d') !== $fecha
        ) {
            throw new InvalidArgumentException('La fecha no es válida.');
        }

        $this->validarHora($hora);
        $this->validarHora($horaFin);

        if ($horaFin <= $hora) {
            throw new InvalidArgumentException(
                'La hora final debe ser posterior a la hora inicial.'
            );
        }
    }

    private function validarHora(mixed $hora): void
    {
        if (
            !is_string($hora) ||
            !preg_match(
                '/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/',
                $hora
            )
        ) {
            throw new InvalidArgumentException('La hora no es válida.');
        }
    }

    private function validarId(mixed $id, string $tipo): int
    {
        $valor = filter_var($id, FILTER_VALIDATE_INT);

        if ($valor === false || $valor <= 0) {
            throw new InvalidArgumentException(
                "El ID del {$tipo} no es válido."
            );
        }

        return $valor;
    }
}