
<?php

class Usuario
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Buscar usuario por correo electrónico
    public function buscarPorCorreo($correo)
    {
        $sql = "SELECT
                    u.id_usuario AS id,
                    u.id_rol AS rol_id,
                    u.nombre,
                    u.correo,
                    u.password AS contrasena,
                    u.estado,
                    u.fecha_creacion,
                    r.nombre AS rol
                FROM usuarios u
                INNER JOIN roles r
                    ON u.id_rol = r.id_rol
                WHERE u.correo = :correo
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':correo', trim($correo), PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obtener todos los usuarios
    public function obtenerUsuarios()
    {
        $sql = "SELECT
                    u.id_usuario,
                    u.id_rol,
                    u.nombre,
                    u.correo,
                    u.estado,
                    u.fecha_creacion,
                    r.nombre AS rol
                FROM usuarios u
                INNER JOIN roles r
                    ON u.id_rol = r.id_rol
                ORDER BY u.id_usuario ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
