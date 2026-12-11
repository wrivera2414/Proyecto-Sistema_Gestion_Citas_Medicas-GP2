
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/usuario.php';

class AuthController {

    private $usuario;

    public function __construct() {
        $this->usuario = new Usuario(Database::getConnection());
    }

    // Iniciar sesión
    public function login($datos) {

        $correo = trim($datos['correo'] ?? '');
        $contrasena = $datos['contrasena'] ?? '';

        if ($correo === '' || $contrasena === '') {
            return [
                "error" => true,
                "mensaje" => "Correo y contraseña son obligatorios"
            ];
        }

        $usuario = $this->usuario->buscarPorCorreo($correo);

        if (!$usuario) {
            return [
                "error" => true,
                "mensaje" => "Credenciales incorrectas"
            ];
        }

        $hashGuardado = $usuario['contrasena'] ?? '';

        if (!password_verify($contrasena, $hashGuardado)) {
            return [
                "error" => true,
                "mensaje" => "Credenciales incorrectas"
            ];
        }

        if (($usuario['estado'] ?? '') !== 'activo') {
             return [
                "error" => true,
                "mensaje" => "Tu cuenta está inactiva. Contacta al administrador."
            ];
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_regenerate_id(true);
        unset($_SESSION['csrf_login']);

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

    // Verificar sesión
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

    // Obtener roles disponibles
    public function obtenerRoles() {

        $conn = Database::getConnection();

        $sql = "SELECT id_rol, nombre
                FROM roles
                ORDER BY id_rol ASC";

        $stmt = $conn->prepare($sql);
        $stmt->execute();

        return [
            "error" => false,
            "roles" => $stmt->fetchAll(PDO::FETCH_ASSOC)
        ];
    }
}
