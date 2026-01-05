<?php
require_once '../includes/global.php';
require_once '../includes/autenticacao.php';

if ($_SESSION['usuario_perfil'] !== 'admin') {
    redirecionar('dashboard.php');
}
?>

<?php require_once '../includes/cabecalho.php'; ?>

<style>
    .conteudo {
        max-width: 950px;
        margin: 40px auto;
        background: #fff;
        padding: 30px;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.12);
        font-family: Arial, sans-serif;
    }

    h2 {
        text-align: center;
        margin-bottom: 10px;
        font-size: 28px;
        color: #0b837a;
        font-weight: bold;
    }

    .voltar {
        display: inline-block;
        margin-bottom: 20px;
        color: #0b837a;
        font-weight: bold;
        text-decoration: none;
    }

    .voltar:hover {
        text-decoration: underline;
    }

    hr {
        margin: 20px 0;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-top: 25px;
    }

    .card {
        background: #f9f9f9;
        border-left: 6px solid #0b837a;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        transition: 0.2s;
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }

    .card h3 {
        font-size: 16px;
        margin-bottom: 8px;
        color: #333;
    }

    .card p {
        font-size: 15px;
        color: #555;
        margin: 0;
    }

    .valor {
        margin-top: 6px;
        font-size: 17px;
        font-weight: bold;
        color: #0b837a;
    }
</style>

<div class="conteudo">

    <h2>Relatórios de Vendas</h2>
    <a href="dashboard.php" class="voltar">← Voltar ao Painel</a>
    <hr>

    <?php
    // Cliente que mais fez pedidos
    $sqlCliente = "
        SELECT c.nome, COUNT(p.id) AS total_pedidos
        FROM pedidos p
        JOIN clientes c ON c.id = p.cliente_id
        GROUP BY c.id
        ORDER BY total_pedidos DESC
        LIMIT 1
    ";
    $clienteTop = $mysqli->query($sqlCliente)->fetch_assoc();

    // Produto mais pedido
    $sqlMaisPedido = "
        SELECT pr.nome, SUM(i.quantidade) AS total_vendido
        FROM itens_pedido i
        JOIN produtos pr ON pr.id = i.produto_id
        JOIN pedidos p ON p.id = i.pedido_id
        WHERE p.status IN ('pendente','confirmado','enviado','entregue')
        GROUP BY pr.id
        ORDER BY total_vendido DESC
        LIMIT 1
    ";
    $produtoMaisPedido = $mysqli->query($sqlMaisPedido)->fetch_assoc();

    // Produto maior estoque
    $sqlMaiorEstoque = "
        SELECT pr.nome, SUM(v.quantidade) AS estoque_total
        FROM produto_variantes v
        JOIN produtos pr ON pr.id = v.produto_id
        GROUP BY pr.id
        ORDER BY estoque_total DESC
        LIMIT 1
    ";
    $maiorEstoque = $mysqli->query($sqlMaiorEstoque)->fetch_assoc();

    // Produto menor estoque
    $sqlMenorEstoque = "
        SELECT pr.nome, SUM(v.quantidade) AS estoque_total
        FROM produto_variantes v
        JOIN produtos pr ON pr.id = v.produto_id
        GROUP BY pr.id
        ORDER BY estoque_total ASC
        LIMIT 1
    ";
    $menorEstoque = $mysqli->query($sqlMenorEstoque)->fetch_assoc();
    ?>

    <div class="cards">

        <div class="card">
            <h3>Cliente com mais pedidos<br><br></h3>
            <p class="valor">
                <?= $clienteTop
                    ? htmlspecialchars($clienteTop['nome']) . " ({$clienteTop['total_pedidos']} pedidos)"
                    : 'Nenhum dado' ?>
            </p>
        </div>

        <div class="card">
            <h3>Produto mais pedido<br><br></h3>
            <p class="valor">
                <?= $produtoMaisPedido
                    ? htmlspecialchars($produtoMaisPedido['nome']) . " ({$produtoMaisPedido['total_vendido']} unidades)"
                    : 'Nenhum dado' ?>
            </p>
        </div>

        <div class="card">
            <h3>Maior estoque<br><br></h3>
            <p class="valor">
                <?= $maiorEstoque
                    ? htmlspecialchars($maiorEstoque['nome']) . " ({$maiorEstoque['estoque_total']} unidades)"
                    : 'Nenhum dado' ?>
            </p>
        </div>

        <div class="card">
            <h3>Menor estoque<br><br></h3>
            <p class="valor">
                <?= $menorEstoque
                    ? htmlspecialchars($menorEstoque['nome']) . " ({$menorEstoque['estoque_total']} unidades)"
                    : 'Nenhum dado' ?>
            </p>
        </div>

    </div>

</div>

<?php require_once 'rodapeadmin.php'; ?>
