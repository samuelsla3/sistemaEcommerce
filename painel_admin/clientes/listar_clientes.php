<?php require_once '../../includes/cabecalho.php'; ?>
<?php require_once '../../includes/global.php'; ?>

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

    .ver {
        background: #0b837a;
    }
    .ver:hover {
        background: #096c64;
    }

    .delete {
        background: #dc3545;
    }
    .delete:hover {
        background: #b52a37;
    }

    .btn{
        margin-top: 20px;
        background: #0b837a;
        border: none;
        padding: 12px 20px;
        color: #fff;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        transition: 0.2s;
    }

</style>

<div class="conteudo">

    <h2>Clientes Cadastrados</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Cadastrado em</th>
            <th>Ações</th>
        </tr>

        <?php
        $sql = "SELECT id, nome, email, telefone, criado_em FROM clientes ORDER BY criado_em DESC";
        $result = $mysqli->query($sql);

        if ($result->num_rows > 0):
            while ($c = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= htmlspecialchars($c['nome']) ?></td>
            <td><?= htmlspecialchars($c['email']) ?></td>
            <td><?= htmlspecialchars($c['telefone']) ?></td>
            <td><?= $c['criado_em'] ?></td>

            <td class="acoes">
                <a class="ver" href="enderecos_cliente.php?id=<?= $c['id'] ?>">Endereços</a>
<br> <br>
                <a class="delete" 
                   href="excluir_cliente.php?id=<?= $c['id'] ?>"
                   onclick="return confirm('Tem certeza que deseja excluir este cliente?\nEsta ação não pode ser desfeita!');">
                   Excluir
                </a>
            </td>
        </tr>
        <?php
            endwhile;
        else:
        ?>
            <tr><td colspan="6">Nenhum cliente cadastrado.</td></tr>
        <?php endif; ?>
        <a class="btn" href="../dashboard.php">Voltar</a>
    </table>

</div>

<?php require_once '../rodapeadmin.php'; ?>
