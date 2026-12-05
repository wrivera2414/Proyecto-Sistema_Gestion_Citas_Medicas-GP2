
<?php

class Usuario {

    private $conn;
    private $tabla = "usuarios";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Buscar usuario por correo
    public function buscarPorCorreo($correo) {

        $sql = "SELECT 
                    u.id,
                    u.nombre,
                    u.correo,
                    u.contrasena,
                    u.rol_id,
                    u.activo,
                    r.nombre AS rol
                FROM usuarios u
                INNER JOIN roles r ON u.rol_id = r.id
                WHERE u.correo = :correo
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":correo", $correo);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
