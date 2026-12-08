# Cliente REST de Times — PHP 8 + cURL

Cliente web sem framework para consumir o Web Service REST de times (`rest-time`, Spring Boot).

## Contrato esperado da API

- URL-base: `http://localhost:8080/api/times`
- `GET /api/times` — lista todos os times
- `GET /api/times/{id}` — consulta um time
- `POST /api/times` — cadastra (retorna 201)
- `PUT /api/times/{id}` — atualiza (retorna 200)
- `DELETE /api/times/{id}` — exclui (retorna 204)

Exemplo de JSON enviado em POST e PUT:

```json
{
  "razaoSocial": "Clube Exemplo S.A.",
  "nomeFantasia": "Exemplo",
  "sigla": "EXE",
  "cnpj": "12345678000199",
  "tipoOrganizacao": "Clube",
  "dataFundacao": "1950-05-10"
}
```

Erros da API seguem o formato `ErroResposta` (`status`, `erro`, `mensagem`, `caminho`, `campos`).
O cliente mostra a `mensagem` e, nos erros 400, o detalhe de cada campo.

## Instalação no XAMPP

1. Extraia a pasta `cliente-rest-times` dentro de `C:\xampp\htdocs`.
2. Inicie o **Apache** no painel do XAMPP.
3. Inicie o Web Service Java na porta 8080 (com o PostgreSQL em execução).
4. Abra `http://localhost/cliente-rest-times/` no navegador.

Se o endereço da API for diferente, edite `config/config.php` e altere `API_BASE_URL`.

## Requisitos

- PHP 8.0 ou superior;
- extensão cURL habilitada no `php.ini` (`extension=curl` sem ponto e vírgula; reinicie o Apache);
- Web Service Java em execução;
- Apache e Java usando portas diferentes (normalmente 80 e 8080).

## Organização

- `config/config.php`: endereço da API, fuso horário e configurações;
- `src/TimeApi.php`: chamadas cURL GET, POST, PUT e DELETE;
- `src/ApiException.php`: erros da comunicação REST;
- `includes/funcoes.php`: validação do time (mesmas regras da API), máscara de CNPJ e formatação de data;
- `includes/formulario-time.php`: formulário reutilizado no cadastro e na edição;
- `index.php`, `cadastrar.php`, `editar.php`, `excluir.php`: telas;
- `assets/css/estilo.css`: aparência.

## CNPJ

O campo aceita com ou sem máscara. O cliente remove `.`, `/` e `-` antes de enviar, então a API
recebe sempre 14 caracteres. Como o CNPJ alfanumérico passou a existir em 2026, o cliente aceita
12 caracteres (letras ou números) seguidos de 2 dígitos.

## Observação sobre CORS

Este cliente executa cURL no servidor PHP, e não no navegador. Por isso não exige configuração
de CORS no Web Service Java.
