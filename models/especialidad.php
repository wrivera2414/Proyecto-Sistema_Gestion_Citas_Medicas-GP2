<?php

class Especialidad
{
    private PDO $conn;

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function listar(string $buscar = '', string $estado = ''): array
    {
        $sql = "SELECT id_especialidad, nombre, descripcion, duracion, estado
                FROM especialidades
                WHERE 1 = 1";

        $params = [];

        if ($buscar !== '') {
            $sql .= " AND (nombre LIKE :buscarNombre OR descripcion LIKE :buscarDescripcion)";
            $params[':buscarNombre'] = "%{$buscar}%";
            $params[':buscarDescripcion'] = "%{$buscar}%";
        }

        if (in_array($estado, ['Activa', 'Inactiva'], true)) {
            $sql .= " AND estado = :estado";
            $params[':estado'] = $estado;
        }

        $sql .= " ORDER BY nombre ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $id): array|false
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM especialidades
             WHERE id_especialidad = :id
             LIMIT 1"
        );

        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function existeNombre(string $nombre, ?int $idExcluir = null): bool
    {
        $sql = "SELECT COUNT(*)
                FROM especialidades
                WHERE LOWER(TRIM(nombre)) = LOWER(TRIM(:nombre))";

        $params = [':nombre' => $nombre];

        if ($idExcluir !== null) {
            $sql .= " AND id_especialidad <> :id";
            $params[':id'] = $idExcluir;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn() > 0;
    }

    public function crear(
        string $nombre,
        string $descripcion,
        int $duracion
    ): bool {
        $sql = "INSERT INTO especialidades
                (nombre, descripcion, duracion, estado)
                VALUES (:nombre, :descripcion, :duracion, 'Activa')";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nombre' => trim($nombre),
            ':descripcion' => trim($descripcion),
            ':duracion' => $duracion
        ]);
    }

    public function editar(
        int $id,
        string $nombre,
        string $descripcion,
        int $duracion
    ): bool {
        $sql = "UPDATE especialidades
                SET nombre = :nombre,
                    descripcion = :descripcion,
                    duracion = :duracion
                WHERE id_especialidad = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nombre' => trim($nombre),
            ':descripcion' => trim($descripcion),
            ':duracion' => $duracion,
            ':id' => $id
        ]);
    }

    public function cambiarEstado(int $id, string $estado): bool
    {
        if (!in_array($estado, ['Activa', 'Inactiva'], true)) {
            return false;
        }

        $stmt = $this->conn->prepare(
            "UPDATE especialidades
             SET estado = :estado
             WHERE id_especialidad = :id"
        );

        return $stmt->execute([
            ':estado' => $estado,
            ':id' => $id
        ]);
    }
}