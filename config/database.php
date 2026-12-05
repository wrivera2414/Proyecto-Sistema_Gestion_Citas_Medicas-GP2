<?php

declare(strict_types=1);

/**
 * Configuración y conexión PDO (PHP + MySQL).
 */
class Database
{
  private static ?PDO $connection = null;

  /**
   * Obtiene una instancia única de PDO conectada a MySQL.
   *
   * @throws PDOException Si ocurre un error al conectar con MySQL.
   */
  public static function getConnection(): PDO
  {
    if (self::$connection !== null) {
      return self::$connection;
    }

    $env = self::loadEnv(dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env');

    $host = $env['DB_HOST'] ?? 'localhost';
    $port = $env['DB_PORT'] ?? '3306';
    $dbName = $env['DB_NAME'] ?? 'sistema_citas_medicas';
    $user = $env['DB_USER'] ?? 'root';
    $pass = $env['DB_PASS'] ?? '';
    $charset = 'utf8mb4';

    $dsn = sprintf(
      'mysql:host=%s;port=%s;dbname=%s;charset=%s',
      $host,
      $port,
      $dbName,
      $charset
    );

    $options = [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
      self::$connection = new PDO($dsn, $user, $pass, $options);
    } catch (PDOException $e) {
      throw new PDOException(
        'Error al conectar con MySQL: ' . $e->getMessage(),
        (int) $e->getCode(),
        $e
      );
    }

    return self::$connection;
  }

  /**
   * Lee variables clave=valor desde un archivo .env si existe.
   *
   * @return array<string, string>
   */
  private static function loadEnv(string $envPath): array
  {
    if (!is_file($envPath) || !is_readable($envPath)) {
      return [];
    }

    $vars = [];
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if ($lines === false) {
      return [];
    }

    foreach ($lines as $line) {
      $line = trim($line);
      if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
        continue;
      }

      [$key, $value] = explode('=', $line, 2);
      $key = trim($key);
      $value = trim($value);
      $value = trim($value, "\"'");

      if ($key !== '') {
        $vars[$key] = $value;
      }
    }

    return $vars;
  }
}
