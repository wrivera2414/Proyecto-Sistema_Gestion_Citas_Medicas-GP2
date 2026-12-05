<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class CitaModel
{
    public function __construct(private PDO $db)
    {
    }

/**
 * Misael Escaño - Validación de cruce de horarios.
 *
 * Busca citas del mismo médico en la misma fecha. Las citas
 * canceladas quedan fuera porque ya no ocupan el horario.
 *
 * Hay cruce cuando la cita existente empieza antes de que
 * termine la nueva y termina después de que empieza la nueva.
 * Ejemplo: una cita de 09:00 a 09:30 se cruza con otra de
 * 09:15 a 09:45. Una cita que empieza a las 09:30 puede seguir.
 *
 * Devuelve true si encuentra un cruce. Al guardar, el modelo
 * usa ese resultado para detener el registro de la nueva cita.
 */
    public function hayCruce(array $cita): bool
    {
        $consulta = $this->db->prepare(
            "SELECT id_cita FROM citas
             WHERE id_medico = :id_medico AND fecha = :fecha
               AND (estado IS NULL OR estado <> 'Cancelada')
               AND hora < :hora_fin AND hora_fin > :hora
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

    public function crear(array $cita): ?int
    {
        $this->db->beginTransaction();
        try {
            // El bloqueo del médico ordena las reservas simultáneas de su agenda.
            $medico = $this->db->prepare('SELECT id_medico FROM medicos WHERE id_medico = ? FOR UPDATE');
            $medico->execute([$cita['id_medico']]);
            if ($medico->fetchColumn() === false) {
                throw new InvalidArgumentException('El médico no existe.');
            }

            $paciente = $this->db->prepare('SELECT id_paciente FROM pacientes WHERE id_paciente = ?');
            $paciente->execute([$cita['id_paciente']]);
            if ($paciente->fetchColumn() === false) {
                throw new InvalidArgumentException('El paciente no existe.');
            }

            if ($this->hayCruce($cita)) {
                $this->db->rollBack();
                return null;
            }

            $insertar = $this->db->prepare(
                'INSERT INTO citas (id_paciente, id_medico, fecha, hora, hora_fin, motivo)
                 VALUES (:id_paciente, :id_medico, :fecha, :hora, :hora_fin, :motivo)'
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
}
