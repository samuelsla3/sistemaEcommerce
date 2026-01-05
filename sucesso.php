<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

require_once 'includes/global.php';
protegerCliente();

$pedido_id = (int)($_GET['pedido'] ?? $_GET['id'] ?? 0);

if (!$pedido_id) {
    redirecionar('meus_pedidos.php');
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Pedido Realizado</title>
<link rel="stylesheet" href="assets/estilos.css">

<!-- REDIRECIONAMENTO AUTOMÁTICO -->
<script>
    setTimeout(function () {
        window.location.href = "detalhes_pedido_cliente.php?id=<?= $pedido_id ?>";
    }, 2500); // 2,5 segundos
</script>

<style>
.sucesso-container {
    max-width: 600px;
    margin: 60px auto;
    background: #fff;
    padding: 30px;
    border-radius: 14px;
    text-align: center;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

.sucesso-icone {
    font-size: 60px;
    color: #0b837a;
    margin-bottom: 15px;
}

.sucesso-container h2 {
    margin-bottom: 10px;
    color: #0b837a;
}

.sucesso-container p {
    font-size: 16px;
    margin-bottom: 20px;
    color: #444;
}

.sucesso-acoes {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.sucesso-acoes a {
    text-decoration: none;
    padding: 12px 18px;
    border-radius: 8px;
    font-weight: bold;
    transition: 0.2s;
}

.btn-detalhes {
    background: #0b837a;
    color: #fff;
}

.btn-detalhes:hover {
    opacity: 0.9;
}

.btn-voltar {
    background: #f1f1f1;
    color: #333;
}

.btn-voltar:hover {
    background: #e2e2e2;
}
</style>
</head>

<body>

<div class="sucesso-container">

    <div class="sucesso-icone">✅</div>

    <h2>Pedido realizado com sucesso!</h2>

    <p>
        Obrigado pela sua compra.<br>
        Você será redirecionado para os detalhes do pedido.
    </p>

    <p>
        <strong>Número do pedido:</strong> #<?= $pedido_id ?>
    </p>

    <div class="sucesso-acoes">
        <a href="detalhes_pedido_cliente.php?id=<?= intval($pedido_id) ?>" class="btn-detalhes">
    Ver detalhes do pedido
</a>


        <a href="index.php" class="btn-voltar">
            Voltar à loja
        </a>
    </div>

</div>

<?php require_once 'includes/rodape.php'; ?>
</body>
</html>
