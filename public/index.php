<?php 
require_once __DIR__ . '/../vendor/autoload.php';

$router = new Bramus\Router\Router();

$router->get('/', function () {
    echo 'Olá, seja Bem-Vindo!';
});

$router->run();
?>