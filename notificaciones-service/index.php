<?php

require_once 'controllers/NotificacionController.php';

$controller = new NotificacionController();

$input = json_decode(file_get_contents("php://input"), true);

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $controller->enviar($input);
}