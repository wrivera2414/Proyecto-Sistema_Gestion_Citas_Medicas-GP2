<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/api_security.php';
require_once dirname(__DIR__) . '/models/CitaModel.php';
require_once dirname(__DIR__) . '/models/ConsultaModel.php';

class ConsultaController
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
        $token = $_SESSION['csrf_consultas'] ?? null;
        session_write_close();
        if ($actor < 1) {
            jsonResponse(['success' => false, 'message' => 'Iniciá sesión para continuar.'], 401);
        }
        $rol = is_array($usuario) ? rolCanonico($usuario) : '';
        if (!in_array($rol, CitaModel::ROLES_CONSULTA, true)) {
            jsonResponse(['success' => false, 'message' => 'Tu rol no permite gestionar consultas.'], 403);
        }
        if ($metodo === 'POST' && (!is_string($token)
            || !hash_equals($token, $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''))) {
            jsonResponse(['success' => false, 'message' => 'Volvé a abrir consultas y reintentá.'], 403);
        }

        try {
            $db = Database::getConnection();
            $modelo = new ConsultaModel($db);
            $idMedico = null;
            if ($rol === 'Medico') {
                $idMedico = (new CitaModel($db))->idMedicoPorUsuario($actor);
                if ($idMedico === null) {
                    jsonResponse(['success' => false, 'message' => 'No tienes un perfil médico asignado.'], 403);
                }
            }

            if ($metodo === 'GET') {
                jsonResponse(['success' => true, 'data' => $modelo->listar($idMedico)]);
            }

            $datos = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
            if (!is_array($datos)) {
                throw new InvalidArgumentException('Enviá los datos de la consulta en JSON.');
            }

            $accion = $datos['accion'] ?? '';
            if ($accion === 'eliminar') {
                $idConsulta = $this->validarId($datos['id_consulta'] ?? null, 'consulta');
                $modelo->eliminar($idConsulta, $idMedico);
                jsonResponse(['success' => true, 'message' => 'Consulta eliminada.']);
            }

            if ($accion !== 'crear' && $accion !== 'editar') {
                throw new InvalidArgumentException('La acción de consulta no es válida.');
            }

            $consulta = [
                'id_cita' => $this->validarId($datos['id_cita'] ?? null, 'cita'),
                'fecha_consulta' => $this->validarFecha($datos['fecha'] ?? null),
                'motivo' => $this->validarTexto($datos, 'motivo'),
                'diagnostico' => $this->validarTexto($datos, 'diagnostico'),
                'tratamiento' => $this->validarTexto($datos, 'tratamiento'),
                'observaciones' => $this->validarTexto($datos, 'observaciones'),
            ];
            $idConsulta = $accion === 'editar'
                ? $this->validarId($datos['id_consulta'] ?? null, 'consulta')
                : null;
            $idConsulta = $modelo->guardar($consulta, $idConsulta, $idMedico);
            jsonResponse([
                'success' => true,
                'message' => 'Consulta guardada.',
                'data' => ['id_consulta' => $idConsulta],
            ], $accion === 'crear' ? 201 : 200);
        } catch (JsonException | InvalidArgumentException $error) {
            jsonResponse(['success' => false, 'message' => $error->getMessage()], 400);
        } catch (DomainException $error) {
            jsonResponse(['success' => false, 'message' => $error->getMessage()], 409);
        } catch (OutOfBoundsException $error) {
            jsonResponse(['success' => false, 'message' => $error->getMessage()], 404);
        } catch (PDOException $error) {
            if ($error->getCode() === '23000') {
                jsonResponse(['success' => false, 'message' => 'Esta cita ya tiene una consulta registrada.'], 409);
            }
            error_log('Error en API de consultas: ' . get_class($error) . ' (' . $error->getCode() . ')');
            jsonResponse(['success' => false, 'message' => 'No se pudo guardar la consulta.'], 500);
        } catch (Throwable $error) {
            error_log('Error en API de consultas: ' . get_class($error) . ' (' . $error->getCode() . ')');
            jsonResponse(['success' => false, 'message' => 'No se pudo procesar la consulta.'], 500);
        }
    }

    private function validarId(mixed $valor, string $campo): int
    {
        $id = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
        if ((!is_string($valor) && !is_int($valor)) || $id === false) {
            throw new InvalidArgumentException("Ingresá un ID de $campo válido.");
        }

        return $id;
    }

    private function validarFecha(mixed $fecha): string
    {
        $dia = is_string($fecha) && preg_match('/^\d{4}-\d{2}-\d{2}$/D', $fecha) === 1
            ? DateTimeImmutable::createFromFormat('!Y-m-d', $fecha)
            : false;
        if (!$dia || $dia->format('Y-m-d') !== $fecha || $fecha > date('Y-m-d')) {
            throw new InvalidArgumentException('Ingresá una fecha válida que no sea futura.');
        }

        return $fecha;
    }

    private function validarTexto(array $datos, string $campo): ?string
    {
        $valor = $datos[$campo] ?? '';
        if (!is_string($valor)) {
            throw new InvalidArgumentException("El campo $campo debe ser texto.");
        }
        $valor = trim($valor);
        if (strlen($valor) > 60000) {
            throw new InvalidArgumentException("El campo $campo es demasiado extenso.");
        }

        return $valor === '' ? null : $valor;
    }
}
