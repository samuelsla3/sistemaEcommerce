<?php
require_once '../../includes/global.php';
require_once '../../includes/cabecalho.php';

$cliente_id = intval($_GET['id']);

$cli = $mysqli->query("SELECT nome FROM clientes WHERE id = $cliente_id")->fetch_assoc();
$enderecos = $mysqli->query("SELECT * FROM enderecos WHERE cliente_id = $cliente_id");
?>

<style>
    .conteudo {
        max-width: 950px;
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

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 25px;
    }

    table th {
        background: #0b837a;
        color: #fff;
        padding: 14px 12px;
        text-align: left;
        font-size: 15px;
    }

    table td {
        padding: 14px 12px;
        border-bottom: 1px solid #ddd;
        font-size: 15px;
    }

    tr:hover {
        background: #f2f2f2;
    }

    .voltar {
        display: inline-block;
        margin-top: 20px;
        background: #0b837a;
        color: #fff;
        padding: 10px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.2s;
    }

    .voltar:hover {
        background: #096c64;
    }
</style>

<div class="conteudo">

    <h2>Endereços de <?= htmlspecialchars($cli['nome']) ?></h2>

    <table>
        <tr>
            <th>Tipo</th>
            <th>Logradouro</th>
            <th>Número</th>
            <th>Bairro</th>
            <th>Cidade</th>
            <th>Estado</th>
            <th>CEP</th>
            <th>Principal</th>
        </tr>

        <?php while ($e = $enderecos->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($e['tipo']) ?></td>
            <td><?= htmlspecialchars($e['logradouro']) ?></td>
            <td><?= htmlspecialchars($e['numero']) ?></td>
            <td><?= htmlspecialchars($e['bairro']) ?></td>
            <td><?= htmlspecialchars($e['cidade']) ?></td>
            <td><?= htmlspecialchars($e['estado']) ?></td>
            <td><?= htmlspecialchars($e['cep']) ?></td>
            <td><?= $e['principal'] ? 'Sim' : 'Não' ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <a class="voltar" href="listar_clientes.php">← Voltar</a>

</div>

<?php require_once '../rodapeadmin.php'; ?>