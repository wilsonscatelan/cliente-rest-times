<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/TimeApi.php';
require_once __DIR__ . '/funcoes.php';

$api = new TimeApi();
