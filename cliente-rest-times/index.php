<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/inicio.php';

$titulo = 'Lista de times';
$times = [];
$erroApi = null;

try {
    $times = $api->listar();
} catch (ApiException $e) {
    $erroApi = $e->getMessage();
}

$mensagem = obterMensagem();
require __DIR__ . '/includes/cabecalho.php';
?>
<div class="titulo-pagina">
    <div>
        <h1>Times</h1>
        <p>Dados obtidos do Web Service REST Java.</p>
    </div>
    <a class="botao botao-primario" href="cadastrar.php">+ Novo time</a>
</div>

<?php if ($mensagem): ?>
    <div class="alerta alerta-<?= e($mensagem['tipo']) ?>" role="alert"><?= e($mensagem['texto']) ?></div>
<?php endif; ?>

<?php if ($erroApi): ?>
    <div class="alerta alerta-erro" role="alert">
        <strong>Não foi possível consultar os times.</strong><br>
        <?= e($erroApi) ?><br>
        <small>Confirme se o Web Service Java está executando em <?= e(API_BASE_URL) ?>.</small>
    </div>
<?php elseif (empty($times)): ?>
    <div class="cartao vazio">
        <h2>Nenhum time cadastrado</h2>
        <p>Use o botão “Novo time” para cadastrar o primeiro registro.</p>
    </div>
<?php else: ?>
    <div class="cartao tabela-responsiva">
        <table>
            <thead>
            <tr><th>ID</th><th>Sigla</th><th>Nome fantasia</th><th>Razão social</th><th>CNPJ</th><th>Tipo</th><th>Fundação</th><th>Ações</th></tr>
            </thead>
            <tbody>
            <?php foreach ($times as $time): ?>
                <tr>
                    <td><?= e($time['id'] ?? '') ?></td>
                    <td><?= e($time['sigla'] ?? '') ?></td>
                    <td><strong><?= e($time['nomeFantasia'] ?? '') ?></strong></td>
                    <td><?= e($time['razaoSocial'] ?? '') ?></td>
                    <td><?= e(formatarCnpj($time['cnpj'] ?? '')) ?></td>
                    <td><?= e($time['tipoOrganizacao'] ?? '') ?></td>
                    <td><?= e(dataBr($time['dataFundacao'] ?? '')) ?></td>
                    <td class="acoes-tabela">
                        <a class="botao botao-pequeno botao-editar" href="editar.php?id=<?= urlencode((string) ($time['id'] ?? '')) ?>">Editar</a>
                        <form method="post" action="excluir.php" onsubmit="return confirm('Deseja realmente excluir este time?');">
                            <input type="hidden" name="csrf_token" value="<?= e(tokenCsrf()) ?>">
                            <input type="hidden" name="id" value="<?= e($time['id'] ?? '') ?>">
                            <button class="botao botao-pequeno botao-excluir" type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/rodape.php'; ?>
