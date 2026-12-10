<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class CitaModel
{
    public function __construct(private PDO $db)
    {
    }

    public function obtenerPacientePorIdentidad(string $identidad): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_paciente, identidad, nombres, apellidos, telefono
             FROM pacientes
             WHERE identidad = :identidad
             LIMIT 1'
        );
        $stmt->execute(['identidad' => $identidad]);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        return $fila ?: null;
    }

    public function obtenerMedicoPorColegiado(string $colegiado): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT m.id_medico, m.numero_colegiado AS colegiado,
                    m.nombres, m.apellidos, e.nombre AS especialidad
             FROM medicos m
             INNER JOIN especialidades e ON e.id_especialidad = m.id_especialidad
             WHERE m.numero_colegiado = :colegiado
             LIMIT 1'
        );
        $stmt->execute(['colegiado' => $colegiado]);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        return $fila ?: null;
    }

    public function hayCruce(array $cita): bool
    {
        $consulta = $this->db->prepare(
            "SELECT id_cita
             FROM citas
             WHERE id_medico = :id_medico
               AND fecha = :fecha
               AND (estado IS NULL OR estado <> 'Cancelada')
               AND hora < :hora_fin
               AND hora_fin > :hora
             LIMIT 1"
        );

        $consulta->execute([
            'id_medico' => $cita['id_medico'],
            'fecha' => $cita['fecha'],
            'hora_fin' => $cita['hora_fin'],
            'hora' => $cita['hora'],
        ]);

        return $consulta->fetchColumn() !== false;
    }

    public function listar(): array
    {
        $consulta = $this->db->prepare(
            "SELECT
                c.id_cita,
                c.id_paciente,
                c.id_medico,
                c.fecha,
                c.hora,
                c.hora_fin,
                c.motivo,
                c.estado,
                CONCAT_WS(' ', p.nombres, p.apellidos) AS paciente,
                p.identidad AS identidad_paciente,
                CONCAT_WS(' ', m.nombres, m.apellidos) AS medico,
                m.numero_colegiado AS colegiado_medico,
                e.nombre AS especialidad
             FROM citas c
             INNER JOIN pacientes p
                ON p.id_paciente = c.id_paciente
             INNER JOIN medicos m
                ON m.id_medico = c.id_medico
             INNER JOIN especialidades e
                ON e.id_especialidad = m.id_especialidad
             ORDER BY c.fecha ASC, c.hora ASC"
        );

        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear(array $cita): ?int
    {
        $this->db->beginTransaction();

        try {
            $medico = $this->db->prepare(
                'SELECT id_medico
                 FROM medicos
                 WHERE id_medico = ?
                 FOR UPDATE'
            );

            $medico->execute([$cita['id_medico']]);

            if ($medico->fetchColumn() === false) {
                throw new InvalidArgumentException('El médico no existe.');
            }

            $paciente = $this->db->prepare(
                'SELECT id_paciente
                 FROM pacientes
                 WHERE id_paciente = ?'
            );

            $paciente->execute([$cita['id_paciente']]);

            if ($paciente->fetchColumn() === false) {
                throw new InvalidArgumentException('El paciente no existe.');
            }

            if ($this->hayCruce($cita)) {
                $this->db->rollBack();
                return null;
            }

            $insertar = $this->db->prepare(
                'INSERT INTO citas
                    (id_paciente, id_medico, fecha, hora, hora_fin, motivo)
                 VALUES
                    (:id_paciente, :id_medico, :fecha, :hora, :hora_fin, :motivo)'
            );

            $insertar->execute($cita);

            $id = (int) $this->db->lastInsertId();

            $this->db->commit();

            return $id;

        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $error;
        }
    }

    /**
     * Edita los datos de una cita sin modificar su estado.
     */
    public function actualizar(int $idCita, array $cita): bool
    {
        $this->db->beginTransaction();

        try {
            $actual = $this->db->prepare(
                'SELECT id_cita
                 FROM citas
                 WHERE id_cita = ?
                 FOR UPDATE'
            );

            $actual->execute([$idCita]);

            if ($actual->fetchColumn() === false) {
                throw new InvalidArgumentException('La cita no existe.');
            }

            $medico = $this->db->prepare(
                'SELECT id_medico
                 FROM medicos
                 WHERE id_medico = ?
                 FOR UPDATE'
            );

            $medico->execute([$cita['id_medico']]);

            if ($medico->fetchColumn() === false) {
                throw new InvalidArgumentException('El médico no existe.');
            }

            $paciente = $this->db->prepare(
                'SELECT id_paciente
                 FROM pacientes
                 WHERE id_paciente = ?'
            );

            $paciente->execute([$cita['id_paciente']]);

            if ($paciente->fetchColumn() === false) {
                throw new InvalidArgumentException('El paciente no existe.');
            }

            $cruce = $this->db->prepare(
                "SELECT id_cita
                 FROM citas
                 WHERE id_medico = :id_medico
                   AND fecha = :fecha
                   AND id_cita <> :id_cita
                   AND (estado IS NULL OR estado <> 'Cancelada')
                   AND hora < :hora_fin
                   AND hora_fin > :hora
                 LIMIT 1"
            );

            $cruce->execute([
                'id_medico' => $cita['id_medico'],
                'fecha' => $cita['fecha'],
                'id_cita' => $idCita,
                'hora_fin' => $cita['hora_fin'],
                'hora' => $cita['hora'],
            ]);

            if ($cruce->fetchColumn() !== false) {
                throw new InvalidArgumentException(
                    'El médico ya tiene otra cita en ese horario.'
                );
            }

            $actualizar = $this->db->prepare(
                'UPDATE citas
                 SET id_paciente = :id_paciente,
                     id_medico = :id_medico,
                     fecha = :fecha,
                     hora = :hora,
                     hora_fin = :hora_fin,
                     motivo = :motivo
                 WHERE id_cita = :id_cita'
            );

            $actualizar->execute([
                'id_paciente' => $cita['id_paciente'],
                'id_medico' => $cita['id_medico'],
                'fecha' => $cita['fecha'],
                'hora' => $cita['hora'],
                'hora_fin' => $cita['hora_fin'],
                'motivo' => $cita['motivo'],
                'id_cita' => $idCita,
            ]);

            $this->db->commit();

            return true;

        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $error;
        }
    }

    /**
     * Elimina permanentemente una cita.
     */
    public function eliminar(int $idCita): bool
    {
        $consulta = $this->db->prepare(
            'DELETE FROM citas WHERE id_cita = :id_cita'
        );

        $consulta->execute(['id_cita' => $idCita]);

        if ($consulta->rowCount() === 0) {
            throw new InvalidArgumentException('La cita no existe.');
        }

        return true;
    }

    /**
     * Transiciones permitidas:
     * Pendiente  -> Confirmada o Cancelada
     * Confirmada -> Atendida o Cancelada
     * Atendida   -> Estado final
     * Cancelada  -> Estado final
     */
    public function actualizarEstado(int $idCita, string $nuevoEstado): bool
    {
        $transiciones = [
            'Pendiente' => ['Confirmada', 'Cancelada'],
            'Confirmada' => ['Atendida', 'Cancelada'],
            'Atendida' => [],
            'Cancelada' => [],
        ];

        if (!array_key_exists($nuevoEstado, $transiciones)) {
            throw new InvalidArgumentException(
                'El estado solicitado no es válido.'
            );
        }

        $this->db->beginTransaction();

        try {
            $consulta = $this->db->prepare(
                'SELECT estado
                 FROM citas
                 WHERE id_cita = :id_cita
                 FOR UPDATE'
            );

            $consulta->execute(['id_cita' => $idCita]);

            $estadoActual = $consulta->fetchColumn();

            if ($estadoActual === false) {
                throw new InvalidArgumentException('La cita no existe.');
            }

            if (!in_array(
                $nuevoEstado,
                $transiciones[$estadoActual] ?? [],
                true
            )) {
                throw new InvalidArgumentException(
                    "No se permite cambiar una cita de {$estadoActual} a {$nuevoEstado}."
                );
            }

            $actualizar = $this->db->prepare(
                'UPDATE citas
                 SET estado = :estado
                 WHERE id_cita = :id_cita'
            );

            $actualizar->execute([
                'estado' => $nuevoEstado,
                'id_cita' => $idCita,
            ]);

            $this->db->commit();

            return true;

        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $error;
        }
    }
}