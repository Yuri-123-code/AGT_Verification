<?php

// conexão com a base de dados

abstract class conections {

    private $pdo;

    public function getPDO()
    {
        return $this->pdo;
    }   
    
    public function setPDO($_pdo)
    {
        $this->pdo = $_pdo; 
    }

    public function __construct()
    {
        try {
            $host = 'localhost';
            $dbname = 'agt_verifications';
            $user = 'root';
            $password = '';

            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // importante para capturar erros
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

            $this->setPDO($pdo);

        } catch (\PDOException $th) {
            echo "Erro de conexão: " . $th->getMessage(); // agora correto
        }
    }
}
