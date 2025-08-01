<?php

require_once 'controller/CompanyController.php';

$uri = $_SERVER['REQUEST_URI'];

if (strpos($uri, '/api/verificar') !== false) {
    $controller = new CompanyController();
    $controller->verificar();
    return;
}

echo json_encode(['erro' => 'Rota não encontrada']);
