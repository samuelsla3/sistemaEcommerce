<?php 
require_once 'cabecalho_cliente.php';
require_once 'includes/global.php';


if (!isset($_SESSION['cliente_id'])) {
  header("Location: login_cliente.php");
  exit;
}

$id_cliente = $_SESSION['cliente_id'];

$sql = "
  SELECT id, data_pedido, status, total
  FROM pedidos
  WHERE cliente_id = $id_cliente
  ORDER BY data_pedido DESC
";
$result = $mysqli->query($sql);
?>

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
        margin-bottom: 25px;
        font-size: 28px;
        color: #333;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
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

    .status {
        font-weight: bold;
        text-transform: capitalize;
    }

    .status.pendente {
        color: #d39e00;
    }

    .status.aprovado {
        color: #198754;
    }

    .status.cancelado {
        color: #dc3545;
    }

    .acoes a {
        padding: 6px 12px;
        border-radius: 6px;
        background: #0b837a;
        color: #fff;
        text-decoration: none;
        font-size: 14px;
        transition: 0.2s;
    }

    .acoes a:hover {
        background: #096c64;
    }

    .vazio {
        text-align: center;
        font-size: 16px;
        margin-top: 20px;
        color: #555;
    }
</style>

<div class="conteudo">

    <h2>📦 Meus Pedidos</h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Data</th>
                <th>Status</th>
                <th>Total</th>
                <th>Ações</th>
            </tr>

            <?php while ($p = $result->fetch_assoc()): ?>
            <tr>
                <td>#<?= $p['id'] ?></td>
                <td><?= date('d/m/Y H:i', strtotime($p['data_pedido'])) ?></td>
                <td class="status <?= strtolower($p['status']) ?>">
                    <?= ucfirst($p['status']) ?>
                </td>
                <td>R$ <?= number_format($p['total'], 2, ',', '.') ?></td>
                <td class="acoes">
                    <a href="detalhes_pedido_cliente.php?id=<?= $p['id'] ?>">
                        Ver detalhes
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p class="vazio">Você ainda não fez nenhum pedido.</p>
    <?php endif; ?>

</div>

<?php require_once 'includes/rodape.php'; ?>
