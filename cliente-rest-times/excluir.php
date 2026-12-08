<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/inicio.php';

// Exclusões só são aceitas por POST para evitar que uma simples abertura de
// link apague dados. A chamada realizada para a API continua sendo DELETE.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

validarCsrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    definirMensagem('erro', 'Identificador de time inválido.');
    redirecionar('index.php');
}

try {
    $api->excluir($id);
    definirMensagem('sucesso', 'Time excluído com sucesso.');
} catch (ApiException $e) {
    definirMensagem('erro', $e->getMessage());
}

redirecionar('index.php');

