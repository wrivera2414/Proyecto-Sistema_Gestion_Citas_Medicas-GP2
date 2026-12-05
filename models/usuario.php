
<?php

class Usuario {

    private $conn;
    private $tabla = "usuarios";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function buscarPorCorreo($correo) {
        $sql = "SELECT
                    u.id_usuario AS id,
                    u.nombre,
                    u.correo,
                    u.password AS contrasena,
                    u.id_rol AS rol_id,
                    u.estado,
                    r.nombre AS rol
                FROM usuarios u
                INNER JOIN roles r ON u.id_rol = r.id_rol
                WHERE u.correo = :correo
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':correo' => $correo]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
