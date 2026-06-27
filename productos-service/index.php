<?php

header('Content-Type: application/json');

require_once 'controllers/ProductoController.php';
require_once 'helpers/Metrics.php';

$controller = new ProductoController();

$inicio = microtime(true);

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents("php://input"), true);

// GET ALL
if($method === 'GET' && !isset($_GET['id']))
{
    $controller->listar();
}

// GET BY ID
if($method === 'GET' && isset($_GET['id']) && !isset($_GET['action']))
{
    $controller->obtener($_GET['id']);
}

// CREATE
if($method === 'POST')
{
    $controller->crear($input);
}

// UPDATE
if($method === 'PUT' && isset($_GET['id']))
{
    // Actualización completa
    if(
        isset($input['nombre']) &&
        isset($input['descripcion']) &&
        isset($input['precio'])
    )
    {
        $controller->actualizar($_GET['id'], $input);
    }
    // Actualización de stock
    elseif(isset($input['stock']))
    {
        $controller->actualizarStock($_GET['id'], $input['stock']);
    }
}

// DELETE
if($method === 'DELETE' && isset($_GET['id']))
{
    $controller->eliminar($_GET['id']);
}

$latencia = round(
    (microtime(true) - $inicio) * 1000,
    2
);

Metrics::registrarLatencia(
    'productos-service',
    $latencia
);