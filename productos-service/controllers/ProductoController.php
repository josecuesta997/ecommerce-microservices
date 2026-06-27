<?php

require_once __DIR__ . '/../config/ProductosDatabase.php';
require_once __DIR__ . '/../helpers/Metrics.php';

class ProductoController
{
    public function listar()
    {
        $db = new ProductosDatabase();
        $conexion = $db->connect();

        $stmt = $conexion->query("SELECT * FROM productos");

        return $this->json(
            $stmt->fetchAll(PDO::FETCH_ASSOC)
        );
    }

    public function obtener($id)
    {
        $db = new ProductosDatabase();
        $conexion = $db->connect();

        $stmt = $conexion->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->execute([$id]);

        $producto = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$producto)
        {
            Metrics::registrarError('productos-service', 'Producto no encontrado');

            return $this->json([
                "error" => "Producto no encontrado"
            ]);
        }

        return $this->json($producto);
    }

    public function actualizarStock($id, $nuevoStock)
    {
        $db = new ProductosDatabase();
        $conexion = $db->connect();

        $stmt = $conexion->prepare("UPDATE productos SET stock = ? WHERE id = ?");
        $stmt->execute([$nuevoStock, $id]);

        if($stmt->rowCount() === 0)
        {
            Metrics::registrarError('productos-service', 'Producto no encontrado para actualizar stock');

            return $this->json([
                "error" => "Producto no encontrado"
            ]);
        }

        return $this->json([
            "status" => "ok",
            "mensaje" => "Stock actualizado"
        ]);
    }

    public function crear($data)
    {
        $db = new ProductosDatabase();
        $conn = $db->connect();

        $stmt = $conn->prepare(
            "INSERT INTO productos (nombre, descripcion, precio, stock)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([
            $data['nombre'],
            $data['descripcion'],
            $data['precio'],
            $data['stock']
        ]);

        return $this->json([
            "status" => "ok",
            "mensaje" => "Producto creado"
        ]);
    }

    public function actualizar($id, $data)
    {
        $db = new ProductosDatabase();
        $conn = $db->connect();

        $stmt = $conn->prepare(
            "UPDATE productos
             SET nombre = ?, descripcion = ?, precio = ?, stock = ?
             WHERE id = ?"
        );

        $stmt->execute([
            $data['nombre'],
            $data['descripcion'],
            $data['precio'],
            $data['stock'],
            $id
        ]);

        if($stmt->rowCount() === 0)
        {
            Metrics::registrarError('productos-service', 'Producto no encontrado para actualizar');

            return $this->json([
                "error" => "Producto no encontrado"
            ]);
        }

        return $this->json([
            "status" => "ok",
            "mensaje" => "Producto actualizado"
        ]);
    }

    public function eliminar($id)
    {
        $db = new ProductosDatabase();
        $conn = $db->connect();

        $stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->execute([$id]);

        if($stmt->rowCount() === 0)
        {
            Metrics::registrarError('productos-service', 'Producto no encontrado para eliminar');

            return $this->json([
                "error" => "Producto no encontrado"
            ]);
        }

        return $this->json([
            "status" => "ok",
            "mensaje" => "Producto eliminado"
        ]);
    }

    private function json($data)
    {
        if (!headers_sent()) {
            header('Content-Type: application/json');
        }

        echo json_encode($data);
    }
}