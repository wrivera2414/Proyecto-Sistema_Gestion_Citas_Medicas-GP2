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
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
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