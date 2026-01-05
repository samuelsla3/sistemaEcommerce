<?php require_once '../includes/autenticacao.php'; ?>
<?php require_once '../includes/global.php'; ?>
<?php require_once '../includes/cabecalho.php'; ?>

<div class="dashboard-container">

    <h2 class="titulo-dashboard">Painel Administrativo</h2>
    <p class="boas-vindas">Bem-vindo, <strong><?= $_SESSION['usuario_nome']; ?></strong>!</p>

    <div class="dashboard-cards">
        <a href="categorias/listar_categorias.php" class="card">
            <img src="../assets/imagens/icones/categorias.png" alt="">
            <h3>Gerenciar Categorias</h3>
        </a>

        <a href="/calcados_online/painel_admin/produtos/listar_produtos.php" class="card">
            <img src="../assets/imagens/icones/produtos.png" alt="">
            <h3>Gerenciar Produtos</h3>
        </a>

        <a href="/calcados_online/painel_admin/clientes/listar_clientes.php" class="card">
            <img src="../assets/imagens/icones/clientes.png" alt="">
            <h3>Gerenciar Clientes</h3>
        </a>

        <a href="/calcados_online/painel_admin/pedidos/listar_pedidos.php" class="card">
            <img src="../assets/imagens/icones/pedidos.png" alt="">
            <h3>Gerenciar Pedidos</h3>
        </a>

        <a href="/calcados_online/painel_admin/relatorios.php" class="card">
            <img src="../assets/imagens/icones/relatorios.png" alt="">
            <h3>Relatórios</h3>
        </a>
    </div>
</div>

<?php require_once 'rodapeadmin.php'; ?>
