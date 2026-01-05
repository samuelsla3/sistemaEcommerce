<?php
require_once __DIR__ . '/cabecalho_cliente.php';
require_once __DIR__ . '/includes/global.php';

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

/* AÇÕES DO CARRINHO */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    /* ADICIONAR */
    if ($acao === 'add') {
        $vid = (int)($_POST['variante_id'] ?? 0);
        $qtd = max(1, (int)($_POST['qtd'] ?? 1));

        if ($vid > 0) {
            $r = $mysqli->query("SELECT quantidade FROM produto_variantes WHERE id = $vid");
            $estoque = ($r && $r->num_rows) ? (int)$r->fetch_assoc()['quantidade'] : 0;

            $atual = $_SESSION['carrinho'][$vid] ?? 0;

            if ($atual + $qtd <= $estoque) {
                $_SESSION['carrinho'][$vid] = $atual + $qtd;
            }
        }
    }

    /* ATUALIZAR */
    if ($acao === 'atualizar' && isset($_POST['qtd'])) {
        foreach ($_POST['qtd'] as $vid => $novaQtd) {
            $vid = (int)$vid;
            $nova = max(1, (int)$novaQtd);

            $r = $mysqli->query("SELECT quantidade FROM produto_variantes WHERE id = $vid");
            $estoque = ($r && $r->num_rows) ? (int)$r->fetch_assoc()['quantidade'] : 0;

            $_SESSION['carrinho'][$vid] = min($nova, $estoque);
        }
    }

    /* REMOVER */
    if ($acao === 'remover' && isset($_POST['variante_id'])) {
        unset($_SESSION['carrinho'][(int)$_POST['variante_id']]);
    }
}


/* ITENS */
$itens = [];
$total = 0;

if (!empty($_SESSION['carrinho'])) {
    $ids = implode(',', array_keys($_SESSION['carrinho']));

    $sql = "
        SELECT pv.*, p.nome, p.imagem, pr.valor AS preco_produto
        FROM produto_variantes pv
        JOIN produtos p ON p.id = pv.produto_id
        LEFT JOIN precos pr ON pr.produto_id = p.id AND pr.ativo = 1
        WHERE pv.id IN ($ids)
    ";
    $res = $mysqli->query($sql);

    while ($row = $res->fetch_assoc()) {
        $qtd = $_SESSION['carrinho'][$row['id']];
        $preco = $row['preco'] ?? $row['preco_produto'];
        $subtotal = $preco * $qtd;
        $total += $subtotal;

        $itens[] = [
            'id' => $row['id'],
            'nome' => $row['nome'],
            'imagem' => $row['imagem'],
            'cor' => $row['cor'],
            'tamanho' => $row['tamanho'],
            'qtd' => $qtd,
            'preco' => $preco,
            'subtotal' => $subtotal
        ];
    }
}
?>

<style>
.carrinho-container {
    max-width: 1000px;
    margin: 30px auto;
    background: #fff;
    padding: 22px;
    border-radius: 14px;
    box-shadow: 0 4px 18px rgba(0,0,0,.06);
}

.carrinho-container h2 {
    margin-bottom: 20px;
}

.tabela-carrinho {
    width: 100%;
    border-collapse: collapse;
}

.tabela-carrinho th {
    background: #f5f7f7;
    color: #0b837a;
    text-align: left;
    padding: 12px;
    font-size: 14px;
}

.tabela-carrinho td {
    padding: 12px;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}

.tabela-carrinho input[type="number"] {
    width: 70px;
    padding: 6px;
}

.btn {
    padding: 8px 14px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-weight: bold;
}

.btn-remover {
    background: #e74c3c;
    color: #fff;
}

.btn-atualizar {
    background: #777;
    color: #fff;
}

.btn-finalizar {
    background: #0b837a;
    color: #fff;
    font-size: 16px;
    padding: 12px 22px;
}

.total-box {
    text-align: right;
    margin-top: 20px;
    font-size: 18px;
}

.acoes-carrinho {
    display: flex;
    justify-content: space-between;
    margin-top: 25px;
    flex-wrap: wrap;
    gap: 10px;
}

@media (max-width: 700px) {
    .tabela-carrinho th,
    .tabela-carrinho td {
        font-size: 13px;
    }
}
</style>

<div class="carrinho-container">

<h2>Seu Carrinho</h2>

<?php if (!$itens): ?>
    <p>Seu carrinho está vazio. <br><br></p>
    <a href="index.php">← Voltar à loja</a>

<?php else: ?>

<form method="post">
<input type="hidden" name="acao" value="atualizar">
<input type="hidden" name="variante_id">

<table class="tabela-carrinho">
<tr>
    <th>Produto</th>
    <th>Variante</th>
    <th>Preço</th>
    <th>Qtd</th>
    <th>Subtotal</th>
    <th></th>
</tr>

<?php foreach ($itens as $i): ?>
<tr>
    <td><?= htmlspecialchars($i['nome']) ?></td>
    <td><?= htmlspecialchars($i['cor']) ?> / <?= htmlspecialchars($i['tamanho']) ?></td>
    <td>R$ <?= number_format($i['preco'],2,',','.') ?></td>
    <td>
        <input type="number"
               name="qtd[<?= $i['id'] ?>]"
               value="<?= $i['qtd'] ?>"
               min="1">
    </td>
    <td>R$ <?= number_format($i['subtotal'],2,',','.') ?></td>
    <td>
        <button
            type="submit"
            name="acao"
            value="remover"
            formaction="carrinho.php"
            class="btn btn-remover"
            onclick="this.form.variante_id.value='<?= $i['id'] ?>'">
            ✕
        </button>
    </td>
</tr>
<?php endforeach; ?>
</table>

<div class="total-box">
    <strong>Total: R$ <?= number_format($total,2,',','.') ?></strong>
</div>

<div class="acoes-carrinho">
    <button type="submit" class="btn btn-atualizar">
        Atualizar Quantidades
    </button>

    <button
        type="submit"
        class="btn btn-finalizar"
        formaction="checkout.php"
        formmethod="post">
        Finalizar Compra
    </button>
</div>

</form>

<?php endif; ?>

</div>


<?php require_once 'includes/rodape.php'; ?>
