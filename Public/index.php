<?php

// Ativa CORS se necessário
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Incluir o roteador
require_once '../routes/routes.php';
