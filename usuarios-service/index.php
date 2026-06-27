<?php

header('Content-Type: application/json');

require_once 'controllers/UsuarioController.php';
require_once 'helpers/Metrics.php';

$controller = new UsuarioController();

$inicio = microtime(true);

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents("php://input"), true);

// REGISTRO
if(
    $method === 'POST'
    && isset($_GET['action'])
    && $_GET['action'] === 'registro'
)
{
    $controller->registro($input);
}

// LOGIN
elseif(
    $method === 'POST'
    && isset($_GET['action'])
    && $_GET['action'] === 'login'
)
{
    $controller->login($input);
}

// PERFIL POR ID
elseif(
    $method === 'GET'
    && isset($_GET['id'])
)
{
    $controller->perfil($_GET['id']);
}

// LISTAR TODOS
elseif($method === 'GET')
{
    $controller->listar();
}

$latencia = round(
    (microtime(true) - $inicio) * 1000,
    2
);

Metrics::registrarLatencia(
    'usuarios-service',
    $latencia
);