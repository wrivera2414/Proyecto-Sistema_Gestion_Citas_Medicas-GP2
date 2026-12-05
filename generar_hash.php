<?php
fwrite(STDOUT, "Escribe la nueva contraseña: ");
$clave = fgets(STDIN);

if ($clave === false || rtrim($clave, "\r\n") === '') {
    exit("No se ingresó una contraseña.\n");
}

$clave = rtrim($clave, "\r\n");
echo password_hash($clave, PASSWORD_DEFAULT), PHP_EOL;