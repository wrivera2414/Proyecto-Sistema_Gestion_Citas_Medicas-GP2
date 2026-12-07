
<?php

declare(strict_types=1);

class Usuario
{
    private PDO $conn;

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    // BUSCAR USUARIO POR CORREO
    public function buscarPorCorreo(string $correo): array|false
    {
        $sql = "SELECT
                    u.id_usuario AS id,
                    u.id_rol AS rol_id,
                    u.nombre,
                    u.correo,
                    u.password AS contrasena,
                    u.estado,
                    r.nombre AS rol
                FROM usuarios u
                INNER JOIN roles r
                    ON u.id_rol = r.id_rol
                WHERE u.correo = :correo
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':correo', $correo);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // OBTENER TODOS LOS ROLES
    public function obtenerRoles(): array
    {
        $sql = "SELECT
                    id_rol,
                    nombre,
                    descripcion
                FROM roles
                ORDER BY id_rol ASC";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
