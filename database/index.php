
<?php

require_once "database.php";

$database = new Database();
$conn = $database->conectar();

echo "Conexión exitosa con la base de datos";

?>
