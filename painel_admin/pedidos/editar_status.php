<?php
require_once '../../includes/global.php';
require_once '../../includes/autenticacao.php';

if ($_SESSION['usuario_perfil'] !== 'admin') {
    header('Location: ../dashboard.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    die("Pedido inválido!");
}

$sql = "SELECT id, status FROM pedidos WHERE id = $id";
$res = $mysqli->query($sql);
$pedido = $res->fetch_assoc();

if (!$pedido) {
    die("Pedido não encontrado!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novo_status = $mysqli->real_escape_string($_POST['status']);
    $mysqli->query("UPDATE pedidos SET status = '$novo_status' WHERE id = $id");

    // REDIRECT CORRETO (arquivos são irmãos)
    header('Location: listar_pedidos.php');
    exit;
}

require_once '../../includes/cabecalho.php';
?>

<style>
    .conteudo {
        max-width: 700px;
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
        font-size: 26px;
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

    label {
        font-size: 16px;
        font-weight: bold;
        color: #333;
    }

    select {
        width: 100%;
        padding: 12px;
        margin-top: 8px;
        border-radius: 8px;
        border: 1px solid #bbb;
        font-size: 16px;
    }

    button {
        background: #007bff;
        color: #fff;
        border: none;
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 17px;
        margin-top: 20px;
        cursor: pointer;
        transition: 0.2s;
        font-weight: bold;
    }

    button:hover {
        background: #0056c7;
    }
</style>

<div class="conteudo">

    <h2>Alterar Status do Pedido #<?= $pedido['id'] ?></h2>

    <a class="btn-voltar" href="listar_pedidos.php">← Voltar</a>

    <hr><br>

    <form method="post">
        <label for="status">Novo status:</label>
        <select name="status" id="status" required>
            <option value="pendente"   <?= $pedido['status'] === 'pendente'   ? 'selected' : '' ?>>Pendente</option>
            <option value="confirmado" <?= $pedido['status'] === 'confirmado' ? 'selected' : '' ?>>Confirmado</option>
            <option value="enviado"    <?= $pedido['status'] === 'enviado'    ? 'selected' : '' ?>>Enviado</option>
            <option value="entregue"   <?= $pedido['status'] === 'entregue'   ? 'selected' : '' ?>>Entregue</option>
            <option value="cancelado"  <?= $pedido['status'] === 'cancelado'  ? 'selected' : '' ?>>Cancelado</option>
        </select>

        <button type="submit">Salvar Alteração</button>
    </form>

</div>

<?php require_once '../rodapeadmin.php'; ?>
