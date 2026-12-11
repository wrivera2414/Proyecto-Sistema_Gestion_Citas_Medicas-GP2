<?php

declare(strict_types=1);

/**
 * Configuración global del proyecto.
 */

// -----------------------------------------------------------------------------
// Cargar configuración local (no versionada en Git) si existe
// -----------------------------------------------------------------------------
$localConfigFile = __DIR__ . '/config.local.php';
if (is_file($localConfigFile)) {
  require_once $localConfigFile;
}

// -----------------------------------------------------------------------------
// Constantes generales y URLs del proyecto
// -----------------------------------------------------------------------------
defined('APP_NAME') || define('APP_NAME', 'Sistema de Gestión de Citas Médicas');
defined('BASE_PATH') || define('BASE_PATH', dirname(__DIR__));
defined('BASE_URL') || define('BASE_URL', 'http://localhost/Proyecto-Sistema_Gestion_Citas_Medicas-GP2');
defined('PUBLIC_URL') || define('PUBLIC_URL', BASE_URL . '/public');

/**
 * Obtiene una instancia compartida de PDO conectada a la base de datos.
 */
function getDbConnection(): PDO
{
  require_once __DIR__ . '/database.php';

  return Database::getConnection();
}

// -----------------------------------------------------------------------------
// Zona horaria
// -----------------------------------------------------------------------------
defined('APP_TIMEZONE') || define('APP_TIMEZONE', 'America/Tegucigalpa');
date_default_timezone_set(APP_TIMEZONE);

// -----------------------------------------------------------------------------
// Configuración y cabeceras estándar para respuestas JSON
// -----------------------------------------------------------------------------
defined('JSON_CONTENT_TYPE') || define('JSON_CONTENT_TYPE', 'application/json; charset=utf-8');
defined('JSON_ENCODE_FLAGS') || define('JSON_ENCODE_FLAGS', JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

/**
 * Envía las cabeceras HTTP estándar para respuestas JSON.
 */
function setJsonHeaders(int $statusCode = 200): void
{
  if (!headers_sent()) {
    http_response_code($statusCode);
    header('Content-Type: ' . JSON_CONTENT_TYPE);
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
  }
}

/**
 * Envía una respuesta JSON estándar y finaliza la ejecución.
 *
 * @param array<mixed> $data
 */
function jsonResponse(array $data, int $statusCode = 200): never
{
  setJsonHeaders($statusCode);
  echo json_encode($data, JSON_ENCODE_FLAGS | JSON_THROW_ON_ERROR);
  exit;
}

/**
 * Valida y normaliza una fecha ISO opcional (YYYY-MM-DD).
 */
function parseOptionalIsoDate(mixed $value, string $field): ?string
{
  if ($value === null || (is_string($value) && trim($value) === '')) {
    return null;
  }

  if (!is_string($value)) {
    throw new InvalidArgumentException("El campo '{$field}' debe ser una fecha válida en formato YYYY-MM-DD.");
  }

  $value = trim($value);
  $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
  $errors = DateTimeImmutable::getLastErrors();

  if (
    $date === false
    || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
    || $date->format('Y-m-d') !== $value
  ) {
    throw new InvalidArgumentException("El campo '{$field}' debe ser una fecha válida en formato YYYY-MM-DD.");
  }

  return $date->format('Y-m-d');
}