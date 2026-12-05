<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

try {
    $conn = Database::getConnection();

    // Asegura que exista el rol Administrador (id_rol = 1)
    $conn->exec(
        "INSERT IGNORE INTO roles (id_rol, nombre, descripcion)
         VALUES (1, 'Administrador', 'Control total del sistema')"
    );

    $nombre = 'Administrador';
    $correo = 'wrrivera@uth.hn';
    $clave  = 'Admin123';
    $hash   = password_hash($clave, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (id_rol, nombre, correo, password, estado)
            VALUES (1, :nombre, :correo, :password, 'activo')
            ON DUPLICATE KEY UPDATE
                password = :password_update,
                estado = 'activo'";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':nombre'          => $nombre,
        ':correo'          => $correo,
        ':password'        => $hash,
        ':password_update' => $hash,
    ]);

    echo "Usuario listo para iniciar sesión.<br>";
    echo "Correo: <strong>{$correo}</strong><br>";
    echo "Contraseña: <strong>{$clave}</strong>";
} catch (PDOException $e) {
    http_response_code(500);
    echo "Error al crear/actualizar el usuario: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}