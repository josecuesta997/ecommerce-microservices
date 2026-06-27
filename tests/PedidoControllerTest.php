<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../pedidos-service/controllers/PedidoController.php';
require_once __DIR__ . '/../pagos-service/controllers/PagoController.php';

class PedidoControllerTest extends TestCase
{
    private $controller;

    protected function setUp(): void
    {
        $this->controller = new PedidoController();
    }

    public function testFlujoPedidoCompleto()
    {
        // 1. Crear pedido
        ob_start();

        $this->controller->crear([
            "producto_id" => 1,
            "cantidad" => 1
        ]);

        $response = ob_get_clean();
        $pedido = json_decode($response, true);

        $this->assertArrayHasKey("pedido_id", $pedido);
        $this->assertArrayHasKey("total", $pedido);

        // 2. Simular pago
        ob_start();

        $pagoController = new PagoController();
        $pagoController->procesar([
            "pedido_id" => $pedido["pedido_id"]
        ]);

        $responsePago = ob_get_clean();
        $pago = json_decode($responsePago, true);

        $this->assertEquals("success", $pago["status"]);
    }

    public function testPedidoSinStock()
    {
        ob_start();

        $this->controller->crear([
            "producto_id" => 1,
            "cantidad" => 99999
        ]);

        $response = ob_get_clean();
        $json = json_decode($response, true);

        $this->assertEquals("Sin stock", $json["error"]);
    }
}