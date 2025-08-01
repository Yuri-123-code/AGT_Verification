<?php

require_once 'connection.php';

class Company extends conections
{
    public function findByNIF($nif)
    {
        try {
            $stmt = $this->getPDO()->prepare("
                SELECT 
                    nif, nome, numero_processo_agt, numero_registo_comercial,
                    estado_empresa, data_constituicao
                FROM company
                WHERE nif = ?
            ");
            $stmt->execute([$nif]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            return ['error' => 'Erro ao consultar NIF: ' . $e->getMessage()];
        }
    }
}
