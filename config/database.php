<?php

declare(strict_types=1);

class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $baseDir = dirname(__DIR__);
        $localConfig = $baseDir . '/config/config.local.php';

        if (is_file($localConfig)) {
            require_once $localConfig;
        }

        $env = self::loadEnv($baseDir . '/.env');
        $host = self::setting('DB_HOST', $env) ?? '';
        $portValue = self::setting('DB_PORT', $env) ?? '3306';
        $dbName = self::setting('DB_NAME', $env) ?? '';
        $user = self::setting('DB_USER', $env) ?? '';
        $password = self::setting('DB_PASS', $env);
        $sslCa = self::setting('DB_SSL_CA', $env) ?? '';
        $sslMode = self::setting('DB_SSL_MODE', $env) ?? 'required';

        if ($host === '' || $dbName === '' || $user === '' || $password === null) {
            throw new RuntimeException(
                'Falta configurar DB_HOST, DB_NAME, DB_USER o DB_PASS en .env o config/config.local.php.'
            );
        }

        if (!in_array($sslMode, ['required', 'disabled'], true)) {
            throw new RuntimeException('DB_SSL_MODE debe ser required o disabled.');
        }

        if (!ctype_digit($portValue) || (int)$portValue < 1 || (int)$portValue > 65535) {
            throw new RuntimeException('DB_PORT debe ser un puerto válido entre 1 y 65535.');
        }

        $isLocal = in_array(strtolower($host), ['localhost', '127.0.0.1', '::1'], true);

        if (!$isLocal && $sslMode === 'required' && $sslCa === '') {
            throw new RuntimeException('Configura DB_SSL_CA para conectar de forma segura al servidor MySQL remoto.');
        }
        if ($sslMode === 'disabled' && $sslCa !== '') {
            throw new RuntimeException('Vacía DB_SSL_CA cuando DB_SSL_MODE está desactivado.');
        }

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        if ($sslCa !== '') {
            $resolvedCa = self::resolvePath($baseDir, $sslCa);

            if (!is_file($resolvedCa)) {
                throw new RuntimeException('No se encontró el certificado CA indicado por DB_SSL_CA.');
            }

            $options[PDO::MYSQL_ATTR_SSL_CA] = $resolvedCa;
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $host,
            (int)$portValue,
            $dbName
        );

        try {
            self::$connection = new PDO($dsn, $user, $password, $options);
        } catch (PDOException $e) {
            throw new PDOException(
                'No se pudo conectar a la base de datos. Verifica el host, puerto, base de datos, credenciales y acceso de red. ' . $e->getMessage(),
                (int)$e->getCode(),
                $e
            );
        }

        return self::$connection;
    }

    /**
     * @param array<string, string> $env
     */
    private static function setting(string $name, array $env): ?string
    {
        $value = getenv($name);

        if ($value !== false) {
            return $value;
        }

        if (defined($name)) {
            return (string)constant($name);
        }

        return $env[$name] ?? null;
    }

    /**
     * @return array<string, string>
     */
    private static function loadEnv(string $envPath): array
    {
        if (!is_file($envPath)) {
            return [];
        }

        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if ($lines === false) {
            throw new RuntimeException('No se pudo leer el archivo .env.');
        }

        $vars = [];

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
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

    private static function resolvePath(string $baseDir, string $path): string
    {
        $isAbsolute = str_starts_with($path, '/')
            || preg_match('/^[A-Za-z]:[\\\\\/]/', $path) === 1;

        if ($isAbsolute) {
            return $path;
        }

        return $baseDir . DIRECTORY_SEPARATOR
            . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, ltrim($path, '/\\'));
    }
}
