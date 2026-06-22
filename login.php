<?php

require_once __DIR__ . '/vendor/autoload.php';

use Samue\ApiRestJwt\Database;
use Samue\ApiRestJwt\AuthService;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'error' => 'Metodo no permitido'
    ]);
    exit;
}

$datos = json_decode(file_get_contents('php://input'), true);

$usuario = trim($datos['usuario'] ?? '');
$password = trim($datos['password'] ?? '');

if ($usuario === '' || $password === '') {
    http_response_code(400);
    echo json_encode([
        'error' => 'Usuario y password son obligatorios'
    ]);
    exit;
}

$db = new Database();
$conexion = $db->conectar();

$sql = "SELECT * FROM usuarios WHERE usuario = :usuario LIMIT 1";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(':usuario', $usuario);
$stmt->execute();

$usuarioBD = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuarioBD || !password_verify($password, $usuarioBD['password'])) {
    http_response_code(401);
    echo json_encode([
        'error' => 'Credenciales incorrectas'
    ]);
    exit;
}

$authService = new AuthService();
$token = $authService->generarToken($usuarioBD['usuario']);

http_response_code(200);
echo json_encode([
    'mensaje' => 'Login correcto',
    'token' => $token
]);