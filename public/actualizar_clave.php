
<?php

require_once __DIR__ . '/../database/database.php';

$database = new Database();
$conn = $database->conectar();

$correo = "admin@clinica.com";
$clave = "Admin123";

$hash = password_hash($clave, PASSWORD_DEFAULT);

$sql = "UPDATE usuarios
        SET contrasena = :contrasena
        WHERE correo = :correo";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ':contrasena' => $hash,
    ':correo' => $correo
]);

echo "Contraseña actualizada correctamente";
