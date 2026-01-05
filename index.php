<?php
require_once __DIR__ . '/includes/global.php';
require_once __DIR__ . '/cabecalho_cliente.php';

/* ==========================
   BUSCA IDS DAS CATEGORIAS
========================== */
$catsMap = [];
$catsQuery = $mysqli->query("
    SELECT id, nome 
    FROM categorias 
    WHERE ativa = 1
      AND nome IN ('Chinelos','Tênis','Botas','Chuteiras','Chinelos Slide')
");

while ($c = $catsQuery->fetch_assoc()) {
    $catsMap[$c['nome']] = (int)$c['id'];
}

/* ==========================
   MAIS VENDIDOS (GERAL)
   (imagem da VARIANTE ativa)
========================== */
$sql = "
SELECT 
    p.id,
    p.nome,
    p.marca,
    COALESCE(
        (
            SELECT pv.imagem
            FROM produto_variantes pv
            WHERE pv.produto_id = p.id
              AND pv.ativo = 1
              AND pv.imagem IS NOT NULL
            LIMIT 1
        ),
        (
            SELECT pi.imagem
            FROM produto_imagens pi
            WHERE pi.produto_id = p.id
            LIMIT 1
        )
    ) AS imagem,
    pr.valor
FROM produtos p
LEFT JOIN precos pr 
    ON pr.produto_id = p.id AND pr.ativo = 1
WHERE p.ativo = 1
ORDER BY p.id ASC
LIMIT 5
";
$result = $mysqli->query($sql);

/* ==========================
   FUNÇÃO POR CATEGORIA
========================== */
function produtosCategoria($mysqli, $categoria_id) {

    $categoria_id = (int)$categoria_id;

    $sql = "
    SELECT 
        p.id,
        p.nome,
        p.marca,
        COALESCE(
            (
                SELECT pv.imagem
                FROM produto_variantes pv
                WHERE pv.produto_id = p.id
                  AND pv.ativo = 1
                  AND pv.imagem IS NOT NULL
                LIMIT 1
            ),
            (
                SELECT pi.imagem
                FROM produto_imagens pi
                WHERE pi.produto_id = p.id
                LIMIT 1
            )
        ) AS imagem,
        pr.valor
    FROM produtos p
    LEFT JOIN precos pr 
        ON pr.produto_id = p.id AND pr.ativo = 1
    WHERE p.ativo = 1
      AND p.categoria_id = $categoria_id
    ORDER BY p.id ASC
LIMIT 5
    ";

    return $mysqli->query($sql);
}
?>

<style>
.produto img {
    width: 100%;
    height: 220px;
    object-fit: contain;
    background: #f5f5f5;
}
</style>

<!-- =========================== -->
<!--     ÁREA DO BANNER SLIDE    -->
<!-- =========================== -->
<div id="slider" class="banner-principal">
    <button class="slide-btn prev">‹</button>
    <div class="slides">
        <div class="slide"><img src="assets/imagens/banner1.png"></div>
        <div class="slide"><img src="assets/imagens/banner2.png"></div>
    </div>
    <button class="slide-btn next">›</button>
</div>

<div class="barra-separador"></div>

<!-- =========================== -->
<!--      TRÊS ICONES INFO       -->
<!-- =========================== -->
<div class="info_icones">
  <div class="barra-top">
      <div class="barra_seguranca">
          <img src="assets/imagens/icones/iconcaminhao.png" class="icone_barra">
          <div><p class="titulo">ENTREGAMOS PARA</p><p class="sub">TODO O BRASIL</p></div>
      </div>
      <div class="barra_seguranca">
          <img src="assets/imagens/icones/iconcartao.png" class="icone_barra">
          <div><p class="titulo">PARCELE EM ATÉ 6X</p><p class="sub">SEM JUROS</p></div>
      </div>
      <div class="barra_seguranca">
          <img src="assets/imagens/icones/iconcadeado.png" class="icone_barra">
          <div><p class="titulo">LOJA</p><p class="sub">100% SEGURA</p></div>
      </div>
  </div>
</div>

<!-- =========================== -->
<!--        MAIS VENDIDOS        -->
<!-- =========================== -->
<section class="produtos-section">
    <div class="titulo-wrapper">
        <h2 class="titulo-sessao">MAIS VENDIDOS</h2>
    </div>
    <div class="grade-produtos">
        <?php while ($p = $result->fetch_assoc()): ?>
            <div class="produto">
                <img src="assets/imagens/<?= $p['imagem'] ? 'variantes/' . htmlspecialchars($p['imagem']) : 'sem-foto.png' ?>">
                <h3><?= htmlspecialchars($p['nome']) ?></h3>
                <p><?= htmlspecialchars($p['marca']) ?></p>
                <p><strong>R$ <?= number_format($p['valor'],2,',','.') ?></strong></p>
                <a href="produto_detalhe.php?id=<?= $p['id'] ?>" class="btn-detalhes">Ver detalhes</a>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<?php
$ordemCategorias = ['Chinelos Slide','Tênis','Botas','Chuteiras'];

foreach ($ordemCategorias as $nomeCat):
    if (!isset($catsMap[$nomeCat])) continue;
    $prodCat = produtosCategoria($mysqli, $catsMap[$nomeCat]);
?>
<section class="produtos-section">
    <div class="titulo-wrapper">
        <h2 class="titulo-sessao"><?= strtoupper($nomeCat) ?></h2>
    </div>
    <div class="grade-produtos">
        <?php if ($prodCat->num_rows > 0): ?>
            <?php while ($p = $prodCat->fetch_assoc()): ?>
                <div class="produto">
                    <img src="assets/imagens/<?= $p['imagem'] ? 'variantes/' . htmlspecialchars($p['imagem']) : 'sem-foto.png' ?>">
                    <h3><?= htmlspecialchars($p['nome']) ?></h3>
                    <p><?= htmlspecialchars($p['marca']) ?></p>
                    <p><strong>R$ <?= number_format($p['valor'],2,',','.') ?></strong></p>
                    <a href="produto_detalhe.php?id=<?= $p['id'] ?>" class="btn-detalhes">Ver detalhes</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Nenhum produto encontrado.</p>
        <?php endif; ?>
    </div>
</section>
<?php endforeach; ?>

<div class="barra-separador"></div>

<?php require_once 'includes/rodape.php'; ?>
