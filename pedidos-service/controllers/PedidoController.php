<?php

require_once __DIR__ . '/../helpers/PedidosHttpClient.php';
require_once __DIR__ . '/../config/PedidosDatabase.php';
require_once __DIR__ . '/../helpers/Metrics.php';

class PedidoController
{
    public function crear($data)
    {
        $productoId = $data['producto_id'];
        $cantidad   = $data['cantidad'];

        $producto = PedidosHttpClient::get(
            "http://localhost/ecommerce/productos-service/?id=" . $productoId
        );

        if(!$producto)
        {
            Metrics::registrarError('pedidos-service', 'Producto no encontrado');

            return $this->json([
                "error" => "Producto no encontrado"
            ]);
        }

        if($producto['stock'] < $cantidad)
        {
            Metrics::registrarError('pedidos-service', 'Sin stock disponible');

            return $this->json([
                "error" => "Sin stock"
            ]);
        }

        $total = $producto['precio'] * $cantidad;

        $db = new PedidosDatabase();
        $conn = $db->connect();

        $sql = "INSERT INTO pedidos (producto_id, cantidad, total, estado)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            $productoId,
            $cantidad,
            $total,
            "PENDIENTE"
        ]);

        $pedidoId = $conn->lastInsertId();

        $this->enviarNotificacion(
            $pedidoId,
            "creado correctamente. Estado: PENDIENTE"
        );

        return $this->json([
            "pedido_id" => $pedidoId,
            "producto"  => $producto['nombre'],
            "cantidad"  => $cantidad,
            "total"     => $total,
            "estado"    => "PENDIENTE"
        ]);
    }

    public function listar()
    {
        $db = new PedidosDatabase();
        $conn = $db->connect();

        $stmt = $conn->query("SELECT * FROM pedidos");

        return $this->json(
            $stmt->fetchAll(PDO::FETCH_ASSOC)
        );
    }

    public function actualizarEstado($id, $estado, $transaccion = null)
    {
        $db = new PedidosDatabase();
        $conn = $db->connect();

        if($transaccion)
        {
            $sql = "UPDATE pedidos
                    SET estado = ?, transaccion = ?
                    WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$estado, $transaccion, $id]);
        }
        else
        {
            $sql = "UPDATE pedidos
                    SET estado = ?
                    WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$estado, $id]);
        }

        return $this->json([
            "status"  => "ok",
            "mensaje" => "Estado actualizado"
        ]);
    }

    public function obtener($id)
    {
        $db = new PedidosDatabase();
        $conn = $db->connect();

        $stmt = $conn->prepare(
            "SELECT * FROM pedidos WHERE id = ?"
        );

        $stmt->execute([$id]);

        return $this->json(
            $stmt->fetch(PDO::FETCH_ASSOC)
        );
    }

    private function enviarNotificacion($pedidoId, $mensajeExtra)
    {
        $mensaje = "Pedido #" . $pedidoId . " " . $mensajeExtra;

        $notificacion = PedidosHttpClient::post(
            "http://localhost/ecommerce/notificaciones-service/",
            [
                "usuario_id" => 1,
                "mensaje" => $mensaje
            ]
        );

        if(!$notificacion)
        {
            file_put_contents(
                __DIR__ . "/../fallback_notificaciones.log",
                json_encode([
                    "usuario_id" => 1,
                    "mensaje" => $mensaje
                ]) . PHP_EOL,
                FILE_APPEND
            );
        }
    }

    private function json($data)
    {
        if (!headers_sent()) {
            header('Content-Type: application/json');
        }

        echo json_encode($data);
    }
}