<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si no hay sesión activa, redirige al login (cambia 'login.php' si tu archivo se llama distinto, ej. 'index.php')
if (!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$paginaActual  = basename($_SERVER['PHP_SELF']);
$usuario       = $_SESSION['usuario'];
$usuarioId     = $usuario['id'] ?? null;
$nombreUsuario = trim((string) ($usuario['nombre'] ?? 'Usuario'));
$correoUsuario = trim((string) ($usuario['correo'] ?? ''));
$rolIdUsuario  = $usuario['rol_id'] ?? null;
$rolUsuario    = trim((string) ($usuario['rol'] ?? 'Usuario'));

if ($nombreUsuario === '') {
    $nombreUsuario = 'Usuario';
}

if ($rolUsuario === '') {
    $rolUsuario = 'Usuario';
}

// Genera las iniciales automáticamente a partir del nombre
$palabras = preg_split('/\s+/', $nombreUsuario) ?: [];
if (count($palabras) >= 2) {
    $iniciales = function_exists('mb_substr')
        ? mb_strtoupper(mb_substr($palabras[0], 0, 1, 'UTF-8') . mb_substr($palabras[1], 0, 1, 'UTF-8'), 'UTF-8')
        : strtoupper(substr($palabras[0], 0, 1) . substr($palabras[1], 0, 1));
} else {
    $iniciales = function_exists('mb_substr')
        ? mb_strtoupper(mb_substr($nombreUsuario, 0, 2, 'UTF-8'), 'UTF-8')
        : strtoupper(substr($nombreUsuario, 0, 2));
}

$rolMayuscula = function_exists('mb_strtoupper')
    ? mb_strtoupper($rolUsuario, 'UTF-8')
    : strtoupper($rolUsuario);

/**
 * Comprueba si el usuario actual es administrador.
 */
function esAdministrador(): bool
{
    return isset($_SESSION['usuario']['rol'])
        && $_SESSION['usuario']['rol'] === 'Administrador';
}

/**
 * Restringe el acceso a los administradores.
 */
function exigirAdministrador(): void
{
    if (!esAdministrador()) {
        http_response_code(403);
        exit('Acceso denegado. No tienes permisos para realizar esta acción.');
    }
}    