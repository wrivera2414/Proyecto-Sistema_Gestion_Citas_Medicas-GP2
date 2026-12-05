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
}