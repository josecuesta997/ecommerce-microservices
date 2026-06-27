<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../productos-service/controllers/ProductoController.php';

class ProductoControllerTest extends TestCase
{
    public function testProductoNoExiste()
    {
        $controller = new ProductoController();

        ob_start();

        $controller->obtener(99999);

        $response = ob_get_clean();

        $json = json_decode($response, true);

        $this->assertEquals(
            "Producto no encontrado",
            $json["error"]
        );
    }

    public function testListarProductos()
    {
        $controller = new ProductoController();

        ob_start();

        $controller->listar();

        $response = ob_get_clean();

        $json = json_decode($response, true);

        $this->assertIsArray($json);
    }
}