<?php

require_once __DIR__ . '/vendor/autoload.php';

use Samue\ApiRestJwt\AuthService;
use Samue\ApiRestJwt\ProductoController;

header('Content-Type: application/json');

$authService = new AuthService();
$authService->validarToken();

$productoController = new ProductoController();

$metodo = $_SERVER['REQUEST_METHOD'];
$datos = json_decode(file_get_contents('php://input'), true) ?? [];

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

switch ($metodo) {
    case 'GET':
        $productoController->obtenerProductos();
        break;

    case 'POST':
        $productoController->crearProducto($datos);
        break;

    case 'PUT':
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode([
                'error' => 'Debe proporcionar un id valido'
            ]);
            exit;
        }

        $productoController->actualizarProducto($id, $datos);
        break;

    case 'DELETE':
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode([
                'error' => 'Debe proporcionar un id valido'
            ]);
            exit;
        }

        $productoController->eliminarProducto($id);
        break;

    default:
        http_response_code(405);
        echo json_encode([
            'error' => 'Metodo no permitido'
        ]);
        break;
}