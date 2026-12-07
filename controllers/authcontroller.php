
<?php

declare(strict_types=1);

require_once __DIR__ . '/../database/database.php';
require_once __DIR__ . '/../models/usuario.php';

class AuthController
{
    private Usuario $usuario;

    public function __construct()
    {
        $conn = Database::getConnection();

        $this->usuario = new Usuario($conn);
    }

    // INICIAR SESION
    public function login($datos)
    {
        $correo = trim($datos['correo'] ?? '');
        $contrasena = $datos['contrasena'] ?? '';

        if ($correo === '' || $contrasena === '') {
            return [
                'error' => true,
                'mensaje' => 'Correo y contraseña son obligatorios'
            ];
        }

        $usuario = $this->usuario->buscarPorCorreo($correo);

        if (!$usuario) {
            return [
                'error' => true,
                'mensaje' => 'Credenciales incorrectas'
            ];
        }

        // VERIFICAR CONTRASEÑA
        if (!password_verify($contrasena, $usuario['contrasena'])) {
            return [
                'error' => true,
                'mensaje' => 'Credenciales incorrectas'
            ];
        }

        // VERIFICAR ESTADO
        if ($usuario['estado'] !== 'activo') {
            return [
                'error' => true,
                'mensaje' => 'Usuario inactivo'
            ];
        }

        // INICIAR SESION
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_regenerate_id(true);

        $_SESSION['usuario'] = [
            'id_usuario' => (int)$usuario['id'],
            'id_rol' => (int)$usuario['rol_id'],
            'nombre' => $usuario['nombre'],
            'correo' => $usuario['correo'],
            'rol' => $usuario['rol']
        ];

        return [
            'error' => false,
            'mensaje' => 'Inicio de sesión exitoso',
            'usuario' => $_SESSION['usuario']
        ];
    }

    // VERIFICAR SESION
    public function verificarSesion()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuario'])) {
            return [
                'error' => true,
                'mensaje' => 'No hay una sesión activa'
            ];
        }

        return [
            'error' => false,
            'mensaje' => 'Sesión activa',
            'usuario' => $_SESSION['usuario']
        ];
    }

    // VERIFICAR ROL Y PERMISOS
    public function verificarRol(array $rolesPermitidos): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuario'])) {
            return false;
        }

        $rolUsuario = (int)$_SESSION['usuario']['id_rol'];

        return in_array($rolUsuario, $rolesPermitidos, true);
    }

    // OBTENER ROLES
    public function obtenerRoles()
    {
        return [
            'error' => false,
            'roles' => $this->usuario->obtenerRoles()
        ];
    }

    // CERRAR SESION
    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        return [
            'error' => false,
            'mensaje' => 'Sesión cerrada correctamente'
        ];
    }
}
