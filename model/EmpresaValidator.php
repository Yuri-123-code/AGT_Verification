<?php

class EmpresaValidator
{
    public function validar(array $dados): array
    {
        if (!isset($dados['nif']) || strlen($dados['nif']) !== 9 || !ctype_digit($dados['nif'])) {
            return [
                'status' => false,
                'mensagem' => 'NIF inválido. Deve conter 9 dígitos numéricos.'
            ];
        }

        if (empty($dados['nome'])) {
            return [
                'status' => false,
                'mensagem' => 'Nome da empresa é obrigatório.'
            ];
        }

        // Você pode adicionar mais regras aqui, como:
        // - tipo de atividade
        // - localização
        // - forma jurídica, etc.

        return [
            'status' => true,
            'mensagem' => 'Empresa válida.'
        ];
    }
}
