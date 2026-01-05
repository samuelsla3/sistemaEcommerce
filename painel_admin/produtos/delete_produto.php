<?php
require_once '../../includes/global.php';

/* 🔒 Evita cache */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header("Location: listar_produtos.php");
    exit;
}

/* 1. Imagens do produto */
$resImgs = $mysqli->query("SELECT arquivo FROM produto_imagens WHERE produto_id = $id");
while ($img = $resImgs->fetch_assoc()) {
    $path = "../../assets/imagens/" . $img['arquivo'];
    if (is_file($path)) unlink($path);
}
$mysqli->query("DELETE FROM produto_imagens WHERE produto_id = $id");

/* 2. Imagens das variantes */
$resVars = $mysqli->query("SELECT imagem FROM produto_variantes WHERE produto_id = $id");
while ($var = $resVars->fetch_assoc()) {
    if (!empty($var['imagem'])) {
        foreach (explode(',', $var['imagem']) as $imgVar) {
            $pathVar = "../../assets/imagens/variantes/" . $imgVar;
            if (is_file($pathVar)) unlink($pathVar);
        }
    }
}

/* 3. INATIVA VARIANTES */
$mysqli->query("
    UPDATE produto_variantes 
    SET ativo = 0 
    WHERE produto_id = $id
");

/* 4. INATIVA PREÇOS */
$mysqli->query("
    UPDATE precos 
    SET ativo = 0 
    WHERE produto_id = $id
");

/* 5. INATIVA PRODUTO */
$mysqli->query("
    UPDATE produtos 
    SET ativo = 0 
    WHERE id = $id
");

/* 🔴 REDIRECT */
header("Location: listar_produtos.php?deleted=1");
exit;
