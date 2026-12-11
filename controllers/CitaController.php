<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/CitaModel.php';
require_once __DIR__ . '/../config/api_security.php';

/** Misael Escaño - API de la agenda de citas. */
class CitaController
{
    public function handleRequest(): never
    {
        $metodo = $_SERVER['REQUEST_METHOD'];
        if ($metodo !== 'GET' && $metodo !== 'POST') {
            header('Allow: GET, POST');
            jsonResponse(['success' => false, 'message' => 'Método no permitido.'], 405);
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $usuario = $_SESSION['usuario'] ?? [];
        $actor = (int) ($usuario['id'] ?? 0);
        $token = $_SESSION['csrf_citas'] ?? null;
        session_write_close();
        if ($actor < 1) {
            jsonResponse(['success' => false, 'message' => 'Iniciá sesión para continuar.'], 401);
        }
        $rol = is_array($usuario) ? rolCanonico($usuario) : '';
        $accionGet = $_GET['accion'] ?? '';
        $esConsulta = $metodo === 'GET'
            && in_array($accionGet, ['agenda', 'opciones', 'calendario'], true)
            && in_array($rol, CitaModel::ROLES_CONSULTA, true);
        if (!in_array($rol, CitaModel::ROLES_AGENDA, true) && !$esConsulta) {
            jsonResponse(['success' => false, 'message' => 'Tu rol no permite gestionar citas.'], 403);
        }
        if ($metodo === 'POST' && (!is_string($token)
            || !hash_equals($token, $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''))) {
            jsonResponse(['success' => false, 'message' => 'Volvé a abrir la agenda y reintentá.'], 403);
        }

        try {
            $modelo = new CitaModel(Database::getConnection());
            if ($metodo === 'GET') {
                if (($_GET['accion'] ?? '') === 'calendario') {
                    $inicio = $this->validarFecha($_GET['inicio'] ?? null);
                    $fin = $this->validarFecha($_GET['fin'] ?? null);
                    $fechaInicio = DateTimeImmutable::createFromFormat('!Y-m-d', $inicio);
                    $fechaFin = DateTimeImmutable::createFromFormat('!Y-m-d', $fin);
                    if (
                        $fechaInicio === false
                        || $fechaFin === false
                        || $fechaFin <= $fechaInicio
                        || $fechaInicio->diff($fechaFin)->days > 42
                    ) {
                        throw new InvalidArgumentException('El rango del calendario no es válido.');
                    }

                    $idMedico = $rol === 'Medico' ? $modelo->idMedicoPorUsuario($actor) : null;
                    if ($rol === 'Medico' && $idMedico === null) {
                        jsonResponse(['success' => false, 'message' => 'No tienes un perfil médico asignado.'], 403);
                    }

                    jsonResponse([
                        'success' => true,
                        'data' => $modelo->calendario($inicio, $fin, $idMedico),
                    ]);
                }
                if (($_GET['accion'] ?? '') === 'horarios') {
                    $idMedico = $this->validarId($_GET['id_medico'] ?? null, 'médico');
                    jsonResponse([
                        'success' => true,
                        'data' => $modelo->horariosMedico($idMedico),
                    ]);
                }
                if (($_GET['accion'] ?? '') === 'opciones') {
                    $idMedico = $rol === 'Medico' ? $modelo->idMedicoPorUsuario($actor) : null;
                    if ($rol === 'Medico' && $idMedico === null) {
                        jsonResponse(['success' => false, 'message' => 'No tienes un perfil médico asignado.'], 403);
                    }
                    jsonResponse(['success' => true, 'data' => $modelo->opciones($idMedico)]);
                }
                if (($_GET['accion'] ?? '') === 'agenda') {
                    $pagina = filter_var($_GET['pagina'] ?? 1, FILTER_VALIDATE_INT, [
                        'options' => ['min_range' => 1, 'max_range' => 1000000],
                    ]);
                    $texto = $_GET['buscar'] ?? '';
                    $fecha = $_GET['fecha'] ?? '';
                    $estado = $_GET['estado'] ?? '';
                    if (!$pagina || !is_string($texto) || strlen($texto) > 400
                        || ($estado !== '' && !in_array($estado, CitaModel::ESTADOS, true))) {
                        throw new InvalidArgumentException('Filtros de agenda inválidos.');
                    }
                    $fecha = $fecha === '' ? '' : $this->validarFecha($fecha);
                    $idMedico = $rol === 'Medico' ? $modelo->idMedicoPorUsuario($actor) : null;
                    if ($rol === 'Medico' && $idMedico === null) {
                        jsonResponse(['success' => false, 'message' => 'No tienes un perfil médico asignado.'], 403);
                    }
                    jsonResponse([
                        'success' => true,
                        'data' => $modelo->agenda($pagina, trim($texto), $fecha, $estado, $idMedico),
                    ]);
                }
                $horario = $this->validarHorario($_GET);
                $disponible = $modelo->tieneHorarioLaboral($horario)
                    && !$modelo->hayCruce($horario);
                jsonResponse(['success' => true, 'data' => ['disponible' => $disponible]]);
            }

            $datos = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
            if (!is_array($datos)) {
                throw new InvalidArgumentException('Enviá los datos de la cita en JSON.');
            }
            if (($_GET['accion'] ?? '') === 'cancelar') {
                $id = $this->validarId($datos['id_cita'] ?? null, 'cita');
                $modelo->cancelar($id, $actor);
                jsonResponse(['success' => true, 'message' => 'Cita cancelada.']);
            }

            $cita = $this->validarHorario($datos);
            $cita['id_paciente'] = $this->validarId($datos['id_paciente'] ?? null, 'paciente');
            $motivo = $datos['motivo'] ?? '';
            if (!is_string($motivo) || preg_match('/^.{0,200}$/usD', $motivo) !== 1) {
                throw new InvalidArgumentException('El motivo admite hasta 200 caracteres.');
            }
            $motivo = trim($motivo);
            $cita['motivo'] = $motivo === '' ? null : $motivo;
            $cita['estado'] = $datos['estado'] ?? 'Pendiente';
            if (!in_array($cita['estado'], CitaModel::ESTADOS, true)) {
                throw new InvalidArgumentException('Seleccioná un estado válido.');
            }

            $editar = ($_GET['accion'] ?? '') === 'editar';
            $id = $editar ? $this->validarId($datos['id_cita'] ?? null, 'cita') : null;
            if (!$editar && $cita['fecha'] < date('Y-m-d')) {
                throw new InvalidArgumentException('La fecha de la nueva cita ya pasó.');
            }
            $id = $modelo->guardar($cita, $actor, $id);
            if ($id === null) {
                jsonResponse(['success' => false, 'message' => 'El médico ya tiene una cita en ese horario.'], 409);
            }
            jsonResponse(['success' => true, 'message' => 'Cita guardada.', 'data' => ['id_cita' => $id]], $editar ? 200 : 201);
        } catch (JsonException | InvalidArgumentException $error) {
            jsonResponse(['success' => false, 'message' => $error->getMessage()], 400);
        } catch (OutOfBoundsException $error) {
            jsonResponse(['success' => false, 'message' => $error->getMessage()], 404);
        } catch (DomainException $error) {
            jsonResponse(['success' => false, 'message' => $error->getMessage()], 409);
        } catch (Throwable $error) {
            error_log('Error en API de citas: ' . get_class($error) . ' (' . $error->getCode() . ')');
            jsonResponse(['success' => false, 'message' => 'No se pudo procesar la cita.'], 500);
        }
    }

    private function validarHorario(array $datos): array
    {
        $fecha = $this->validarFecha($datos['fecha'] ?? null);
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

    private function validarFecha(mixed $fecha): string
    {
        $dia = is_string($fecha) && preg_match('/^\d{4}-\d{2}-\d{2}$/D', $fecha) === 1
            ? DateTimeImmutable::createFromFormat('!Y-m-d', $fecha)
            : false;
        if (!$dia || $dia->format('Y-m-d') !== $fecha || $fecha < '1000-01-01') {
            throw new InvalidArgumentException('Ingresá una fecha válida.');
        }

        return $fecha;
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
