<?php
/**
 * Configurações gerais do cliente.
 *
 * Caso a porta ou o caminho do Web Service Java sejam alterados, modifique
 * somente API_BASE_URL. Não coloque uma barra no final da URL.
 */
declare(strict_types=1);

date_default_timezone_set('America/Campo_Grande');

const API_BASE_URL = 'http://localhost:8081/api/times';
const API_TIMEOUT_SECONDS = 15;
const APP_NAME = 'Cliente REST de Times';
