
<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/../controllers/authcontroller.php';

$auth = new AuthController();

$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo !== 'POST') {
    http_response_code(405);
    echo json_encode([
        "error" => true,
        "mensaje" => "Método no permitido. Utilice POST"
    ]);
    exit;
}

$datos = json_decode(file_get_contents("php://input"), true);

if (!is_array($datos)) {
    http_response_code(400);
    echo json_encode([
        "error" => true,
        "mensaje" => "JSON inválido"
    ]);
    exit;
}

$resultado = $auth->login($datos);

echo json_encode($resultado, JSON_UNESCAPED_UNICODE);