<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';
require_once __DIR__ . '/MedicoModel.php';

class HorarioModel
{
    public function __construct(private PDO $db)
    {
    }

    public function obtenerTodos(?int $idMedico = null): array
    {
        $sql = 'SELECT h.id_horario, h.id_medico, h.dia_semana,
                       h.fecha_atencion, h.hora_inicio, h.hora_fin,
                       m.nombres, m.apellidos, m.numero_colegiado AS colegiado,
                       e.nombre AS especialidad
                FROM horarios h
                INNER JOIN medicos m ON m.id_medico = h.id_medico
                INNER JOIN especialidades e ON e.id_especialidad = m.id_especialidad';
        if ($idMedico !== null) {
            $sql .= ' WHERE h.id_medico = ?';
        }
        $sql .= ' ORDER BY h.fecha_atencion, h.dia_semana, h.hora_inicio';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($idMedico === null ? [] : [$idMedico]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function idMedicoPorUsuario(int $idUsuario): ?int
    {
        return (new MedicoModel($this->db))->obtenerIdPorUsuario($idUsuario);
    }

    public function existe(int $idHorario): bool
    {
        $stmt = $this->db->prepare(
            'SELECT 1 FROM horarios WHERE id_horario = :id LIMIT 1'
        );
        $stmt->execute([':id' => $idHorario]);

        return $stmt->fetchColumn() !== false;
    }

    public function existeMedico(int $idMedico): bool
    {
        $stmt = $this->db->prepare(
            'SELECT 1 FROM medicos WHERE id_medico = :id LIMIT 1'
        );
        $stmt->execute([':id' => $idMedico]);

        return $stmt->fetchColumn() !== false;
    }

    public function tieneConflicto(array $datos, ?int $idExcluir = null): bool
    {
        $sql = 'SELECT 1
                FROM horarios
                WHERE id_medico = :id_medico
                  AND dia_semana = :dia_semana
                  AND (
                      :fecha_es_nula = 1
                      OR fecha_atencion IS NULL
                      OR fecha_atencion = :fecha_atencion
                  )
                  AND hora_inicio < :hora_fin
                  AND hora_fin > :hora_inicio';
        $params = [
            ':id_medico' => $datos[':id_medico'],
            ':dia_semana' => $datos[':dia_semana'],
            ':fecha_es_nula' => $datos[':fecha_atencion'] === null ? 1 : 0,
            ':fecha_atencion' => $datos[':fecha_atencion'],
            ':hora_fin' => $datos[':hora_fin'],
            ':hora_inicio' => $datos[':hora_inicio'],
        ];

        if ($idExcluir !== null) {
            $sql .= ' AND id_horario <> :id_excluir';
            $params[':id_excluir'] = $idExcluir;
        }

        $sql .= ' LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchColumn() !== false;
    }

    public function crear(array $datos): int
    {
        $sql = 'INSERT INTO horarios
                    (id_medico, dia_semana, fecha_atencion, hora_inicio, hora_fin)
                VALUES
                    (:id_medico, :dia_semana, :fecha_atencion, :hora_inicio, :hora_fin)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($datos);

        return (int)$this->db->lastInsertId();
    }

    public function actualizar(int $idHorario, array $datos): bool
    {
        $sql = 'UPDATE horarios
                SET id_medico = :id_medico,
                    dia_semana = :dia_semana,
                    fecha_atencion = :fecha_atencion,
                    hora_inicio = :hora_inicio,
                    hora_fin = :hora_fin
                WHERE id_horario = :id_horario';
        $datos[':id_horario'] = $idHorario;
        $stmt = $this->db->prepare($sql);

        return $stmt->execute($datos);
    }

    public function eliminar(int $idHorario): bool
    {
        $stmt = $this->db->prepare(
            'DELETE FROM horarios WHERE id_horario = :id'
        );
        $stmt->execute([':id' => $idHorario]);

        return $stmt->rowCount() > 0;
    }
}
