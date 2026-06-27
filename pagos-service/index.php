<?php

header('Content-Type: application/json');

require_once 'controllers/PagoController.php';
require_once 'helpers/Metrics.php';

$controller = new PagoController();

$inicio = microtime(true);

$input = json_decode(file_get_contents("php://input"), true);

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $controller->procesar($input);
}

$latencia = round(
    (microtime(true) - $inicio) * 1000,
    2
);

Metrics::registrarLatencia(
    'pagos-service',
    $latencia
);