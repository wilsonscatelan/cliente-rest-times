<?php
/** @var string $titulo */
$titulo = $titulo ?? APP_NAME;
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> - <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/estilo.css">
</head>
<body>
<header class="topo">
    <div class="container topo-conteudo">
        <a class="marca" href="index.php">Times REST</a>
        <span class="subtitulo">Cliente PHP 8 + cURL</span>
    </div>
</header>
<main class="container conteudo">
