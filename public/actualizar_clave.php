<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$correo = filter_var($argv[1] ?? '', FILTER_VALIDATE_EMAIL);
$nombre = trim((string) ($argv[2] ?? ''));
$clave = getenv('SICA_ADMIN_PASSWORD');
if ($correo === false || $nombre === '' || !is_string($clave) || strlen($clave) < 12) {
    fwrite(STDERR, "Uso: php actualizar_clave.php <correo> <nombre> (define SICA_ADMIN_PASSWORD con una clave de al menos 12 caracteres)\n");
    exit(1);
}

try {
    $conn = Database::getConnection();
    $conn->beginTransaction();
    $conn->exec(
        "INSERT IGNORE INTO roles (id_rol, nombre, descripcion)
         VALUES (1, 'Administrador', 'Control total del sistema')"
    );

    $existente = $conn->prepare('SELECT id_usuario FROM usuarios WHERE correo = ?');
    $existente->execute([$correo]);
    if ($existente->fetchColumn() !== false) {
        throw new RuntimeException('Ya existe una cuenta con ese correo.');
    }

    $hash   = password_hash($clave, PASSWORD_DEFAULT);
    $sql = "INSERT INTO usuarios (id_rol, nombre, correo, password, estado)
            VALUES (1, :nombre, :correo, :password, 'activo')";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':nombre' => $nombre,
        ':correo' => $correo,
        ':password' => $hash,
    ]);

    $conn->commit();
    fwrite(STDOUT, "Cuenta de administrador creada.\n");
} catch (Throwable $e) {
    if (isset($conn) && $conn->inTransaction()) {
        $conn->rollBack();
    }
    error_log('No se pudo crear el administrador inicial: ' . $e->getMessage());
    fwrite(STDERR, "No se pudo crear la cuenta de administrador.\n");
    exit(1);
}