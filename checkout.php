<?php
require_once __DIR__ . '/includes/global.php';
protegerCliente();

// carrinho vazio? volta
if (empty($_SESSION['carrinho'])) {
    redirecionar('carrinho.php');
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Checkout</title>
<link rel="stylesheet" href="assets/estilos.css">
<style>
/* CONTAINER PRINCIPAL */
.container.checkout {
    max-width: 900px;
    margin: 40px auto;
    background: #fff;
    padding: 28px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.12);
    font-family: Arial, sans-serif;
}

/* TÍTULO */
.container.checkout h2 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 28px;
    color: #333;
}

/* FORM */
.checkout-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

/* BOX PADRÃO */
.checkout-box {
    background: #f8fafa;
    border-radius: 10px;
    padding: 20px;
    border-left: 4px solid #0b837a;
}

/* TÍTULOS DOS BOX */
.checkout-box h3,
.checkout-box h4 {
    margin-bottom: 12px;
    color: #0b837a;
}

/* RESUMO */
.checkout-box.resumo .total {
    font-size: 18px;
    margin-top: 10px;
}

/* RADIO */
.radio {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 10px;
    font-size: 16px;
    cursor: pointer;
}

/* INPUTS */
.checkout-box label {
    display: block;
    margin-top: 12px;
    font-weight: bold;
    font-size: 14px;
}

.checkout-box input,
.checkout-box select {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 15px;
}

/* LINHA (VALIDADE + CVV) */
.linha {
    display: flex;
    gap: 15px;
}

.linha div {
    flex: 1;
}

/* QR CODE */
.qr-box {
    margin-top: 15px;
    text-align: center;
}

.qr-box img {
    max-width: 200px;
    border-radius: 8px;
    box-shadow: 0 0 6px rgba(0,0,0,0.15);
}

/* BOTÃO FINALIZAR */
.btn-finalizar {
    margin-top: 10px;
    background: #0b837a;
    color: #fff;
    border: none;
    padding: 14px;
    font-size: 17px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.2s;
}

.btn-finalizar:hover {
    background: #096c64;
}

/* RESPONSIVO */
@media (max-width: 700px) {
    .linha {
        flex-direction: column;
    }
}
</style>

</head>
<script>
function togglePagamento() {
    const pix = document.getElementById('pixBox');
    const cartao = document.getElementById('cartaoBox');
    const metodo = document.querySelector('input[name="pagamento"]:checked').value;

    pix.style.display = metodo === 'pix' ? 'block' : 'none';
    cartao.style.display = metodo === 'cartao' ? 'block' : 'none';
}
</script>

<body>

<div class="container checkout">

<h2>💳 Finalizar Compra</h2>

<?php
// calcular total
$total = 0;

if (!empty($_SESSION['carrinho'])) {
    $ids = implode(',', array_keys($_SESSION['carrinho']));
    $sql = "
        SELECT pv.id, pr.valor
        FROM produto_variantes pv
        JOIN produtos p ON p.id = pv.produto_id
        LEFT JOIN precos pr ON pr.produto_id = p.id AND pr.ativo = 1
        WHERE pv.id IN ($ids)
    ";
    $res = $mysqli->query($sql);
    while ($r = $res->fetch_assoc()) {
        $qtd = $_SESSION['carrinho'][$r['id']];
        $total += $r['valor'] * $qtd;
    }
}
?>

<form action="processar_pedido.php" method="post" class="checkout-form">

    <!-- RESUMO -->
    <div class="checkout-box resumo">
        <h3>Resumo do Pedido</h3>
        <p class="total">
            Total: <strong>R$ <?= number_format($total,2,',','.') ?></strong>
        </p>
    </div>

    <!-- PAGAMENTO -->
    <div class="checkout-box">
        <h3>Forma de Pagamento</h3>

        <label class="radio">
            <input type="radio" name="pagamento" value="pix" checked onclick="togglePagamento()">
            PIX
        </label>

        <label class="radio">
            <input type="radio" name="pagamento" value="cartao" onclick="togglePagamento()">
            Cartão de Crédito
        </label>
    </div>

    <!-- PIX -->
    <div class="checkout-box pagamento-box" id="pixBox">
        <h4>Pagamento via PIX</h4>
        <p>Escaneie o QR Code para pagar</p>

        <div class="qr-box">
            <img src="assets/imagens/qrcode_pix.png" alt="QR Code PIX">
        </div>
    </div>

    <!-- CARTÃO -->
    <div class="checkout-box pagamento-box" id="cartaoBox" style="display:none">

        <h4>Dados do Cartão</h4>

        <label>Nome no cartão</label>
        <input type="text" name="cartao_nome" placeholder="Nome impresso no cartão">

        <label>Número do cartão</label>
        <input type="text" name="cartao_numero" placeholder="0000 0000 0000 0000">

        <div class="linha">
            <div>
                <label>Validade</label>
                <input type="text" name="cartao_validade" placeholder="MM/AA">
            </div>

            <div>
                <label>CVV</label>
                <input type="text" name="cartao_cvv" placeholder="123">
            </div>
        </div>

        <label>Parcelamento</label>
        <select name="parcelas">
            <option value="1">À vista — R$ <?= number_format($total,2,',','.') ?></option>
            <?php for ($i=2; $i<=12; $i++): ?>
                <option value="<?= $i ?>">
                    <?= $i ?>x de R$ <?= number_format($total/$i,2,',','.') ?>
                </option>
            <?php endfor; ?>
        </select>

    </div>

    <button type="submit" class="btn-finalizar">
        Confirmar Pedido
    </button>

</form>
</div>


<?php require_once 'includes/rodape.php'; ?>
</body>
</html>
