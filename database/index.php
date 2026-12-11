
<?php

require_once dirname(__DIR__) . '/config/database.php';

$conn = Database::getConnection();

echo "Conexión exitosa con la base de datos";

?>
