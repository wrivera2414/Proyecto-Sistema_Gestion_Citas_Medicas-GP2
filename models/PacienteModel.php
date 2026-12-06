<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';

class PacienteModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Obtiene todos los pacientes registrados.
     *
     * @return array<int, array<string, mixed>>
     */
    public function obtenerTodos(): array
    {
        $sql = 'SELECT id_paciente, id_usuario, identidad, nombres, apellidos,
                       telefono, fecha_nacimiento, sexo, direccion
                FROM pacientes
                ORDER BY id_paciente DESC';

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $idPaciente): ?array
{
    $sql = 'SELECT id_paciente, id_usuario, identidad, nombres, apellidos,
                   telefono, fecha_nacimiento, sexo, direccion
            FROM pacientes
            WHERE id_paciente = :id_paciente
            LIMIT 1';

    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id_paciente' => $idPaciente]);
    $paciente = $stmt->fetch();

    return $paciente ?: null;
}

public function crear(array $datos): int
{
    $sql = 'INSERT INTO pacientes
                (identidad, nombres, apellidos, telefono, fecha_nacimiento, sexo, direccion)
            VALUES
                (:identidad, :nombres, :apellidos, :telefono, :fecha_nacimiento, :sexo, :direccion)';

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':identidad'        => $datos['identidad'],
        ':nombres'          => $datos['nombres'],
        ':apellidos'        => $datos['apellidos'],
        ':telefono'         => $datos['telefono'],
        ':fecha_nacimiento' => $datos['fecha_nacimiento'],
        ':sexo'             => $datos['sexo'],
        ':direccion'        => $datos['direccion'],
    ]);

    return (int) $this->db->lastInsertId();
}

public function actualizar(int $idPaciente, array $datos): bool
{
    $sql = 'UPDATE pacientes
            SET identidad = :identidad,
                nombres = :nombres,
                apellidos = :apellidos,
                telefono = :telefono,
                fecha_nacimiento = :fecha_nacimiento,
                sexo = :sexo,
                direccion = :direccion
            WHERE id_paciente = :id_paciente';

    $stmt = $this->db->prepare($sql);
    return $stmt->execute([
        ':id_paciente'      => $idPaciente,
        ':identidad'        => $datos['identidad'],
        ':nombres'          => $datos['nombres'],
        ':apellidos'        => $datos['apellidos'],
        ':telefono'         => $datos['telefono'],
        ':fecha_nacimiento' => $datos['fecha_nacimiento'],
        ':sexo'             => $datos['sexo'],
        ':direccion'        => $datos['direccion'],
    ]);
}

public function eliminar(int $idPaciente): bool
{
    $sql = 'DELETE FROM pacientes WHERE id_paciente = :id_paciente';
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id_paciente' => $idPaciente]);

    return $stmt->rowCount() > 0;
}

}

