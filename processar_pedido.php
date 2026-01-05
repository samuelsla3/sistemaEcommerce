<?php
require_once __DIR__ . '/includes/global.php';
protegerCliente();

if (empty($_SESSION['carrinho'])) {
    redirecionar('carrinho.php');
}

$cliente_id = $_SESSION['cliente_id'];
$subtotal = 0;

// calcula subtotal
$ids = implode(',', array_map('intval', array_keys($_SESSION['carrinho'])));

$sql = "
SELECT pv.id, pv.produto_id, pv.tamanho, pr.valor AS preco
FROM produto_variantes pv
JOIN produtos p ON pv.produto_id = p.id
LEFT JOIN precos pr ON pr.produto_id = p.id AND pr.ativo = 1
WHERE pv.id IN ($ids)
";
$res = $mysqli->query($sql);

$itens = [];
while ($row = $res->fetch_assoc()) {
    $qtd = $_SESSION['carrinho'][$row['id']];
    $valor = floatval($row['preco']);
    $subtotal += $valor * $qtd;

    $itens[] = [
        'produto_id' => $row['produto_id'],
        'variante_id' => $row['id'],
        'tamanho' => $row['tamanho'],
        'qtd' => $qtd,
        'valor' => $valor
    ];
}

// insere pedido
$mysqli->query("
INSERT INTO pedidos (cliente_id, subtotal, total)
VALUES ($cliente_id, $subtotal, $subtotal)
");

$pedido_id = $mysqli->insert_id;

// insere itens
foreach ($itens as $i) {
    $mysqli->query("
    INSERT INTO itens_pedido 
    (pedido_id, produto_id, produto_variante_id, tamanho, quantidade, preco_unitario)
    VALUES (
        $pedido_id,
        {$i['produto_id']},
        {$i['variante_id']},
        '{$i['tamanho']}',
        {$i['qtd']},
        {$i['valor']}
    )
    ");
}

// limpa carrinho
unset($_SESSION['carrinho']);

// redireciona para sucesso
redirecionar("sucesso.php?pedido=$pedido_id");
