<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';

class MedicoModel
{
    public function __construct(private PDO $db)
    {
    }

    public function obtenerTodos(): array
    {
        $sql = 'SELECT m.id_medico, m.id_especialidad,
                       m.numero_colegiado AS colegiado,
                       m.nombres, m.apellidos, m.telefono, m.correo,
                       e.nombre AS especialidad
                FROM medicos m
                INNER JOIN especialidades e
                    ON e.id_especialidad = m.id_especialidad
                ORDER BY m.apellidos, m.nombres';

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function existe(int $idMedico): bool
    {
        $stmt = $this->db->prepare(
            'SELECT 1 FROM medicos WHERE id_medico = :id LIMIT 1'
        );
        $stmt->execute([':id' => $idMedico]);

        return $stmt->fetchColumn() !== false;
    }

    public function existeEspecialidad(int $idEspecialidad): bool
    {
        $stmt = $this->db->prepare(
            'SELECT 1 FROM especialidades WHERE id_especialidad = :id LIMIT 1'
        );
        $stmt->execute([':id' => $idEspecialidad]);

        return $stmt->fetchColumn() !== false;
    }

    public function existeColegiado(string $colegiado, ?int $idExcluir = null): bool
    {
        if ($colegiado === '') {
            return false;
        }

        $sql = 'SELECT 1 FROM medicos WHERE numero_colegiado = :colegiado';
        $params = [':colegiado' => $colegiado];

        if ($idExcluir !== null) {
            $sql .= ' AND id_medico <> :id';
            $params[':id'] = $idExcluir;
        }

        $sql .= ' LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchColumn() !== false;
    }

    public function crear(array $datos): int
    {
        $sql = 'INSERT INTO medicos
                    (id_especialidad, numero_colegiado, nombres, apellidos, telefono, correo)
                VALUES
                    (:id_especialidad, :colegiado, :nombres, :apellidos, :telefono, :correo)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($datos);

        return (int)$this->db->lastInsertId();
    }

    public function actualizar(int $idMedico, array $datos): bool
    {
        $sql = 'UPDATE medicos
                SET id_especialidad = :id_especialidad,
                    numero_colegiado = :colegiado,
                    nombres = :nombres,
                    apellidos = :apellidos,
                    telefono = :telefono,
                    correo = :correo
                WHERE id_medico = :id_medico';

        $datos[':id_medico'] = $idMedico;
        $stmt = $this->db->prepare($sql);

        return $stmt->execute($datos);
    }

    public function eliminar(int $idMedico): bool
    {
        $stmt = $this->db->prepare(
            'DELETE FROM medicos WHERE id_medico = :id'
        );
        $stmt->execute([':id' => $idMedico]);

        return $stmt->rowCount() > 0;
    }
}
