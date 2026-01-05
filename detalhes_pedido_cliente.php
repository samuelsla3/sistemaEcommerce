<?php
// detalhes_pedido_cliente.php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

require_once 'cabecalho_cliente.php';
require_once 'includes/global.php';

// exige login
if (!isset($_SESSION['cliente_id'])) {
    header("Location: login_cliente.php?erro=precisa_logar");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$cliente_id = intval($_SESSION['cliente_id'] ?? 0);

$sqlPedido = "
    SELECT * FROM pedidos
    WHERE id = $id AND cliente_id = $cliente_id
    LIMIT 1
";
$resPedido = $mysqli->query($sqlPedido);
$pedido = $resPedido ? $resPedido->fetch_assoc() : null;

if (!$pedido) {
    die("Pedido não encontrado ou não pertence a este cliente.");
}

$sqlItens = "
    SELECT i.quantidade, i.preco_unitario, pr.nome
    FROM itens_pedido i
    JOIN produtos pr ON i.produto_id = pr.id
    WHERE i.pedido_id = $id
";
$resItens = $mysqli->query($sqlItens);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Detalhes do Pedido #<?= $pedido['id'] ?></title>

<style>
    body {
        background: #f2f4f7;
        font-family: Arial, sans-serif;
    }

    .conteudo {
        max-width: 950px;
        margin: 40px auto;
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.12);
    }

    h2 {
        text-align: center;
        margin-bottom: 10px;
        font-size: 28px;
        color: #333;
    }

    .voltar {
        display: inline-block;
        margin-bottom: 15px;
        color: #0b837a;
        text-decoration: none;
        font-weight: bold;
    }

    .voltar:hover {
        text-decoration: underline;
    }

    .info {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        background: #f8fafa;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 25px;
        border-left: 4px solid #0b837a;
    }

    .info p {
        margin: 6px 0;
        font-size: 15px;
    }

    h3 {
        margin-top: 30px;
        margin-bottom: 10px;
        color: #333;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    table th {
        background: #0b837a;
        color: #fff;
        padding: 12px;
        text-align: left;
        font-size: 15px;
    }

    table td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
        font-size: 15px;
    }

    tr:hover {
        background: #f2f2f2;
    }

    .resumo {
        margin-top: 25px;
        background: #f8fafa;
        padding: 18px;
        border-radius: 8px;
        border-left: 4px solid #0b837a;
    }

    .resumo p {
        font-size: 16px;
        margin: 6px 0;
    }

    .total {
        font-size: 22px;
        font-weight: bold;
        color: #0b837a;
        margin-top: 10px;
    }
</style>
</head>

<body>

<div class="conteudo">

    <h2> Pedido #<?= $pedido['id'] ?></h2>
    <a class="voltar" href="meus_pedidos.php">← Voltar para meus pedidos</a>

    <div class="info">
        <p><b>Status:</b> <?= htmlspecialchars(ucfirst($pedido['status'])) ?></p>
        <p><b>Data:</b> <?= htmlspecialchars(date('d/m/Y H:i', strtotime($pedido['data_pedido']))) ?></p>
    </div>

    <h3>Itens do Pedido</h3>

    <table>
        <tr>
            <th>Produto</th>
            <th>Qtd</th>
            <th>Preço Unitário</th>
            <th>Subtotal</th>
        </tr>

        <?php while ($item = $resItens->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($item['nome']) ?></td>
            <td><?= intval($item['quantidade']) ?></td>
            <td>R$ <?= number_format($item['preco_unitario'], 2, ',', '.') ?></td>
            <td>R$ <?= number_format($item['quantidade'] * $item['preco_unitario'], 2, ',', '.') ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="resumo">
        <p><b>Subtotal:</b> R$ <?= number_format($pedido['subtotal'], 2, ',', '.') ?></p>
        <p><b>Desconto:</b> R$ <?= number_format($pedido['desconto'], 2, ',', '.') ?></p>
        <p><b>Frete:</b> R$ <?= number_format($pedido['frete'], 2, ',', '.') ?></p>
        <p class="total">Total Final: R$ <?= number_format($pedido['total'], 2, ',', '.') ?></p>
    </div>

</div>
<?php require_once 'includes/rodape.php'; ?>
</body>
</html>


