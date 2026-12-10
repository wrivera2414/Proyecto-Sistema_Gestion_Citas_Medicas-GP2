
<?php

declare(strict_types=1);

/**
 * Conexión PDO segura con TiDB Cloud.
 */
class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $env = self::loadEnv(dirname(__DIR__) . '/.env');

        $host = $env['DB_HOST'] ?? '';
        $port = $env['DB_PORT'] ?? '4000';
        $dbName = $env['DB_NAME'] ?? '';
        $user = $env['DB_USER'] ?? '';
        $pass = $env['DB_PASS'] ?? '';

        // Ruta del certificado SSL
        $caPath = $env['DB_SSL_CA'] ?? '';

        if ($host === '' || $dbName === '' || $user === '' || $pass === '') {
            throw new RuntimeException(
                'Faltan datos de conexión en el archivo .env'
            );
        }

        // Resolver la ruta del certificado desde la raíz del proyecto
        if ($caPath !== '' && !str_starts_with($caPath, '/') && !preg_match('/^[A-Za-z]:[\/\\\\]/', $caPath)) {
            $caPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . $caPath;
        }

        if ($caPath === '' || !is_file($caPath) || !is_readable($caPath)) {
            throw new RuntimeException(
                'No se encontró el certificado SSL de TiDB Cloud.'
            );
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $host,
            $port,
            $dbName
        );

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,

            // Configuración TLS para TiDB Cloud
            PDO::MYSQL_ATTR_SSL_CA => $caPath,
            PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => true,
        ];

        try {
            self::$connection = new PDO(
                $dsn,
                $user,
                $pass,
                $options
            );
        } catch (PDOException $e) {
            error_log('Error de conexión TiDB: ' . $e->getMessage());

            throw new PDOException(
                'Error al conectar con la base de datos.',
                (int) $e->getCode(),
                $e
            );
        }

        return self::$connection;
    }

    private static function loadEnv(string $envPath): array
    {
        if (!is_file($envPath) || !is_readable($envPath)) {
            return [];
        }

        $lines = file(
            $envPath,
            FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES
        );

        if ($lines === false) {
            return [];
        }

        $vars = [];

        foreach ($lines as $line) {
            $line = trim($line);

            if (
                $line === '' ||
                str_starts_with($line, '#') ||
                !str_contains($line, '=')
            ) {
                continue;
            }

            [$key, $value] = explode('=', $line, 2);

            $key = trim($key);
            $value = trim(trim($value), "\"'");

            if ($key !== '') {
                $vars[$key] = $value;
            }
        }

        return $vars;
    }
}
