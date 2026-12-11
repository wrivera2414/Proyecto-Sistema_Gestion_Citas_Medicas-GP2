<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class ConsultaModel
{
    public function __construct(private PDO $db)
    {
    }

    public function listar(?int $idMedico = null): array
    {
        $sql =
            'SELECT id_consulta, id_cita, fecha_consulta, motivo, diagnostico, tratamiento, observaciones
             FROM consultas';
        if ($idMedico !== null) {
            $sql .= ' WHERE id_cita IN (SELECT id_cita FROM citas WHERE id_medico = ?)';
        }
        $sql .= ' ORDER BY fecha_consulta DESC, id_consulta DESC';

        $consulta = $this->db->prepare($sql);
        $consulta->execute($idMedico === null ? [] : [$idMedico]);
        return $consulta->fetchAll();
    }

    public function guardar(array $datos, ?int $idConsulta = null, ?int $idMedico = null): int
    {
        $cita = $this->db->prepare('SELECT estado, id_medico FROM citas WHERE id_cita = ?');
        $cita->execute([$datos['id_cita']]);
        $citaEncontrada = $cita->fetch(PDO::FETCH_ASSOC);
        if ($citaEncontrada === false
            || ($idMedico !== null && (int) $citaEncontrada['id_medico'] !== $idMedico)) {
            throw new OutOfBoundsException('La cita seleccionada no existe.');
        }
        if ($citaEncontrada['estado'] !== 'Atendida') {
            throw new DomainException('Solo se pueden registrar consultas para citas atendidas.');
        }

        if ($idConsulta !== null) {
            $sqlExistente = 'SELECT id_consulta FROM consultas WHERE id_consulta = ?';
            $parametrosExistente = [$idConsulta];
            if ($idMedico !== null) {
                $sqlExistente = 'SELECT c.id_consulta FROM consultas c
                    INNER JOIN citas a ON a.id_cita = c.id_cita
                    WHERE c.id_consulta = ? AND a.id_medico = ?';
                $parametrosExistente[] = $idMedico;
            }
            $existente = $this->db->prepare($sqlExistente);
            $existente->execute($parametrosExistente);
            if ($existente->fetchColumn() === false) {
                throw new OutOfBoundsException('No se encontró la consulta.');
            }
        }

        $duplicada = $this->db->prepare(
            'SELECT id_consulta FROM consultas WHERE id_cita = ? AND id_consulta <> ? LIMIT 1'
        );
        $duplicada->execute([$datos['id_cita'], $idConsulta ?? 0]);
        if ($duplicada->fetchColumn() !== false) {
            throw new DomainException('Esta cita ya tiene una consulta registrada.');
        }

        if ($idConsulta === null) {
            $guardar = $this->db->prepare(
                'INSERT INTO consultas (id_cita, fecha_consulta, motivo, diagnostico, tratamiento, observaciones)
                 VALUES (:id_cita, :fecha_consulta, :motivo, :diagnostico, :tratamiento, :observaciones)'
            );
            $guardar->execute($datos);
            return (int) $this->db->lastInsertId();
        }

        $guardar = $this->db->prepare(
            'UPDATE consultas
             SET id_cita = :id_cita, fecha_consulta = :fecha_consulta, motivo = :motivo,
                 diagnostico = :diagnostico, tratamiento = :tratamiento, observaciones = :observaciones
             WHERE id_consulta = :id_consulta'
        );
        $guardar->execute($datos + ['id_consulta' => $idConsulta]);

        return $idConsulta;
    }

    public function eliminar(int $idConsulta, ?int $idMedico = null): void
    {
        $sql = 'DELETE FROM consultas WHERE id_consulta = ?';
        $parametros = [$idConsulta];
        if ($idMedico !== null) {
            $sql .= ' AND id_cita IN (SELECT id_cita FROM citas WHERE id_medico = ?)';
            $parametros[] = $idMedico;
        }
        $eliminar = $this->db->prepare($sql);
        $eliminar->execute($parametros);
        if ($eliminar->rowCount() === 0) {
            throw new OutOfBoundsException('No se encontró la consulta.');
        }
    }
}
