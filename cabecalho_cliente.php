<?php
require_once __DIR__ . '/includes/global.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Loja Online</title>

<link rel="stylesheet" href="assets/estilos.css">
<script src="assets/scripts.js" defer></script>
<style>
.icone-cabecalho img {
    filter: brightness(0) invert(1);
}
</style>
</head>
<body>

<header class="topo-site">

  <div class="header-container">
    <div class="logo">SQL SHOES</div>
    
    <div class="barra-pesquisa">
      <input type="text" placeholder="Busque aqui os melhores calçados!">
    </div>
    
    <div class="icones-container">
        <a href="http://localhost/calcados_online/login_cliente.php" class="icone-cabecalho">
            <img src="assets/imagens/icones/iconlogin.png" alt="Login">
        </a>

        <?php if (isset($_SESSION['cliente_id'])): ?>
    <a href="http://localhost/calcados_online/carrinho.php" class="icone-cabecalho">
            <img src="assets/imagens/icones/iconcarrinho.png" alt="Carrinho">
        </a>
    <a href="http://localhost/calcados_online/editar_endereco.php" class="icone-cabecalho">
      <img src="assets/imagens/icones/iconendereco.png" alt="Endereco">

      <a href="http://localhost/calcados_online/meus_pedidos.php" class="icone-cabecalho">
            <img src="assets/imagens/icones/pedidos.png" alt="Pedidos">
        </a>
<?php endif; ?>

    </div>
</div>

  <div class="linha2">
    <a href="#" class="todas-cat">
        <span class="icone-menu ">&#9776;</span>
        TODAS AS CATEGORIAS
    </a>
    
    <a href="#">TÊNIS</a>
    <a href="#">BOTAS</a>
    <a href="#">CHINELOS</a>
    <a href="#">SAPATILHAS</a>
    <a href="#">PANTUFAS</a>
</div>

</header>
