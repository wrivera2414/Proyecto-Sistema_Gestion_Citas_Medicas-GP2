<?php

declare(strict_types=1);

/**
 * Returns an access error for API requests, or null when the request is allowed.
 *
 * @param list<string> $roles
 * @return array{status: int, message: string}|null
 */
function normalizarNombreRol(string $rol): string
{
    $rol = function_exists('mb_strtolower')
        ? mb_strtolower(trim($rol), 'UTF-8')
        : strtolower(trim($rol));
    $rol = strtr($rol, [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u',
        'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'Ü' => 'u',
    ]);

    return match ($rol) {
        'administrador' => 'Administrador',
        'medico' => 'Medico',
        'recepcionista' => 'Recepcionista',
        default => trim($rol),
    };
}

/**
 * Resolves the canonical role from the stored role ID, with a name fallback.
 *
 * @param array<string, mixed> $usuario
 */
function rolCanonico(array $usuario): string
{
    $rolesPorId = [
        1 => 'Administrador',
        2 => 'Medico',
        3 => 'Recepcionista',
    ];
    $idRol = filter_var($usuario['rol_id'] ?? null, FILTER_VALIDATE_INT);

    if ($idRol !== false && $idRol !== null && isset($rolesPorId[$idRol])) {
        return $rolesPorId[$idRol];
    }

    $rol = $usuario['rol'] ?? '';

    return is_string($rol) ? normalizarNombreRol($rol) : '';
}

function apiAccessError(array $roles = [], bool $requireCsrf = false): ?array
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $usuario = $_SESSION['usuario'] ?? null;
    $idUsuario = is_array($usuario)
        ? filter_var($usuario['id'] ?? null, FILTER_VALIDATE_INT)
        : false;
    $rol = is_array($usuario) ? rolCanonico($usuario) : '';
    $error = null;

    if ($idUsuario === false || $idUsuario === null || $idUsuario < 1 || $rol === '') {
        $error = ['status' => 401, 'message' => 'La sesión ha expirado. Inicia sesión nuevamente.'];
    } elseif ($roles !== [] && !in_array($rol, $roles, true)) {
        $error = ['status' => 403, 'message' => 'No tienes permisos para realizar esta acción.'];
    } elseif ($requireCsrf) {
        $token = $_SESSION['csrf_token'] ?? null;
        $tokenEnviado = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

        if (!is_string($token) || $token === '' || !is_string($tokenEnviado)
            || !hash_equals($token, $tokenEnviado)) {
            $error = ['status' => 403, 'message' => 'La sesión de seguridad venció. Recarga la página e inténtalo nuevamente.'];
        }
    }

    session_write_close();

    return $error;
}
