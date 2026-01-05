<?php
require_once __DIR__ . '/cabecalho_cliente_geral.php';
require_once __DIR__ . '/includes/global.php';

if (!isset($_GET['cliente_id'])) {
    echo "<p>Erro: Cliente não identificado.</p>";
    require_once 'includes/rodape.php';
    exit;
}

$cliente_id = (int) $_GET['cliente_id'];
?>

<div class="pagina-login">
    <h2 class="titulo-login">Cadastro realizado com sucesso!</h2>

    <p class="sucesso-login">Agora cadastre seu endereço.</p>

    <a class="btn-login" 
       href="cadastro_endereco.php?cliente_id=<?= $cliente_id ?>">
        Cadastrar Endereço
    </a>
</div>

<?php require_once 'includes/rodape.php'; ?>
