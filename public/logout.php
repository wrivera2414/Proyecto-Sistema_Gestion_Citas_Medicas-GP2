
<?php

header("Content-Type: application/json; charset=UTF-8");
header('Cache-Control: no-store');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    echo json_encode([
        'error' => true,
        'mensaje' => 'Método no permitido. Utilice POST',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once dirname(__DIR__) . '/config/api_security.php';

$errorAcceso = apiAccessError([], true);
if ($errorAcceso !== null) {
    http_response_code($errorAcceso['status']);
    echo json_encode([
        'error' => true,
        'mensaje' => $errorAcceso['message'],
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . '/../controllers/authcontroller.php';

$auth = new AuthController();
$resultado = $auth->logout();

echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
