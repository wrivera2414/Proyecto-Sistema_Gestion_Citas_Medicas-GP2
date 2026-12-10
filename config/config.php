
<?php

/**
 * Configuración global del proyecto MediCitas.
 */

// -----------------------------------------------------------------------------
// Cargar configuración local (no versionada en Git)
// -----------------------------------------------------------------------------

$localConfigFile = __DIR__ . '/config.local.php';

if (is_file($localConfigFile)) {
    require_once $localConfigFile;
}

// -----------------------------------------------------------------------------
// Constantes generales y URLs del proyecto
// -----------------------------------------------------------------------------

defined('APP_NAME') || define(
    'APP_NAME',
    'Sistema de Gestión de Citas Médicas'
);

defined('BASE_PATH') || define('BASE_PATH', dirname(__DIR__));

defined('BASE_URL') || define(
    'BASE_URL',
    'http://localhost/Proyecto-Sistema_Gestion_Citas_Medicas-GP2'
);

defined('PUBLIC_URL') || define('PUBLIC_URL', BASE_URL . '/public');

// -----------------------------------------------------------------------------
// Zona horaria
// -----------------------------------------------------------------------------

defined('APP_TIMEZONE') || define('APP_TIMEZONE', 'America/Tegucigalpa');

date_default_timezone_set(APP_TIMEZONE);

// -----------------------------------------------------------------------------
// Conexión a base de datos
// -----------------------------------------------------------------------------

function getDbConnection(): PDO
{
    require_once __DIR__ . '/database.php';

    return Database::getConnection();
}

// -----------------------------------------------------------------------------
// Configuración de respuestas JSON
// -----------------------------------------------------------------------------

defined('JSON_CONTENT_TYPE') || define(
    'JSON_CONTENT_TYPE',
    'application/json; charset=utf-8'
);

defined('JSON_ENCODE_FLAGS') || define(
    'JSON_ENCODE_FLAGS',
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);

/**
 * Configura las cabeceras HTTP para respuestas JSON.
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
 * Envía una respuesta JSON y finaliza la ejecución.
 */
function jsonResponse(array $data, int $statusCode = 200): never
{
    setJsonHeaders($statusCode);

    echo json_encode(
        $data,
        JSON_ENCODE_FLAGS | JSON_THROW_ON_ERROR
    );

    exit;
}

// -----------------------------------------------------------------------------
// Funciones auxiliares para API
// -----------------------------------------------------------------------------

/**
 * Valida el método HTTP permitido.
 */
function resolveApiMethod(array $allowedMethods): string
{
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

    if ($method === 'OPTIONS') {
        setJsonHeaders(204);
        exit;
    }

    if (!in_array($method, $allowedMethods, true)) {
        apiError('Método HTTP no permitido.', 405);
    }

    return $method;
}

/**
 * Obtiene los datos enviados mediante JSON.
 */
function getRequestData(): array
{
    $content = file_get_contents('php://input');

    if ($content === false || trim($content) === '') {
        return [];
    }

    $data = json_decode($content, true);

    if (!is_array($data)) {
        throw new InvalidArgumentException(
            'El cuerpo de la petición JSON no es válido.'
        );
    }

    return $data;
}

/**
 * Respuesta API exitosa.
 */
function apiSuccess(
    array $data,
    string $message = 'Operación exitosa.'
): never {
    jsonResponse([
        'ok' => true,
        'mensaje' => $message,
        'data' => $data
    ]);
}

/**
 * Respuesta API de error.
 */
function apiError(
    string $message,
    int $statusCode = 400
): never {
    jsonResponse([
        'ok' => false,
        'mensaje' => $message
    ], $statusCode);
}

/**
 * Valida fechas con formato YYYY-MM-DD.
 */
function parseOptionalIsoDate(
    mixed $value,
    string $fieldName
): ?string {
    if ($value === null || trim((string) $value) === '') {
        return null;
    }

    $value = (string) $value;

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    $errors = DateTimeImmutable::getLastErrors();

    if (
        $date === false ||
        (
            $errors !== false &&
            (
                $errors['warning_count'] > 0 ||
                $errors['error_count'] > 0
            )
        ) ||
        $date->format('Y-m-d') !== $value
    ) {
        throw new InvalidArgumentException(
            "El campo '{$fieldName}' debe tener formato YYYY-MM-DD."
        );
    }

    return $value;
}
