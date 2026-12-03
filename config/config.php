<?php

declare(strict_types=1);

/**
 * Configuración global del proyecto.
 */

// -----------------------------------------------------------------------------
// Constantes generales y URLs del proyecto
// -----------------------------------------------------------------------------
defined('APP_NAME') || define('APP_NAME', 'Sistema de Gestión de Citas Médicas');
defined('BASE_PATH') || define('BASE_PATH', dirname(__DIR__));
defined('BASE_URL') || define('BASE_URL', 'http://localhost/Proyecto-Sistema_Gestion_Citas_Medicas-GP2');
defined('PUBLIC_URL') || define('PUBLIC_URL', BASE_URL . '/public');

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

/**
 * Valida y retorna el método HTTP permitido para el endpoint.
 *
 * @param array<int, string> $allowedMethods
 */
function resolveApiMethod(array $allowedMethods = ['GET', 'POST']): string
{
  $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

  if ($method === 'OPTIONS') {
    http_response_code(204);
    exit;
  }

  if (!in_array($method, $allowedMethods, true)) {
    apiError('Método HTTP no permitido.', 405);
  }

  return $method;
}

/**
 * Obtiene los datos enviados en el cuerpo de la petición (JSON o formulario).
 *
 * @return array<string, mixed>
 */
function getRequestData(): array
{
  $rawBody = file_get_contents('php://input');
  if ($rawBody !== false && trim($rawBody) !== '') {
    $decoded = json_decode($rawBody, true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
      return $decoded;
    }
  }

  return $_POST;
}

/**
 * Emite una respuesta JSON exitosa y detiene la ejecución.
 */
function apiSuccess(mixed $data = null, string $message = 'Operación exitosa.', int $statusCode = 200): never
{
  http_response_code($statusCode);
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode([
    'ok' => true,
    'mensaje' => $message,
    'datos' => $data,
  ], JSON_UNESCAPED_UNICODE);
  exit;
}

/**
 * Emite una respuesta JSON de error y detiene la ejecución.
 */
function apiError(string $message, int $statusCode = 400, mixed $details = null): never
{
  http_response_code($statusCode);
  header('Content-Type: application/json; charset=utf-8');
  $payload = [
    'ok' => false,
    'mensaje' => $message,
  ];
  if ($details !== null) {
    $payload['detalles'] = $details;
  }
  echo json_encode($payload, JSON_UNESCAPED_UNICODE);
  exit;
}

/**
 * Valida una fecha opcional en formato ISO (YYYY-MM-DD).
 */
function parseOptionalIsoDate(mixed $value, string $fieldName): ?string
{
  if ($value === null || trim((string) $value) === '') {
    return null;
  }

  $dateStr = trim((string) $value);
  $dt = DateTimeImmutable::createFromFormat('Y-m-d', $dateStr);

  if ($dt === false || $dt->format('Y-m-d') !== $dateStr) {
    throw new InvalidArgumentException("El campo '{$fieldName}' debe tener formato YYYY-MM-DD.");
  }

  return $dateStr;
}
