<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/inicio.php';

$titulo = 'Cadastrar time';
$time = [
    'razaoSocial' => '', 'nomeFantasia' => '', 'sigla' => '',
    'cnpj' => '', 'tipoOrganizacao' => '', 'dataFundacao' => '',
];
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $validacao = validarTime($_POST);
    $time = $validacao['dados'];
    $erros = $validacao['erros'];

    if (empty($erros)) {
        try {
            $api->cadastrar($time);
            definirMensagem('sucesso', 'Time cadastrado com sucesso.');
            redirecionar('index.php');
        } catch (ApiException $e) {
            $erros[] = $e->getMessage();
        }
    }
}

$textoBotao = 'Cadastrar time';
require __DIR__ . '/includes/cabecalho.php';
?>
<div class="titulo-pagina"><div><h1>Novo time</h1><p>Preencha os dados que serão enviados à API.</p></div></div>
<?php require __DIR__ . '/includes/formulario-time.php'; ?>
<?php require __DIR__ . '/includes/rodape.php'; ?>
