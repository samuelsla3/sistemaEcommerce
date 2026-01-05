<?php require_once '../../includes/cabecalho.php'; ?>
<?php require_once '../../includes/global.php'; ?>

<style>
    .conteudo {
        max-width: 900px;
        margin: 40px auto;
        padding: 20px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        font-family: Arial, sans-serif;
    }

    h2 {
        margin-bottom: 20px;
        text-align: center;
        font-size: 26px;
        color: #333;
    }

    .btn-novo {
        display: inline-block;
        padding: 10px 18px;
        background: #0b837a;
        color: #fff;
        text-decoration: none;
        border-radius: 6px;
        font-weight: bold;
        transition: 0.2s;
    }
    .btn-novo:hover {
        background: #022F33;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 25px;
    }

    th {
        background: #022F33;
        color: #fff;
        padding: 12px;
        font-size: 15px;
        text-align: left;
    }

    td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
    }

    tr:hover {
        background: #f5f5f5;
    }

    .acoes a {
        text-decoration: none;
        font-weight: bold;
        margin-right: 8px;
    }

    .acoes a.editar {
        color: #0b837a;
    }

    .acoes a.editar:hover {
        text-decoration: underline;
    }

    .acoes a.excluir {
        color: #dc3545;
    }

    .acoes a.excluir:hover {
        text-decoration: underline;
    }
</style>

<div class="conteudo">

    <h2>Lista de Categorias</h2>

    <a href="cadastro_categoria.php" class="btn-novo">+ Nova Categoria</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Categoria Pai</th>
            <th>Ativa</th>
            <th>Ações</th>
        </tr>

        <?php
        $sql = "SELECT c.id, c.nome, c.descricao, c.ativa, 
                        cp.nome AS categoria_pai 
                FROM categorias c 
                LEFT JOIN categorias cp ON c.categoria_pai_id = cp.id 
                ORDER BY c.nome";
        $result = $mysqli->query($sql);

        while ($cat = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $cat['id'] ?></td>
            <td><?= htmlspecialchars($cat['nome']) ?></td>
            <td><?= htmlspecialchars($cat['descricao']) ?></td>
            <td><?= $cat['categoria_pai'] ?? '-' ?></td>
            <td><?= $cat['ativa'] ? 'Sim' : 'Não' ?></td>
            <td class="acoes">
                <a class="editar" href="editar_categoria.php?id=<?= $cat['id'] ?>">Editar</a>
                <a class="excluir" href="delete_categoria.php?id=<?= $cat['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <br>
    <a href="../dashboard.php" class="btn-novo">Voltar</a>
</div>

<?php require_once '../rodapeadmin.php'; ?>
