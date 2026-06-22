<?php

namespace Samue\ApiRestJwt;

use PDO;
use PDOException;

class Database
{
    private string $host = 'localhost';
    private string $dbname = 'api_rest_jwt';
    private string $user = 'root';
    private string $password = '';

    public function conectar(): PDO
    {
        try {
            $conexion = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",
                $this->user,
                $this->password
            );

            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conexion;

        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode([
                'error' => 'Error de conexión a la base de datos'
            ]);
            exit;
        }
    }
}