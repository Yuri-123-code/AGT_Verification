# AGT_Verification

Este é um sistema de verificação de empresas com base no NIF (Número de Identificação Fiscal), desenvolvido em PHP com conexão a banco de dados MySQL.

---

## 🔗 API de Verificação

Você pode testar diretamente via navegador ou ferramentas como Postman:

**URL de Teste:**

http://localhost/AGT_Verification/public/api/company.php?nif=500123456

pgsql
Copiar
Editar

**Resposta esperada:**

```json
{
  "existe": true,
  "dados": {
    "nif": "500123456",
    "nome": "TechNova LDA",
    "numero_processo_agt": "AGT-2023-001",
    "numero_registo_comercial": "RC-789456",
    "estado_empresa": "ativa",
    "data_constituicao": "2018-03-15"
  }
}
