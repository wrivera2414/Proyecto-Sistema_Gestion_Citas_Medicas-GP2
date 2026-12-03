<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/CitaModel.php';

class CitaController

        /**
 * Misael Escaño - Controlador del API de citas.
 *
 * Recibe las solicitudes que public/index.php envía cuando
 * la URL lleva ?api=citas.
 *
 * GET: valida el ID del médico, la fecha y las horas.
 * Luego consulta al modelo si hay un cruce de horario.
 *
 * POST: recibe los datos en JSON, valida el paciente,
 * el médico, la fecha y las horas, y le pide al modelo
 * que guarde la cita si el horario está libre.
 *
 * Responde en JSON con 201 si la cita se guarda,
 * 400 si los datos son inválidos o 409 si hay un cruce.
 */
{
    public function handleRequest(): never
    {
        $metodo = $_SERVER['REQUEST_METHOD'];
        if ($metodo !== 'GET' && $metodo !== 'POST') {
            header('Allow: GET, POST');
            jsonResponse(['success' => false, 'message' => 'Método no permitido.'], 405);
        }

        try {
            $datos = $metodo === 'GET'
                ? $_GET
                : json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
            if (!is_array($datos)) {
                throw new InvalidArgumentException('Enviá los datos de la cita en JSON.');
            }

            $cita = $this->validarHorario($datos);
            if ($metodo === 'POST') {
                $cita['id_paciente'] = $this->validarId($datos['id_paciente'] ?? null, 'paciente');
                $motivo = $datos['motivo'] ?? '';
                if (!is_string($motivo) || preg_match('/^.{0,200}$/usD', $motivo) !== 1) {
                    throw new InvalidArgumentException('El motivo admite hasta 200 caracteres.');
                }
                $cita['motivo'] = trim($motivo) === '' ? null : trim($motivo);
            }

            $modelo = new CitaModel(Database::getConnection());
            if ($metodo === 'GET') {
                jsonResponse(['success' => true, 'data' => ['disponible' => !$modelo->hayCruce($cita)]]);
            }

            $id = $modelo->crear($cita);
            if ($id === null) {
                jsonResponse(['success' => false, 'message' => 'El médico ya tiene una cita en ese horario.'], 409);
            }
            jsonResponse(['success' => true, 'message' => 'Cita guardada.', 'data' => ['id_cita' => $id]], 201);
        } catch (JsonException | InvalidArgumentException $error) {
            jsonResponse(['success' => false, 'message' => $error->getMessage()], 400);
        } catch (Throwable $error) {
            error_log($error->getMessage());
            jsonResponse(['success' => false, 'message' => 'No se pudo procesar la cita.'], 500);
        }
    }

    private function validarHorario(array $datos): array
    {
        $fecha = $datos['fecha'] ?? '';
        $dia = is_string($fecha) ? DateTimeImmutable::createFromFormat('!Y-m-d', $fecha) : false;
        if (!$dia || $dia->format('Y-m-d') !== $fecha || $fecha < '1000-01-01') {
            throw new InvalidArgumentException('Ingresá una fecha válida.');
        }

        $hora = $this->validarHora($datos['hora'] ?? null);
        $fin = $this->validarHora($datos['hora_fin'] ?? null);
        if ($fin <= $hora) {
            throw new InvalidArgumentException('La hora final debe ser posterior a la hora de inicio.');
        }

        return [
            'id_medico' => $this->validarId($datos['id_medico'] ?? null, 'médico'),
            'fecha' => $fecha,
            'hora' => $hora,
            'hora_fin' => $fin,
        ];
    }

    private function validarHora(mixed $valor): string
    {
        if (!is_string($valor) || preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9](?::[0-5][0-9])?$/D', $valor) !== 1) {
            throw new InvalidArgumentException('Ingresá las horas en formato HH:MM o HH:MM:SS.');
        }
        return strlen($valor) === 5 ? $valor . ':00' : $valor;
    }

    private function validarId(mixed $valor, string $campo): int
    {
        $id = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
        if ((!is_string($valor) && !is_int($valor)) || $id === false) {
            throw new InvalidArgumentException("Ingresá un ID de $campo válido.");
        }
        return $id;
    }
}
