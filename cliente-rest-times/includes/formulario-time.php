<?php
/**
 * Fragmento reutilizado nas telas de cadastro e edição.
 * Espera as variáveis $time, $erros e $textoBotao.
 */
?>
<?php if (!empty($erros)): ?>
    <div class="alerta alerta-erro" role="alert">
        <strong>Verifique os campos:</strong>
        <ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= e($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" class="cartao formulario">
    <input type="hidden" name="csrf_token" value="<?= e(tokenCsrf()) ?>">

    <div class="campo">
        <label for="razaoSocial">Razão social</label>
        <input id="razaoSocial" name="razaoSocial" type="text" maxlength="120" required
               value="<?= e($time['razaoSocial'] ?? '') ?>">
    </div>

    <div class="campo">
        <label for="nomeFantasia">Nome fantasia / popular</label>
        <input id="nomeFantasia" name="nomeFantasia" type="text" maxlength="120" required
               value="<?= e($time['nomeFantasia'] ?? '') ?>">
    </div>

    <div class="grade-dois">
        <div class="campo">
            <label for="sigla">Sigla</label>
            <input id="sigla" name="sigla" type="text" maxlength="5" required
                   value="<?= e($time['sigla'] ?? '') ?>">
        </div>
        <div class="campo">
            <label for="cnpj">CNPJ</label>
            <input id="cnpj" name="cnpj" type="text" maxlength="18" required placeholder="00.000.000/0000-00"
                   value="<?= e(formatarCnpj($time['cnpj'] ?? '')) ?>">
        </div>
    </div>

    <div class="grade-dois">
        <div class="campo">
            <label for="tipoOrganizacao">Tipo de organização</label>
            <input id="tipoOrganizacao" name="tipoOrganizacao" type="text" maxlength="20" required
                   list="tipos-organizacao" value="<?= e($time['tipoOrganizacao'] ?? '') ?>">
            <datalist id="tipos-organizacao">
                <option value="Clube"></option>
                <option value="Associação"></option>
                <option value="SAF"></option>
                <option value="Empresa"></option>
                <option value="Fundação"></option>
            </datalist>
        </div>
        <div class="campo">
            <label for="dataFundacao">Data de fundação</label>
            <input id="dataFundacao" name="dataFundacao" type="date" required max="<?= e(date('Y-m-d')) ?>"
                   value="<?= e($time['dataFundacao'] ?? '') ?>">
        </div>
    </div>

    <div class="acoes-formulario">
        <a class="botao botao-secundario" href="index.php">Cancelar</a>
        <button class="botao botao-primario" type="submit"><?= e($textoBotao) ?></button>
    </div>
</form>
