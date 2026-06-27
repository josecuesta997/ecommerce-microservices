<?php

require_once __DIR__ . '/../helpers/PagosHttpClient.php';
require_once __DIR__ . '/../helpers/Metrics.php';

class PagoController
{
    public function procesar($data)
    {
        $pedidoId = $data['pedido_id'];

        $pedido = PagosHttpClient::get(
            "http://localhost/ecommerce/pedidos-service/?id=" . $pedidoId
        );

        if(!$pedido)
        {
            Metrics::registrarError(
                'pagos-service',
                'Pedido no encontrado'
            );

            return $this->json([
                "status"  => "error",
                "mensaje" => "Pedido no encontrado"
            ]);
        }

        if($pedido['estado'] !== 'PENDIENTE')
        {
            Metrics::registrarError(
                'pagos-service',
                'El pedido ya fue procesado'
            );

            return $this->json([
                "status"  => "error",
                "mensaje" => "El pedido ya fue procesado"
            ]);
        }

        $transaccion = uniqid("PAY_");

        $actualizacionPedido = PagosHttpClient::put(
            "http://localhost/ecommerce/pedidos-service/?id=" . $pedidoId,
            [
                "estado"      => "PAGADO",
                "transaccion" => $transaccion
            ]
        );

        if(!$actualizacionPedido)
        {
            Metrics::registrarError(
                'pagos-service',
                'No fue posible actualizar el pedido'
            );

            return $this->json([
                "status"  => "error",
                "mensaje" => "Error actualizando pedido"
            ]);
        }

        $producto = PagosHttpClient::get(
            "http://localhost/ecommerce/productos-service/?id=" .
            $pedido['producto_id']
        );

        PagosHttpClient::put(
            "http://localhost/ecommerce/productos-service/?id=" . $pedido['producto_id'],
            [
                "stock" => $producto['stock'] - $pedido['cantidad']
            ]
        );

        $notificacion = PagosHttpClient::post(
            "http://localhost/ecommerce/notificaciones-service/",
            [
                "usuario_id" => 1,
                "mensaje" => "Pedido #".$pedidoId.
                             " pagado correctamente. Transaccion: ".
                             $transaccion
            ]
        );

        if(!$notificacion)
        {
            file_put_contents(
                __DIR__ . "/../fallback_notificaciones.log",
                json_encode([
                    "usuario_id" => 1,
                    "mensaje" => "Pedido #".$pedidoId.
                                 " pagado correctamente. Transaccion: ".
                                 $transaccion
                ]) . PHP_EOL,
                FILE_APPEND
            );
        }

        return $this->json([
            "status"      => "success",
            "pedido_id"   => $pedidoId,
            "transaccion" => $transaccion,
            "mensaje"     => "Pago aprobado"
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