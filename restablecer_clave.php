
<?php

require_once __DIR__ . '/config/database.php';

try {
    $conn = Database::getConnection();

    $correo = 'JesMontoya@uth.hn';

    // Escribe aquí tu nueva contraseña
    $nuevaClave = 'admin104';

    $hash = password_hash($nuevaClave, PASSWORD_DEFAULT);

    $sql = "UPDATE usuarios
            SET password = :password
            WHERE correo = :correo";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':password' => $hash,
        ':correo' => $correo
    ]);

    echo "Contraseña actualizada correctamente.";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
