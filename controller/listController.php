<?php


require_once '../model/connection.php';
require_once 'loginController.php';

class listComapny extends conections {

    public function select_company()
    {

        $email = $_SESSION['email'];

        $statement = $this->getPDO()->prepare('SELECT * FROM company ORDER BY id DESC');
        $statement->execute();
        $GLOBALS['rows'] = $statement->fetchAll();

        return $GLOBALS['rows'];
        
    }

}


