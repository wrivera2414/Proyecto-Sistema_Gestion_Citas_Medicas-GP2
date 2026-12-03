<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/rolescontroller.php';

$controller = new RolesController();

$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo === 'GET') {

    $accion = $_GET['accion'] ?? '';

    switch ($accion) {

        case 'roles':
            echo json_encode($controller->obtenerRoles());
            break;

        case 'permisos':
            echo json_encode($controller->obtenerPermisos());
            break;

        case 'permisos_rol':

            $rol_id = $_GET['rol_id'] ?? null;

            if (!$rol_id || !is_numeric($rol_id)) {
                http_response_code(400);

                echo json_encode([
                    "error" => true,
                    "mensaje" => "Debe proporcionar un rol_id válido"
                ]);

                exit;
            }

            echo json_encode(
                $controller->obtenerPermisosPorRol($rol_id)
            );

            break;

        default:
            http_response_code(404);

            echo json_encode([
                "error" => true,
                "mensaje" => "Acción no encontrada"
            ]);
    }

} else {

    http_response_code(405);

    echo json_encode([
        "error" => true,
        "mensaje" => "Método no permitido"
    ]);
}