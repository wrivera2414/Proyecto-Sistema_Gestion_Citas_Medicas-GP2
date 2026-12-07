
<?php

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/models/usuario.php';
require_once dirname(__DIR__) . '/views/sesion.php';

exigirAdministrador();

class UsuariosController
{
    private Usuario $usuario;

    public function __construct()
    {
        $this->usuario = new Usuario(Database::getConnection());
    }

    // Listar usuarios
    public function listar(): array
    {
        return $this->usuario->obtenerUsuarios();
    }

    // Registrar usuario
    public function crear(array $datos): array
    {
        $nombre = trim($datos['nombre'] ?? '');
        $correo = trim($datos['correo'] ?? '');
        $password = $datos['password'] ?? '';
        $rolId = filter_var($datos['id_rol'] ?? null, FILTER_VALIDATE_INT);

        if ($nombre === '' || $correo === '' || $password === '' || $rolId === false || $rolId === null) {
            return ['error' => true, 'mensaje' => 'Completa todos los campos.'];
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            return ['error' => true, 'mensaje' => 'El correo electrónico no es válido.'];
        }

        if (strlen($password) < 8) {
            return ['error' => true, 'mensaje' => 'La contraseña debe tener al menos 8 caracteres.'];
        }

        if (!in_array($rolId, [1, 2, 3], true)) {
            return ['error' => true, 'mensaje' => 'El rol seleccionado no es válido.'];
        }

        try {
            $conn = Database::getConnection();

            $sql = "INSERT INTO usuarios
                    (id_rol, nombre, correo, password, estado)
                    VALUES (:rol, :nombre, :correo, :password, 'activo')";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':rol' => $rolId,
                ':nombre' => $nombre,
                ':correo' => $correo,
                ':password' => password_hash($password, PASSWORD_DEFAULT)
            ]);

            return ['error' => false, 'mensaje' => 'Usuario registrado correctamente.'];

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return ['error' => true, 'mensaje' => 'Ese correo ya está registrado.'];
            }

            return ['error' => true, 'mensaje' => 'No se pudo registrar el usuario.'];
        }
    }

    // Editar datos y rol
    public function editar(array $datos): array
    {
        $id = filter_var($datos['id_usuario'] ?? null, FILTER_VALIDATE_INT);
        $nombre = trim($datos['nombre'] ?? '');
        $correo = trim($datos['correo'] ?? '');
        $rolId = filter_var($datos['id_rol'] ?? null, FILTER_VALIDATE_INT);

        if (!$id || $nombre === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            return ['error' => true, 'mensaje' => 'Verifica los datos ingresados.'];
        }

        if ($rolId === false || $rolId === null || !in_array($rolId, [1, 2, 3], true)) {
            return ['error' => true, 'mensaje' => 'El rol seleccionado no es válido.'];
        }

        try {
            $conn = Database::getConnection();

            $sql = "UPDATE usuarios
                    SET nombre = :nombre,
                        correo = :correo,
                        id_rol = :rol
                    WHERE id_usuario = :id";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':nombre' => $nombre,
                ':correo' => $correo,
                ':rol' => $rolId,
                ':id' => $id
            ]);

            return ['error' => false, 'mensaje' => 'Usuario actualizado correctamente.'];

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return ['error' => true, 'mensaje' => 'Ese correo ya pertenece a otro usuario.'];
            }

            return ['error' => true, 'mensaje' => 'No se pudo actualizar el usuario.'];
        }
    }

    // Activar o desactivar usuario
    public function cambiarEstado(array $datos): array
    {
        $id = filter_var($datos['id_usuario'] ?? null, FILTER_VALIDATE_INT);
        $estado = $datos['estado'] ?? '';

        if (!$id || !in_array($estado, ['activo', 'inactivo'], true)) {
            return ['error' => true, 'mensaje' => 'Datos no válidos.'];
        }

        if ($id === (int)($_SESSION['usuario']['id'] ?? 0)) {
            return ['error' => true, 'mensaje' => 'No puedes desactivar tu propia cuenta.'];
        }

        try {
            $conn = Database::getConnection();

            $sql = "UPDATE usuarios
                    SET estado = :estado
                    WHERE id_usuario = :id";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':estado' => $estado,
                ':id' => $id
            ]);

            return ['error' => false, 'mensaje' => 'Estado actualizado correctamente.'];

        } catch (PDOException $e) {
            return ['error' => true, 'mensaje' => 'No se pudo actualizar el estado.'];
        }
    }
}
