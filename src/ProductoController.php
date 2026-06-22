<?php

namespace Samue\ApiRestJwt;

use PDO;
use Exception;

class ProductoController
{
    private PDO $conexion;

    public function __construct()
    {
        $db = new Database();
        $this->conexion = $db->conectar();
    }

    public function obtenerProductos(): void
    {
        $sql = "SELECT * FROM productos ORDER BY id DESC";
        $stmt = $this->conexion->query($sql);
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        http_response_code(200);
        echo json_encode($productos);
    }

    public function crearProducto(array $datos): void
    {
        if (
            empty($datos['codigo']) ||
            empty($datos['producto']) ||
            !isset($datos['precio']) ||
            !isset($datos['cantidad'])
        ) {
            http_response_code(400);
            echo json_encode([
                'error' => 'Faltan datos obligatorios'
            ]);
            return;
        }

        try {
            $sql = "INSERT INTO productos (codigo, producto, precio, cantidad)
                    VALUES (:codigo, :producto, :precio, :cantidad)";

            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':codigo', $datos['codigo']);
            $stmt->bindParam(':producto', $datos['producto']);
            $stmt->bindParam(':precio', $datos['precio']);
            $stmt->bindParam(':cantidad', $datos['cantidad']);
            $stmt->execute();

            http_response_code(201);
            echo json_encode([
                'mensaje' => 'Producto creado correctamente'
            ]);

        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'error' => 'No se pudo crear el producto'
            ]);
        }
    }

    public function actualizarProducto(int $id, array $datos): void
    {
        if (
            empty($datos['codigo']) ||
            empty($datos['producto']) ||
            !isset($datos['precio']) ||
            !isset($datos['cantidad'])
        ) {
            http_response_code(400);
            echo json_encode([
                'error' => 'Faltan datos obligatorios'
            ]);
            return;
        }

        $sqlBuscar = "SELECT id FROM productos WHERE id = :id";
        $stmtBuscar = $this->conexion->prepare($sqlBuscar);
        $stmtBuscar->bindParam(':id', $id);
        $stmtBuscar->execute();

        if (!$stmtBuscar->fetch()) {
            http_response_code(404);
            echo json_encode([
                'error' => 'Producto no encontrado'
            ]);
            return;
        }

        $sql = "UPDATE productos
                SET codigo = :codigo,
                    producto = :producto,
                    precio = :precio,
                    cantidad = :cantidad
                WHERE id = :id";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(':codigo', $datos['codigo']);
        $stmt->bindParam(':producto', $datos['producto']);
        $stmt->bindParam(':precio', $datos['precio']);
        $stmt->bindParam(':cantidad', $datos['cantidad']);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        http_response_code(200);
        echo json_encode([
            'mensaje' => 'Producto actualizado correctamente'
        ]);
    }

    public function eliminarProducto(int $id): void
    {
        $sqlBuscar = "SELECT id FROM productos WHERE id = :id";
        $stmtBuscar = $this->conexion->prepare($sqlBuscar);
        $stmtBuscar->bindParam(':id', $id);
        $stmtBuscar->execute();

        if (!$stmtBuscar->fetch()) {
            http_response_code(404);
            echo json_encode([
                'error' => 'Producto no encontrado'
            ]);
            return;
        }

        $sql = "DELETE FROM productos WHERE id = :id";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        http_response_code(200);
        echo json_encode([
            'mensaje' => 'Producto eliminado correctamente'
        ]);
    }
}