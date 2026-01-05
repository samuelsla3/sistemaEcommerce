<?php
require_once '../../includes/global.php';
require_once '../../includes/autenticacao.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    die("Pedido inválido!");
}

$sqlPedido = "
    SELECT p.*, c.nome AS cliente_nome, c.email
    FROM pedidos p
    JOIN clientes c ON p.cliente_id = c.id
    WHERE p.id = $id
";
$resPedido = $mysqli->query($sqlPedido);
$pedido = $resPedido->fetch_assoc();
if (!$pedido) die("Pedido não encontrado!");

$sqlItens = "
    SELECT i.quantidade, i.preco_unitario, pr.nome
    FROM itens_pedido i
    JOIN produtos pr ON i.produto_id = pr.id
    WHERE i.pedido_id = $id
";
$resItens = $mysqli->query($sqlItens);

require_once '../../includes/cabecalho.php';
?>

<style>
    .conteudo {
        max-width: 1000px;
        margin: 40px auto;
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.12);
        font-family: Arial, sans-serif;
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        font-size: 28px;
        color: #333;
    }

    h3 {
        margin-top: 30px;
        margin-bottom: 15px;
        color: #333;
    }

    .btn-voltar {
        display: inline-block;
        background: #0b837a;
        color: #fff;
        padding: 10px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        margin-bottom: 20px;
        transition: 0.2s;
    }

    .btn-voltar:hover {
        background: #096c64;
    }

    .info {
        background: #f8fafa;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 4px solid #0b837a;
        font-size: 15px;
    }

    .info p {
        margin: 6px 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    table th {
        background: #0b837a;
        color: #fff;
        padding: 14px 10px;
        text-align: left;
        font-size: 15px;
    }

    table td {
        padding: 12px 10px;
        border-bottom: 1px solid #ddd;
        font-size: 15px;
    }

    tr:hover {
        background: #f3f3f3;
    }

    .totais {
        margin-top: 25px;
        background: #f8fafa;
        padding: 20px;
        border-radius: 10px;
        border-left: 4px solid #0b837a;
        max-width: 400px;
    }

    .totais p {
        font-size: 15px;
        margin: 8px 0;
    }

    .total-final {
        font-size: 20px;
        font-weight: bold;
        color: #0b837a;
        margin-top: 10px;
    }
</style>

<div class="conteudo">

    <h2>Detalhes do Pedido #<?= $pedido['id'] ?></h2>

    <a class="btn-voltar" href="listar_pedidos.php">← Voltar</a>

    <div class="info">
        <p><b>Cliente:</b> <?= htmlspecialchars($pedido['cliente_nome']) ?></p>
        <p><b>Email:</b> <?= htmlspecialchars($pedido['email']) ?></p>
        <p><b>Data:</b> <?= date('d/m/Y H:i', strtotime($pedido['data_pedido'])) ?></p>
        <p><b>Status:</b> <?= ucfirst($pedido['status']) ?></p>
    </div>

    <h3>Itens do Pedido</h3>

    <table>
        <tr>
            <th>Produto</th>
            <th>Quantidade</th>
            <th>Valor Unitário</th>
            <th>Subtotal</th>
        </tr>

        <?php while ($item = $resItens->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($item['nome']) ?></td>
            <td><?= $item['quantidade'] ?></td>
            <td>R$ <?= number_format($item['preco_unitario'], 2, ',', '.') ?></td>
            <td>
                <strong>
                    R$ <?= number_format($item['quantidade'] * $item['preco_unitario'], 2, ',', '.') ?>
                </strong>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="totais">
        <p><b>Subtotal:</b> R$ <?= number_format($pedido['subtotal'], 2, ',', '.') ?></p>
        <p><b>Desconto:</b> R$ <?= number_format($pedido['desconto'], 2, ',', '.') ?></p>
        <p><b>Frete:</b> R$ <?= number_format($pedido['frete'], 2, ',', '.') ?></p>
        <p class="total-final">
            Total Final: R$ <?= number_format($pedido['total'], 2, ',', '.') ?>
        </p>
    </div>

</div>

<?php require_once '../rodapeadmin.php'; ?>
