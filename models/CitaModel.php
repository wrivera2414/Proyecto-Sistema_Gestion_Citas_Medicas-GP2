<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class CitaModel
{
    public const ESTADOS = ['Pendiente', 'Confirmada', 'Cancelada', 'Atendida'];
    public const ROLES_AGENDA = ['Administrador', 'Recepcionista'];

    public function __construct(private PDO $db)
    {
    }

    public function agenda(int $pagina, string $texto, string $fecha, string $estado): array
    {
        $filtros = [];
        $parametros = [];
        if ($texto !== '') {
            $patron = '%' . strtr($texto, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $filtros[] = "(CAST(c.id_cita AS CHAR) LIKE ? ESCAPE '!'
                OR CONCAT(p.nombres, ' ', p.apellidos) LIKE ? ESCAPE '!'
                OR CONCAT(m.nombres, ' ', m.apellidos) LIKE ? ESCAPE '!')";
            $parametros = [$patron, $patron, $patron];
        }
        if ($fecha !== '') {
            $filtros[] = 'c.fecha = ?';
            $parametros[] = $fecha;
        }
        if ($estado !== '') {
            $filtros[] = 'c.estado = ?';
            $parametros[] = $estado;
        }
        $origen = ' FROM citas c
            JOIN pacientes p ON p.id_paciente = c.id_paciente
            JOIN medicos m ON m.id_medico = c.id_medico';
        if ($filtros !== []) {
            $origen .= ' WHERE ' . implode(' AND ', $filtros);
        }
        $conteo = $this->db->prepare('SELECT c.estado, COUNT(*) AS cantidad' . $origen . ' GROUP BY c.estado');
        $conteo->execute($parametros);
        $resumen = array_fill_keys(self::ESTADOS, 0);
        $total = 0;
        foreach ($conteo->fetchAll() as $fila) {
            $cantidad = (int) $fila['cantidad'];
            $total += $cantidad;
            if (isset($resumen[$fila['estado']])) {
                $resumen[$fila['estado']] = $cantidad;
            }
        }
        $paginas = max(1, (int) ceil($total / 25));
        $pagina = min($pagina, $paginas);
        $consulta = $this->db->prepare(
            "SELECT c.id_cita, c.id_paciente, c.id_medico, c.fecha, c.hora, c.hora_fin, c.motivo, c.estado,
                    CONCAT(p.nombres, ' ', p.apellidos) AS paciente,
                    CONCAT(m.nombres, ' ', m.apellidos) AS medico"
            . $origen . ' ORDER BY c.fecha DESC, c.hora DESC, c.id_cita DESC LIMIT 25 OFFSET ?'
        );
        foreach ($parametros as $indice => $valor) {
            $consulta->bindValue($indice + 1, $valor, PDO::PARAM_STR);
        }
        $consulta->bindValue(count($parametros) + 1, ($pagina - 1) * 25, PDO::PARAM_INT);
        $consulta->execute();

        return ['citas' => $consulta->fetchAll(), 'resumen' => $resumen,
            'total' => $total, 'pagina' => $pagina, 'paginas' => $paginas];
    }

    /** Misael Escaño - Las citas canceladas liberan el horario del médico. */
    public function hayCruce(array $cita, ?int $excluir = null, bool $bloquear = false): bool
    {
        $sql = "SELECT id_cita FROM citas
                WHERE id_medico = ? AND fecha = ?
                  AND (estado IS NULL OR estado <> 'Cancelada')
                  AND hora < ? AND hora_fin > ?";
        $parametros = [$cita['id_medico'], $cita['fecha'], $cita['hora_fin'], $cita['hora']];
        if ($excluir !== null) {
            $sql .= ' AND id_cita <> ?';
            $parametros[] = $excluir;
        }
        $consulta = $this->db->prepare($sql . ' LIMIT 1' . ($bloquear ? ' FOR UPDATE' : ''));
        $consulta->execute($parametros);
        return $consulta->fetchColumn() !== false;
    }

    public function guardar(array $cita, int $actor, ?int $id): ?int
    {
        $this->iniciarTransaccion();
        try {
            // Serializa las reservas para el médico de destino antes de comprobar cruces.
            $medico = $this->db->prepare('SELECT id_medico FROM medicos WHERE id_medico = ? FOR UPDATE');
            $medico->execute([$cita['id_medico']]);
            if ($medico->fetchColumn() === false) {
                throw new InvalidArgumentException('El médico no existe.');
            }

            $anterior = $id === null ? null : $this->estadoActual($id);
            $paciente = $this->db->prepare('SELECT id_paciente FROM pacientes WHERE id_paciente = ?');
            $paciente->execute([$cita['id_paciente']]);
            if ($paciente->fetchColumn() === false) {
                throw new InvalidArgumentException('El paciente no existe.');
            }

            if ($cita['estado'] !== 'Cancelada' && $this->hayCruce($cita, $id, true)) {
                $this->db->rollBack();
                return null;
            }

            if ($id === null) {
                $guardar = $this->db->prepare(
                    'INSERT INTO citas (id_paciente, id_medico, fecha, hora, hora_fin, motivo, estado)
                     VALUES (:id_paciente, :id_medico, :fecha, :hora, :hora_fin, :motivo, :estado)'
                );
                $guardar->execute($cita);
                $id = (int) $this->db->lastInsertId();
                $accion = 'Creada';
            } else {
                $guardar = $this->db->prepare(
                    'UPDATE citas SET id_paciente = :id_paciente, id_medico = :id_medico,
                        fecha = :fecha, hora = :hora, hora_fin = :hora_fin, motivo = :motivo, estado = :estado
                     WHERE id_cita = :id_cita'
                );
                $guardar->execute($cita + ['id_cita' => $id]);
                $accion = $cita['estado'] === 'Cancelada' && $anterior !== 'Cancelada' ? 'Cancelada' : 'Editada';
            }
            $this->registrar($id, $actor, $accion, $anterior, $cita['estado']);
            $this->db->commit();
            return $id;
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
    }

    public function cancelar(int $id, int $actor): void
    {
        $this->iniciarTransaccion();
        try {
            $anterior = $this->estadoActual($id);
            if ($anterior !== 'Cancelada') {
                $consulta = $this->db->prepare("UPDATE citas SET estado = 'Cancelada' WHERE id_cita = ?");
                $consulta->execute([$id]);
                $this->registrar($id, $actor, 'Cancelada', $anterior, 'Cancelada');
            }
            $this->db->commit();
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
    }

    private function iniciarTransaccion(): void
    {
        $version = (string) $this->db->getAttribute(PDO::ATTR_SERVER_VERSION);
        if (stripos($version, 'TiDB') !== false) {
            $this->db->exec("SET SESSION tidb_txn_mode = 'pessimistic'");
        }
        $this->db->beginTransaction();
    }

    private function estadoActual(int $id): ?string
    {
        $consulta = $this->db->prepare('SELECT estado FROM citas WHERE id_cita = ? FOR UPDATE');
        $consulta->execute([$id]);
        $estado = $consulta->fetchColumn();
        if ($estado === false) {
            throw new OutOfBoundsException('No se encontró la cita.');
        }
        return $estado;
    }

    private function registrar(int $id, int $actor, string $accion, ?string $anterior, string $nuevo): void
    {
        $consulta = $this->db->prepare(
            'INSERT INTO bitacora_citas (id_cita, id_usuario, accion, estado_anterior, estado_nuevo)
             VALUES (?, ?, ?, ?, ?)'
        );
        $consulta->execute([$id, $actor, $accion, $anterior, $nuevo]);
    }
}
