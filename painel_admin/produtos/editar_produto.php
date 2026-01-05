<?php
require_once '../../includes/cabecalho.php';
require_once '../../includes/global.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) exit('ID inválido');

function gerarSKU($produto_id, $cor, $tamanho) {
    $c = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $cor), 0, 3));
    return "{$produto_id}-{$c}-{$tamanho}";
}

/* Verifica coluna imagem */
$has_variante_imagem = false;
$colCheck = $mysqli->query("SHOW COLUMNS FROM produto_variantes LIKE 'imagem'");
if ($colCheck && $colCheck->num_rows) $has_variante_imagem = true;

/* BUSCA PRODUTO */
$res = $mysqli->query("
    SELECT p.*, pr.valor AS preco
    FROM produtos p
    LEFT JOIN precos pr ON pr.produto_id=p.id AND pr.ativo=1
    WHERE p.id=$id
");
$produto = $res->fetch_assoc() or exit('Produto não encontrado');

/* BUSCA VARIANTES */
$qv = $mysqli->query("
    SELECT * FROM produto_variantes
    WHERE produto_id=$id
    ORDER BY cor, tamanho
");

$variantes_existentes = [];
while($v = $qv->fetch_assoc()){
    if (!isset($variantes_existentes[$v['cor']])) {
        $variantes_existentes[$v['cor']] = [
            'tamanhos' => [], 
            'ativo' => $v['ativo'], 
            'imagem' => $v['imagem']
        ];
    }
    $variantes_existentes[$v['cor']]['tamanhos'][(int)$v['tamanho']] = (int)$v['quantidade'];
}

/* SALVAR ALTERAÇÕES */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $mysqli->real_escape_string($_POST['nome']);
    $descricao = $mysqli->real_escape_string($_POST['descricao']);
    $marca = $mysqli->real_escape_string($_POST['marca']);
    $genero = $_POST['genero'];
    $categoria_id = (int)$_POST['categoria_id'];
    $preco = (float)$_POST['preco'];

    // Update Produto
    $mysqli->query("UPDATE produtos SET nome='$nome', descricao='$descricao', marca='$marca', genero='$genero', categoria_id=$categoria_id WHERE id=$id");

    // Update Preço
    $mysqli->query("UPDATE precos SET ativo=0 WHERE produto_id=$id");
    $mysqli->query("INSERT INTO precos (produto_id, valor, ativo) VALUES ($id, $preco, 1)");

    $coresAtivas = $_POST['cor_ativa'] ?? [];

    // Processar Variantes
    if (!empty($_POST['cor'])) {
        foreach($_POST['cor'] as $v => $cor) {
            $cor = $mysqli->real_escape_string($cor);
            $ativoCor = isset($coresAtivas[$v]) ? 1 : 0;
            
            // Lógica de Manutenção de Imagens da Variante
            $imagemFinal = $_POST['imagem_atual'][$v] ?? null; 

            if ($has_variante_imagem && !empty($_FILES['variante_img']['name'][$v][0])) {
                $savedVariantImgs = [];
                $pastaVar = "../../assets/imagens/variantes/";
                if (!is_dir($pastaVar)) mkdir($pastaVar, 0777, true);

                foreach ($_FILES['variante_img']['tmp_name'][$v] as $j => $tmpVar) {
                    if ($tmpVar && is_uploaded_file($tmpVar)) {
                        $ext = pathinfo($_FILES['variante_img']['name'][$v][$j], PATHINFO_EXTENSION);
                        $nomeVar = uniqid('v_') . '.' . $ext;
                        if (move_uploaded_file($tmpVar, $pastaVar . $nomeVar)) {
                            $savedVariantImgs[] = $nomeVar;
                        }
                    }
                }
                if (!empty($savedVariantImgs)) {
                    $imagemFinal = implode(',', $savedVariantImgs);
                }
            }

            if(!empty($_POST['qtd_tamanho'][$v])) {
                foreach($_POST['qtd_tamanho'][$v] as $tam => $qtd){
                    $qtd = (int)$qtd;
                    $sku = gerarSKU($id, $cor, $tam);
                    
                    $check = $mysqli->query("SELECT id FROM produto_variantes WHERE produto_id=$id AND cor='$cor' AND tamanho='$tam'");
                    
                    if ($check->num_rows > 0) {
                        $mysqli->query("UPDATE produto_variantes SET quantidade=$qtd, ativo=$ativoCor, imagem=".($imagemFinal?"'$imagemFinal'":"NULL")." WHERE produto_id=$id AND cor='$cor' AND tamanho='$tam'");
                    } else if ($qtd > 0) {
                        $mysqli->query("INSERT INTO produto_variantes (produto_id, cor, tamanho, quantidade, sku, ativo, imagem) VALUES ($id, '$cor', '$tam', $qtd, '$sku', $ativoCor, ".($imagemFinal?"'$imagemFinal'":"NULL").")");
                    }
                }
            }
        }
    }

    // Imagens Gerais do Produto
    if (!empty($_FILES['produto_imagens']['name'][0])) {
        $pastaProd = "../../assets/imagens/";
        foreach ($_FILES['produto_imagens']['tmp_name'] as $i => $tmp) {
            if ($tmp && validarImagem($tmp)) {
                $nomeP = uniqid('p_').'.'.pathinfo($_FILES['produto_imagens']['name'][$i], PATHINFO_EXTENSION);
                if (move_uploaded_file($tmp, $pastaProd.$nomeP)) {
                    $mysqli->query("INSERT INTO produto_imagens (produto_id, imagem) VALUES ($id, '$nomeP')");
                }
            }
        }
    }

    header("Location: listar_produtos.php");
    exit;
}
?>

<style>
.conteudo{max-width:900px;margin:40px auto;background:#fff;padding:25px;border-radius:12px;font-family:Arial;box-shadow: 0 4px 15px rgba(0,0,0,0.1);}
label{font-weight:bold;margin-top:12px;display:block}
input,select,textarea{width:100%;padding:10px;border-radius:6px;border:1px solid #ccc;margin-top:5px;}
.tamanhos-box{display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:10px;margin-top:10px}
.linha-tamanho{display:flex;align-items:center;gap:6px;background:#f9f9f9;padding:5px;border-radius:4px}
.variante{border:1px solid #ddd;padding:15px;border-radius:8px;margin-bottom:20px;background:#fff}
.btn{margin-top:15px;padding:12px 20px;background:#0b837a;color:#fff;border:none;border-radius:6px;cursor:pointer;font-weight:bold}
.preview-img{width:60px;height:60px;object-fit:cover;border-radius:4px;border:1px solid #ddd}
</style>

<div class="conteudo">
    <h2>Editar Produto</h2>
    <form method="POST" enctype="multipart/form-data" onsubmit="return prepararEnvio();">
        <label>Nome</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required>

        <label>Descrição</label>
        <textarea name="descricao" rows="4"><?= htmlspecialchars($produto['descricao']) ?></textarea>

        <div style="display:flex; gap:15px">
            <div style="flex:1">
                <label>Marca</label>
                <input type="text" name="marca" value="<?= htmlspecialchars($produto['marca']) ?>">
            </div>
            <div style="flex:1">
                <label>Preço</label>
                <input type="number" step="0.01" name="preco" value="<?= $produto['preco'] ?>" required>
            </div>
        </div>

        <div style="display:flex; gap:15px">
            <div style="flex:1">
                <label>Gênero</label>
                <select name="genero">
                    <?php foreach(['Masculino','Feminino','Infantil','Unissex'] as $g): ?>
                    <option <?= $produto['genero']==$g?'selected':'' ?>><?= $g ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="flex:1">
                <label>Categoria</label>
                <select name="categoria_id">
                    <?php
                    $c=$mysqli->query("SELECT id,nome FROM categorias WHERE ativa=1");
                    while($cat=$c->fetch_assoc()): ?>
                        <option value="<?= $cat['id'] ?>" <?= $produto['categoria_id']==$cat['id']?'selected':'' ?>><?= $cat['nome'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <hr><h3>Variantes (Cores e Estoque)</h3>
        <div id="variantes">
            <?php $i=0; foreach($variantes_existentes as $cor_nome => $dados): ?>
            <div class="variante">
                <label>Cor</label>
                <input type="text" name="cor[]" value="<?= htmlspecialchars($cor_nome) ?>">
                <input type="hidden" name="imagem_atual[<?= $i ?>]" value="<?= htmlspecialchars($dados['imagem'] ?? '') ?>">

                <label style="margin-top:6px;">
                    <input type="checkbox" name="cor_ativa[<?= $i ?>]" value="1" <?= $dados['ativo'] ? 'checked' : '' ?> onchange="atualizarTotais()"> Cor ativa
                </label>

                <div class="tamanhos-box">
                    <?php for($t=33;$t<=45;$t++): $q=$dados['tamanhos'][$t]??0; ?>
                    <div class="linha-tamanho">
                        <label><input type="checkbox" <?= $q>0?'checked':'' ?> onchange="atualizarTotais()"> <?= $t ?></label>
                        <input type="number" value="<?= $q ?>" min="0" oninput="atualizarTotais()">
                    </div>
                    <?php endfor; ?>
                </div>

                <label>Imagens da Variante (Novas imagens substituem as atuais)</label>
                <input type="file" class="img-variante" name="variante_img[<?= $i ?>][]" multiple accept="image/*">

                <?php if (!empty($dados['imagem'])): ?>
                    <div style="margin-top:8px; display:flex; gap:5px;">
                        <?php foreach(explode(',', $dados['imagem']) as $im): ?>
                            <img src="../../assets/imagens/variantes/<?= htmlspecialchars($im) ?>" class="preview-img">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php $i++; endforeach; ?>
        </div>

        <button type="button" class="btn" style="background:#444" onclick="addVariante()">+ Adicionar Nova Cor</button>

        <hr>
        <label>Imagens Gerais do Produto (Novas)</label>
        <input type="file" name="produto_imagens[]" multiple accept="image/*">

        <label>Total do Produto em Estoque</label>
        <input type="number" id="total-produto" readonly style="background:#eee">

        <br><br>
        <button class="btn" style="width:100%; font-size:1.1em">SALVAR ALTERAÇÕES</button>
    </form>
</div>

<script>
function atualizarTotais() {
    let totalProduto = 0;
    document.querySelectorAll('.variante').forEach(variante => {
        let totalCor = 0;
        const ativaChk = variante.querySelector('input[name^="cor_ativa"]');
        const ativa = ativaChk ? ativaChk.checked : false;
        
        variante.querySelectorAll('.linha-tamanho').forEach(linha => {
            const chk = linha.querySelector('input[type="checkbox"]');
            const qtd = linha.querySelector('input[type="number"]');
            if (chk.checked && ativa) totalCor += parseInt(qtd.value) || 0;
        });
        totalProduto += totalCor;
    });
    document.getElementById('total-produto').value = totalProduto;
}

function addVariante() {
    const original = document.querySelector('.variante');
    const clone = original.cloneNode(true);
    clone.querySelectorAll('input').forEach(i => {
        if (i.type === 'checkbox') i.checked = false;
        if (i.type === 'number') i.value = 0;
        if (i.type === 'text') i.value = '';
        if (i.type === 'file') i.value = '';
    });
    const previews = clone.querySelector('div[style*="display:flex"]');
    if(previews) previews.remove();

    const index = document.querySelectorAll('.variante').length;
    const chk = clone.querySelector('input[name^="cor_ativa"]');
    if (chk) chk.name = `cor_ativa[${index}]`;

    document.getElementById('variantes').appendChild(clone);
    atualizarTotais();
}

function prepararEnvio() {
    document.querySelectorAll('.variante').forEach((variante, v) => {
        variante.querySelectorAll('.linha-tamanho').forEach(linha => {
            const chk = linha.querySelector('input[type="checkbox"]');
            const qtd = linha.querySelector('input[type="number"]');
            const tamanho = chk.parentElement.textContent.trim();
            if (chk.checked && (parseInt(qtd.value) || 0) > 0) {
                chk.name = `tamanhos[${v}][]`;
                chk.value = tamanho;
                qtd.name = `qtd_tamanho[${v}][${tamanho}]`;
            } else {
                chk.disabled = true;
                qtd.disabled = true;
            }
        });
    });
    return true;
}

window.onload = atualizarTotais;
</script>

<?php require_once '../rodapeadmin.php'; ?>