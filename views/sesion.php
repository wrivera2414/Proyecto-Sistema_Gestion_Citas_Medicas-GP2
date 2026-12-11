<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/api_security.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!headers_sent()) {
    header('Cache-Control: no-store, private');
}

// Si no hay sesión activa, redirige al login (cambia 'login.php' si tu archivo se llama distinto, ej. 'index.php')
if (!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
$csrfToken = $_SESSION['csrf_token'];

$paginaActual  = basename($_SERVER['PHP_SELF']);
$usuario       = $_SESSION['usuario'];
$usuarioId     = $usuario['id'] ?? null;
$rolCodigo     = rolCanonico($usuario);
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
    return isset($_SESSION['usuario']) && is_array($_SESSION['usuario'])
        && rolCanonico($_SESSION['usuario']) === 'Administrador';
}

/**
 * Restringe el acceso a los administradores.
 */
function exigirAdministrador(): void
{
    exigirRoles(['Administrador']);
}

/**
 * Restricts access to a list of authenticated roles.
 *
 * @param list<string> $roles
 */
function exigirRoles(array $roles): void
{
    $usuario = $_SESSION['usuario'] ?? [];
    $rolesCanonicos = array_map('normalizarNombreRol', $roles);
    if (!is_array($usuario) || !in_array(rolCanonico($usuario), $rolesCanonicos, true)) {
        header('Location: menu.php');
        exit;
    }
}