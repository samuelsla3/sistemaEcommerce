<?php
require_once 'cabecalho_cliente.php';
require_once 'includes/global.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { echo "<p>Produto não encontrado.</p>"; exit; }

// produto + preco base
$sql = "
  SELECT p.*, pr.valor AS preco
  FROM produtos p
  LEFT JOIN precos pr ON pr.produto_id = p.id AND pr.ativo = 1
  WHERE p.id = $id
";
$res = $mysqli->query($sql);
$produto = $res->fetch_assoc();
if (!$produto) { echo "<p>Produto não encontrado.</p>"; exit; }

// buscar variantes
$varsRes = $mysqli->query("SELECT * FROM produto_variantes WHERE produto_id = $id ORDER BY cor, tamanho");

// agrupar variantes por cor
$variantes = [];
while ($v = $varsRes->fetch_assoc()) {

    if (!isset($variantes[$v['cor']])) {
        $variantes[$v['cor']] = [
            'imagem' => $v['imagem'], // UMA imagem por cor
            'itens' => []
        ];
    }

    $variantes[$v['cor']]['itens'][] = [
        'id' => (int)$v['id'],
        'tamanho' => $v['tamanho'],
        'quantidade' => (int)$v['quantidade'],
        'ativo' => isset($v['ativo']) ? (int)$v['ativo'] : 1
    ];
}

// imagens principais do produto
$imgsRes = $mysqli->query("SELECT imagem FROM produto_imagens WHERE produto_id = $id");
$imagens_produto = [];
while ($im = $imgsRes->fetch_assoc()) {
    $imagens_produto[] = $im['imagem'];
}

// cores CSS
$coresCSS = [
    'Black'=>'#000','White'=>'#fff','Red'=>'red','Blue'=>'blue','Green'=>'green',
    'Yellow'=>'yellow','Pink'=>'pink','Gray'=>'gray','Palha'=>'#f5deb3'
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($produto['nome']) ?> - Loja</title>
<link rel="stylesheet" href="assets/estilos.css">
<style>
.container { max-width:1000px; margin:30px auto; background:#fff; padding:22px; border-radius:12px;}
.produto { display:flex; gap:30px; flex-wrap:wrap;}
.produto-img { min-width:300px; max-width:420px;}
.produto-img img { width:100%; border-radius:8px; }
.thumb-list { display:flex; gap:8px; margin-top:8px; flex-wrap:wrap;}
.thumb-list img { width:70px; height:70px; object-fit:cover; border-radius:6px; cursor:pointer; border:1px solid #ddd;}
.thumb-variante {
    border: 2px solid #0b837a;
}
.swatch { display:inline-block; width:28px; height:28px; border-radius:50%; margin-right:8px; border:2px solid #fff; box-shadow:0 0 0 1px #ccc; cursor:pointer; }
.size-btn { padding:8px 12px; margin:6px; border-radius:6px; border:1px solid #ccc; cursor:pointer; background:#0b837a ; }
.size-btn.disabled { opacity:0.4; cursor:not-allowed; }
.add-cart { background:#0b837a; color:#fff; padding:10px 16px; border-radius:8px; border:none; font-weight:bold; cursor:pointer; }
.color-name { margin-left:6px; margin-right:12px; font-weight:bold; }
#cores {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 6px;
}

.linha-cor {
    display: flex;
    align-items: center;
    cursor: pointer;
}

.linha-cor:hover .swatch {
    box-shadow: 0 0 0 2px #0b837a;
}

.produto {
    display: grid;
    grid-template-columns: 1fr 1.2fr 1fr;
    gap: 30px;
    align-items: flex-start;
}

/* colunas */
.produto-col {
    background: #fff;
}

/* ESQUERDA */
.produto-col.imagens {
    max-width: 420px;
}

/* CENTRO */
.produto-col.info {
    padding: 10px 5px;
}

.preco {
    font-size: 22px;
    font-weight: bold;
    color: #0b837a;
    margin: 10px 0;
}

.descricao-produto {
    margin-top: 12px;
    line-height: 1.6;
}

/* DIREITA */
.produto-col.variantes {
    padding: 10px;
    border-left: 1px solid #eee;
}

/* RESPONSIVO */
@media (max-width: 900px) {
    .produto {
        grid-template-columns: 1fr;
    }

    .produto-col.variantes {
        border-left: none;
        border-top: 1px solid #eee;
        margin-top: 20px;
        padding-top: 20px;
    }
}

</style>
</head>
<body>

<div class="container">
<a href="index.php">← Voltar</a>

<div class="produto">

    <!-- COLUNA ESQUERDA: IMAGENS -->
    <div class="produto-col imagens">
        <div class="produto-img">
            <img id="mainImage" src="<?= $mainSrc ?>" alt="">

            <div class="thumb-list" id="thumbList">
                <?php foreach ($imagens_produto as $img): ?>
                    <img src="assets/imagens/<?= htmlspecialchars($img) ?>"
                         data-src="assets/imagens/<?= htmlspecialchars($img) ?>"
                         onclick="changeMain(this)">
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- COLUNA CENTRAL: INFO PRINCIPAL -->
    <div class="produto-col info">
        <h1><?= htmlspecialchars($produto['nome']) ?></h1>

        <p class="preco">
            R$ <?= number_format($produto['preco'],2,',','.') ?>
        </p>

        <p><strong>Marca:</strong> <?= htmlspecialchars($produto['marca']) ?></p>

        <div class="descricao-produto">
            <?= nl2br(htmlspecialchars($produto['descricao'] ?? '')) ?>
        </div>
    </div>

    <!-- COLUNA DIREITA: VARIAÇÕES -->
    <div class="produto-col variantes">

        <!-- CORES -->
        <label><strong>Cor:</strong></label>
        <div id="cores">
            <?php foreach ($variantes as $cor => $lista):
                $bg = $coresCSS[$cor] ?? '#ccc';
            ?>
                <div class="linha-cor" onclick="selectColor('<?= addslashes($cor) ?>')">
                    <span class="swatch" style="background:<?= $bg ?>;"></span>
                    <span class="color-name"><?= htmlspecialchars($cor) ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- TAMANHOS -->
        <div style="margin-top:12px;">
            <label><strong>Tamanho:</strong></label>
            <div id="tamanhosArea"></div>
        </div>

        <form method="post" action="carrinho.php" id="formAdd">
    <input type="hidden" name="acao" value="add">
    <input type="hidden" name="variante_id" id="variante_id" value="">

    <label><strong>Quantidade:</strong></label><br>
    <input type="number" name="qtd" value="1" min="1" style="width:80px;">

    <br><br>
    <button type="submit" class="add-cart">Adicionar ao carrinho</button>
</form>



    </div>

</div>


<script>
const variantes = <?= json_encode($variantes) ?>;

function changeMain(img){
    document.getElementById('mainImage').src = img.dataset.src;
}

function selectColor(cor){

    const area = document.getElementById('tamanhosArea');
    const thumbList = document.getElementById('thumbList');

    area.innerHTML = '';

    const grupo = variantes[cor];
    if (!grupo) return;

    const lista = grupo.itens;

    // 🔥 LIMPA miniaturas antigas da variante
    thumbList.querySelectorAll('.thumb-variante').forEach(el => el.remove());

    // 🔥 ADICIONA miniatura da imagem da cor
    if (grupo.imagem) {
        const img = document.createElement('img');
        img.src = 'assets/imagens/variantes/' + grupo.imagem;
        img.dataset.src = img.src;
        img.classList.add('thumb-variante');
        img.onclick = () => changeMain(img);
        thumbList.appendChild(img);

        // imagem principal vira a da cor
        document.getElementById('mainImage').src = img.src;
    }

    lista.forEach(v => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'size-btn';
        btn.textContent = v.tamanho + (v.quantidade <= 0 ? ' (Esgot.)' : '');

        if (v.quantidade <= 0 || !v.ativo) {
            btn.classList.add('disabled');
        }

        btn.onclick = () => {
            if (btn.classList.contains('disabled')) return;

            document.getElementById('variante_id').value = v.id;

            document.querySelectorAll('.size-btn').forEach(b=>{
                b.style.background='#fff';
                b.style.color='#000';
            });

            btn.style.background='#0b837a';
            btn.style.color='#fff';
        };

        area.appendChild(btn);
    });

    // seleciona primeira variante válida
    const first = lista.find(x => x.quantidade > 0 && x.ativo);
    if (first) {
        document.getElementById('variante_id').value = first.id;
    }
}

document.addEventListener('DOMContentLoaded', ()=>{
    const firstColor = Object.keys(variantes)[0];
    if (firstColor) selectColor(firstColor);
});
</script>
</div> <!-- FECHA .container -->

<?php require_once 'includes/rodape.php'; ?>
</body>
</html>
