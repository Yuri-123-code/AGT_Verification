<?php

require_once __DIR__ . '/../model/Company.php';

class CompanyController
{
    public function verificar()
    {
        if (!isset($_GET['nif'])) {
            http_response_code(400);
            echo json_encode(['erro' => 'NIF não fornecido']);
            return;
        }

        $nif = $_GET['nif'];
        $model = new Company();
        $empresa = $model->findByNIF($nif);

        if ($empresa) {
            echo json_encode([
                'existe' => true,
                'dados' => [
                    'nif' => $empresa->nif,
                    'nome' => $empresa->nome,
                    'numero_processo_agt' => $empresa->numero_processo_agt,
                    'numero_registo_comercial' => $empresa->numero_registo_comercial,
                    'estado_empresa' => $empresa->estado_empresa,
                    'data_constituicao' => $empresa->data_constituicao
                ]
            ]);
        } else {
            echo json_encode(['existe' => false]);
        }
    }
}
