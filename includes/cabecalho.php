<?php
require_once __DIR__ . '/global.php';
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$is_admin = str_contains($_SERVER['SCRIPT_FILENAME'], 'painel_admin');
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title><?= $is_admin ? 'Painel Administrativo' : 'Loja Online de Calçados' ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/estilos.css">
  <script src="<?= BASE_URL ?>/assets/scripts.js" defer></script>

</head>

<body>
<header>
  <?php if ($is_admin): ?>
  <?php else: ?>
    <h1>Loja Online de Calçados</h1>
    <nav>
      <a href="/calcados_online/index.php">Início</a> |
      <a href="/calcados_online/carrinho.php">Carrinho</a> |
      <a href="/calcados_online/meus_pedidos.php">Meus Pedidos</a> |
      <?php if (isset($_SESSION['cliente_id'])): ?>
        <a href="/calcados_online/logout_cliente.php">Sair (<?= htmlspecialchars($_SESSION['cliente_nome']) ?>)</a>
      <?php else: ?>
        <a href="/calcados_online/login_cliente.php">Entrar</a> |
        <a href="/calcados_online/cadastro_cliente.php">Cadastrar</a>
      <?php endif; ?>
    </nav>
  <?php endif; ?>
</header>
<hr>
<main>
