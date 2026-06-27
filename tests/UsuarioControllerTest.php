<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../usuarios-service/controllers/UsuarioController.php';

class UsuarioControllerTest extends TestCase
{
    public function testLoginUsuarioNoExiste()
    {
        $controller = new UsuarioController();

        ob_start();

        $controller->login([
            "email" => "noexiste@test.com",
            "password" => "123"
        ]);

        $response = ob_get_clean();

        $json = json_decode($response, true);

        $this->assertEquals(
            "Usuario no encontrado",
            $json["error"]
        );
    }
}