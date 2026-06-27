<?php

header('Content-Type: application/json');

require_once 'controllers/PedidoController.php';
require_once 'helpers/Metrics.php';

$controller = new PedidoController();

$inicio = microtime(true);

$input = json_decode(file_get_contents("php://input"), true);

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $controller->crear($input);
}
elseif(
    $_SERVER['REQUEST_METHOD'] === 'GET'
    && isset($_GET['id'])
)
{
    $controller->obtener($_GET['id']);
}
elseif($_SERVER['REQUEST_METHOD'] === 'GET')
{
    $controller->listar();
}
elseif(
    $_SERVER['REQUEST_METHOD'] === 'PUT'
    && isset($_GET['id'])
)
{
    $controller->actualizarEstado(
        $_GET['id'],
        $input['estado'],
        $input['transaccion'] ?? null
    );
}

$latencia = round(
    (microtime(true) - $inicio) * 1000,
    2
);

Metrics::registrarLatencia(
    'pedidos-service',
    $latencia
);