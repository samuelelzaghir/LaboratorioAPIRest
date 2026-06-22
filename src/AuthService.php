<?php

namespace Samue\ApiRestJwt;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class AuthService
{
    private string $secretKey;
    private string $algorithm;

    public function __construct()
    {
        $config = require __DIR__ . '/../config.php';
        $this->secretKey = $config['jwt_secret_key'];
        $this->algorithm = $config['jwt_algorithm'];
    }

    public function generarToken(string $usuario): string
    {
        $payload = [
            'iss' => 'api-rest-jwt',
            'iat' => time(),
            'exp' => time() + 3600,
            'usuario' => $usuario
        ];

        return JWT::encode($payload, $this->secretKey, $this->algorithm);
    }

    public function validarToken(): object
    {
        $headers = getallheaders();

        if (!isset($headers['Authorization'])) {
            http_response_code(401);
            echo json_encode([
                'error' => 'Token no proporcionado'
            ]);
            exit;
        }

        $authHeader = $headers['Authorization'];

        if (!preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            http_response_code(401);
            echo json_encode([
                'error' => 'Formato de token invalido'
            ]);
            exit;
        }

        $token = $matches[1];

        try {
            return JWT::decode($token, new Key($this->secretKey, $this->algorithm));
        } catch (Exception $e) {
            http_response_code(401);
            echo json_encode([
                'error' => 'Token invalido o expirado'
            ]);
            exit;
        }
    }
}