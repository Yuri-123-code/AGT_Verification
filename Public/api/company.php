<?php

require_once '../../controller/CompanyController.php';

header('Content-Type: application/json');

// Verifica se foi enviado o NIF via GET ou POST
$nif = $_GET['nif'] ?? $_POST['nif'] ?? null;

if (!$nif) {
    echo json_encode([
        'success' => false,
        'message' => 'NIF não informado'
    ]);
    exit;
}

// Instancia o controller
$controller = new CompanyController();

// Executa o método verificar()
$controller->verificar();
