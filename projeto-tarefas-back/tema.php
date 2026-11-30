<?php

require_once 'funcoes.php';

$novo = (tema_atual() === 'escuro') ? 'claro' : 'escuro';

setcookie('tema', $novo, [
    'expires'  => time() + 60 * 60 * 24 * 30,
    'path'     => '/',
    'samesite' => 'Lax',
]);

$volta = 'login.php';
$referer = $_SERVER['HTTP_REFERER'] ?? '';
if ($referer !== '' && parse_url($referer, PHP_URL_HOST) === ($_SERVER['SERVER_NAME'] ?? '')) {
    $volta = $referer;
}

redirecionar($volta);
