
<?php

require_once __DIR__ . '/../database/database.php';

class RolesController {
//prueba

    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->conectar();
    }

    // Obtener todos los roles
    public function obtenerRoles() {

        $sql = "SELECT id, nombre FROM roles";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return [
            "error" => false,
            "roles" => $stmt->fetchAll(PDO::FETCH_ASSOC)
        ];
    }

    // Obtener todos los permisos
    public function obtenerPermisos() {

        $sql = "SELECT id, nombre, descripcion FROM permisos";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return [
            "error" => false,
            "permisos" => $stmt->fetchAll(PDO::FETCH_ASSOC)
        ];
    }

    // Obtener permisos de un rol
    public function obtenerPermisosPorRol($rol_id) {

        $sql = "SELECT p.id, p.nombre, p.descripcion
                FROM permisos p
                INNER JOIN rol_permisos rp
                ON p.id = rp.permiso_id
                WHERE rp.rol_id = :rol_id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(":rol_id", $rol_id);
        $stmt->execute();

        return [
            "error" => false,
            "permisos" => $stmt->fetchAll(PDO::FETCH_ASSOC)
        ];
    }

}
