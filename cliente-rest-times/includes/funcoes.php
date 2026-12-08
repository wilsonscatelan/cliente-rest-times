<?php
declare(strict_types=1);

/** Escapa texto antes de mostrá-lo no HTML, evitando injeção de código. */
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Conta caracteres (e não bytes), para respeitar os limites da API com acentos. */
function tamanhoTexto(string $texto): int
{
    return function_exists('mb_strlen') ? mb_strlen($texto) : strlen($texto);
}

/** Mostra a data (AAAA-MM-DD, formato da API) no padrão brasileiro. */
function dataBr(mixed $valor): string
{
    $texto = (string) $valor;
    $data = DateTimeImmutable::createFromFormat('!Y-m-d', $texto);
    return $data !== false ? $data->format('d/m/Y') : $texto;
}

/** Aplica a máscara 00.000.000/0000-00 em um CNPJ de 14 caracteres. */
function formatarCnpj(mixed $valor): string
{
    $cnpj = (string) $valor;
    if (strlen($cnpj) !== 14) {
        return $cnpj;
    }
    return substr($cnpj, 0, 2) . '.' . substr($cnpj, 2, 3) . '.' . substr($cnpj, 5, 3)
        . '/' . substr($cnpj, 8, 4) . '-' . substr($cnpj, 12, 2);
}

/** Cria e armazena um token usado para proteger formulários POST. */
function tokenCsrf(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Interrompe a requisição quando o token do formulário não é válido. */
function validarCsrf(): void
{
    $recebido = $_POST['csrf_token'] ?? '';
    if (!is_string($recebido) || !hash_equals(tokenCsrf(), $recebido)) {
        http_response_code(403);
        exit('Requisição recusada: token de segurança inválido.');
    }
}

/** Registra uma mensagem temporária, exibida após um redirecionamento. */
function definirMensagem(string $tipo, string $texto): void
{
    $_SESSION['mensagem'] = ['tipo' => $tipo, 'texto' => $texto];
}

/** Lê e remove a mensagem temporária da sessão. */
function obterMensagem(): ?array
{
    $mensagem = $_SESSION['mensagem'] ?? null;
    unset($_SESSION['mensagem']);
    return is_array($mensagem) ? $mensagem : null;
}

/** Redireciona para outra página do cliente e encerra a execução. */
function redirecionar(string $pagina): void
{
    header('Location: ' . $pagina);
    exit;
}

/**
 * Valida os campos do time com as mesmas regras da API Java (TimeEntrada)
 * e devolve dados prontos para o JSON enviado no POST e no PUT.
 *
 * @return array{dados: array<string, mixed>, erros: array<int, string>}
 */
function validarTime(array $entrada): array
{
    $razaoSocial = trim((string) ($entrada['razaoSocial'] ?? ''));
    $nomeFantasia = trim((string) ($entrada['nomeFantasia'] ?? ''));
    $sigla = trim((string) ($entrada['sigla'] ?? ''));
    $tipoOrganizacao = trim((string) ($entrada['tipoOrganizacao'] ?? ''));
    $dataFundacao = trim((string) ($entrada['dataFundacao'] ?? ''));

    // Remove a máscara (pontos, barra e traço) antes de enviar à API.
    $cnpj = strtoupper((string) preg_replace('/[^0-9A-Za-z]/', '', (string) ($entrada['cnpj'] ?? '')));
    $erros = [];

    if ($razaoSocial === '') {
        $erros[] = 'Informe a razão social.';
    } elseif (tamanhoTexto($razaoSocial) > 120) {
        $erros[] = 'A razão social deve possuir no máximo 120 caracteres.';
    }

    if ($nomeFantasia === '') {
        $erros[] = 'Informe o nome fantasia (nome popular do clube).';
    } elseif (tamanhoTexto($nomeFantasia) > 120) {
        $erros[] = 'O nome fantasia deve possuir no máximo 120 caracteres.';
    }

    if ($sigla === '') {
        $erros[] = 'Informe a sigla do time.';
    } elseif (tamanhoTexto($sigla) > 5) {
        $erros[] = 'A sigla deve possuir no máximo 5 caracteres.';
    }

    // 12 caracteres (letras ou números) + 2 dígitos verificadores.
    if ($cnpj === '') {
        $erros[] = 'Informe o CNPJ.';
    } elseif (!preg_match('/^[A-Z0-9]{12}[0-9]{2}$/', $cnpj)) {
        $erros[] = 'O CNPJ deve possuir 14 caracteres (os dois últimos são números).';
    }

    if ($tipoOrganizacao === '') {
        $erros[] = 'Informe o tipo de organização.';
    } elseif (tamanhoTexto($tipoOrganizacao) > 20) {
        $erros[] = 'O tipo de organização deve possuir no máximo 20 caracteres.';
    }

    if ($dataFundacao === '') {
        $erros[] = 'Informe a data de fundação.';
    } else {
        $data = DateTimeImmutable::createFromFormat('!Y-m-d', $dataFundacao);
        if ($data === false || $data->format('Y-m-d') !== $dataFundacao) {
            $erros[] = 'Informe uma data de fundação válida.';
        } elseif ($data > new DateTimeImmutable('today')) {
            $erros[] = 'A data de fundação não pode ser futura.';
        }
    }

    return [
        'dados' => [
            'razaoSocial' => $razaoSocial,
            'nomeFantasia' => $nomeFantasia,
            'sigla' => $sigla,
            'cnpj' => $cnpj,
            'tipoOrganizacao' => $tipoOrganizacao,
            'dataFundacao' => $dataFundacao,
        ],
        'erros' => $erros,
    ];
}
