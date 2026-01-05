<?php

define('BASE_PATH', dirname(__DIR__)); 
define('BASE_URL', '/calcados_online');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/conexao.php';

function redirecionar($url) {

    if (!str_starts_with($url, BASE_URL)) {
        $url = BASE_URL . '/' . ltrim($url, '/');
    }

    header("Location: $url");
    exit;
}

function protegerPagina() {
    if (empty($_SESSION['usuario_id'])) {
        redirecionar('painel_admin/login.php');
    }
}

function protegerCliente() {
    if (empty($_SESSION['cliente_id'])) {
        redirecionar('login_cliente.php');
    }
}

function isAdmin() {
    return (
        isset($_SESSION['usuario_perfil'])
        && $_SESSION['usuario_perfil'] === 'admin'
    );
}

function formatarPreco($valor) {
    if ($valor === null) return 'R$ 0,00';
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

function mensagem($texto, $tipo = 'info') {

    if (!isset($_SESSION['mensagens'])) {
        $_SESSION['mensagens'] = [];
    }

    $_SESSION['mensagens'][] = [
        'texto' => $texto,
        'tipo'  => $tipo
    ];
}

function exibirMensagens() {
    if (!empty($_SESSION['mensagens'])) {
        foreach ($_SESSION['mensagens'] as $msg) {
            $cor = ($msg['tipo'] === 'erro') ? 'red' :
                   (($msg['tipo'] === 'sucesso') ? 'green' : 'blue');

            echo "<p style='color:$cor;'>{$msg['texto']}</p>";
        }
        unset($_SESSION['mensagens']);
    }
}

function validarImagem($tmpFile) {
    $info = getimagesize($tmpFile);
    if (!$info) return false;

    $mime = $info['mime'];
    return in_array($mime, [
        'image/jpeg',
        'image/webp',
        'image/png'
    ]);
}

?>
