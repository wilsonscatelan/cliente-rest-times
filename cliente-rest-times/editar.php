<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/inicio.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    definirMensagem('erro', 'Identificador de time inválido.');
    redirecionar('index.php');
}

$titulo = 'Editar time';
$erros = [];

try {
    $time = $api->buscar($id);
} catch (ApiException $e) {
    definirMensagem('erro', $e->getMessage());
    redirecionar('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $validacao = validarTime($_POST);
    $time = array_merge(['id' => $id], $validacao['dados']);
    $erros = $validacao['erros'];

    if (empty($erros)) {
        try {
            // O id vai na URL; o corpo contém apenas os dados editáveis.
            $api->atualizar($id, $validacao['dados']);
            definirMensagem('sucesso', 'Time atualizado com sucesso.');
            redirecionar('index.php');
        } catch (ApiException $e) {
            $erros[] = $e->getMessage();
        }
    }
}

$textoBotao = 'Salvar alterações';
require __DIR__ . '/includes/cabecalho.php';
?>
<div class="titulo-pagina"><div><h1>Editar time #<?= e($id) ?></h1><p>Altere os dados e salve para enviar uma requisição PUT.</p></div></div>
<?php require __DIR__ . '/includes/formulario-time.php'; ?>
<?php require __DIR__ . '/includes/rodape.php'; ?>
