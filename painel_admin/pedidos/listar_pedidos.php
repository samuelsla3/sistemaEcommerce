<?php
require_once '../../includes/global.php';
require_once '../../includes/autenticacao.php';

if ($_SESSION['usuario_perfil'] !== 'admin') {
    redirecionar('../dashboard.php');
}

$sql = "
    SELECT p.id, c.nome AS cliente, p.data_pedido, p.status, p.total
    FROM pedidos p
    JOIN clientes c ON p.cliente_id = c.id
    ORDER BY p.data_pedido DESC
";
$res = $mysqli->query($sql);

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

    .acoes a {
        padding: 6px 12px;
        border-radius: 5px;
        color: #fff;
        font-size: 14px;
        text-decoration: none;
        margin-right: 5px;
        transition: 0.2s;
    }

    .ver {
        background: #0b837a;
    }
    .ver:hover {
        background: #096c64;
    }

    .edit {
        background: #007bff;
    }
    .edit:hover {
        background: #0056c7;
    }
</style>

<div class="conteudo">

    <h2>Pedidos Realizados</h2>

    <a class="btn-voltar" href="../dashboard.php">← Voltar ao Painel</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Data</th>
            <th>Status</th>
            <th>Total</th>
            <th>Ações</th>
        </tr>

        <?php while ($pedido = $res->fetch_assoc()): ?>
        <tr>
            <td><?= $pedido['id'] ?></td>
            <td><?= htmlspecialchars($pedido['cliente']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($pedido['data_pedido'])) ?></td>
            <td><?= ucfirst($pedido['status']) ?></td>
            <td><strong>R$ <?= number_format($pedido['total'], 2, ',', '.') ?></strong></td>

            <td class="acoes">
                <a class="ver" href="detalhes_pedido.php?id=<?= $pedido['id'] ?>">Ver</a>
                <a class="edit" href="editar_status.php?id=<?= $pedido['id'] ?>">Alterar Status</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>

<?php require_once '../rodapeadmin.php'; ?>
