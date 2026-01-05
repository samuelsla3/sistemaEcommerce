<?php 
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
require_once '../../includes/cabecalho.php';
require_once '../../includes/global.php'; 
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

    .btn-novo {
        display: inline-block;
        background: #0b837a;
        color: #fff;
        padding: 10px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.2s;
    }

    .btn-novo:hover {
        background: #096c64;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 25px;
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

    .acoes a {
        padding: 6px 12px;
        border-radius: 5px;
        color: #fff;
        font-size: 14px;
        text-decoration: none;
        margin-right: 5px;
        transition: 0.2s;
    }

    .edit {
        background: #0b837a;
    }
    .edit:hover {
        background: #0b837a;
    }

    .delete {
        background: #dc3545;
    }
    .delete:hover {
        background: #b52a37;
    }
</style>

<div class="conteudo">

    <h2>Lista de Produtos</h2>

    <a class="btn-novo" href="cadastro_produto.php">+ Novo Produto</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Marca</th>
            <th>Gênero</th>
            <th>Preço Atual</th>
            <th>Ações</th>
        </tr>

        <?php
        $sql = "SELECT p.id, p.nome, p.marca, p.genero, pr.valor 
                FROM produtos p
                LEFT JOIN precos pr ON pr.produto_id = p.id AND pr.ativo = 1
                ORDER BY p.nome";

        $result = $mysqli->query($sql);

        while ($p = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['nome']) ?></td>
            <td><?= htmlspecialchars($p['marca']) ?></td>
            <td><?= htmlspecialchars($p['genero']) ?></td>
            <td><?= formatarPreco($p['valor']) ?></td>

            <td class="acoes">
                <a class="edit" href="editar_produto.php?id=<?= $p['id'] ?>">Editar</a>
                <a class="delete"
   href="delete_produto.php?id=<?= $p['id'] ?>"
   onclick="return confirm('Tem certeza que deseja excluir este produto?')">
   Excluir
</a>

            </td>
        </tr>
        <?php endwhile; ?>

    </table>
    <br>
    <a class="btn-novo" href="../dashboard.php">Voltar</a>
</div>

<?php if (isset($_GET['deleted'])): ?>
<script>
alert('Produto excluído com sucesso!');
</script>
<?php endif; ?>

<?php require_once '../rodapeadmin.php'; ?>