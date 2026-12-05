
<?php

require_once __DIR__ . '/../database/database.php';
require_once __DIR__ . '/../models/usuario.php';

class AuthController {

    private $usuario;

    public function __construct() {

        $database = new Database();
        $conn = $database->conectar();

        $this->usuario = new Usuario($conn);
    }

    // Iniciar sesión
    public function login($datos) {

        $correo = $datos['correo'] ?? '';
        $contrasena = $datos['contrasena'] ?? '';

        if (empty($correo) || empty($contrasena)) {
            return [
                "error" => true,
                "mensaje" => "Correo y contraseña son obligatorios"
            ];
        }

        $usuario = $this->usuario->buscarPorCorreo($correo);

        if (!$usuario || !password_verify($contrasena, $usuario['contrasena'])) {
            return [
                "error" => true,
                "mensaje" => "Credenciales incorrectas"
            ];
        }

        if ($usuario['activo'] != 1) {
            return [
                "error" => true,
                "mensaje" => "Usuario inactivo"
            ];
        }

        session_start();

        session_regenerate_id(true);

        $_SESSION['usuario'] = [
            "id" => $usuario['id'],
            "nombre" => $usuario['nombre'],
            "correo" => $usuario['correo'],
            "rol_id" => $usuario['rol_id'],
            "rol" => $usuario['rol']
        ];

        return [
            "error" => false,
            "mensaje" => "Inicio de sesión exitoso",
            "usuario" => $_SESSION['usuario']
        ];
    }

    // Consultar sesión activa
    public function verificarSesion() {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuario'])) {
            return [
                "error" => true,
                "mensaje" => "No hay una sesión activa"
            ];
        }

        return [
            "error" => false,
            "mensaje" => "Sesión activa",
            "usuario" => $_SESSION['usuario']
        ];
    }

    // Cerrar sesión
    public function logout() {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];
        session_destroy();

        return [
            "error" => false,
            "mensaje" => "Sesión cerrada correctamente"
        ];
    }
    // Consultar roles disponibles
public function obtenerRoles() {

    $database = new Database();
    $conn = $database->conectar();

    $sql = "SELECT id, nombre FROM roles ORDER BY id ASC";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return [
        "error" => false,
        "roles" => $roles
    ];
}
}
