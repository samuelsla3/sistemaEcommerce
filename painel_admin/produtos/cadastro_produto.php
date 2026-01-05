<?php
require_once '../../includes/cabecalho.php';
require_once '../../includes/global.php';

/* verifica se produto_variantes tem coluna imagem */
$has_variante_imagem = false;
$colCheck = $mysqli->query("SHOW COLUMNS FROM produto_variantes LIKE 'imagem'");
if ($colCheck && $colCheck->num_rows) $has_variante_imagem = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome        = $mysqli->real_escape_string($_POST['nome'] ?? '');
    $descricao   = $mysqli->real_escape_string($_POST['descricao'] ?? '');
    $marca       = $mysqli->real_escape_string($_POST['marca'] ?? '');
    $genero      = $mysqli->real_escape_string($_POST['genero'] ?? '');
    $categoria   = (int) ($_POST['categoria_id'] ?? 0);
    $preco       = (float) ($_POST['preco'] ?? 0);

    if ($nome && $categoria && $preco > 0) {

        // PRODUTO
        $mysqli->query("
            INSERT INTO produtos (categoria_id, nome, descricao, marca, genero)
            VALUES ($categoria, '$nome', '$descricao', '$marca', '$genero')
        ");

        $produto_id = $mysqli->insert_id;

        // PREÇO
        $mysqli->query("INSERT INTO precos (produto_id, valor, ativo) VALUES ($produto_id, $preco, 1)");

        /* =====================================================
           IMAGENS PRINCIPAIS DO PRODUTO (produto_imagens)
           PASTA: /assets/imagens/
           ===================================================== */
        if (!empty($_FILES['produto_imagens']['name'][0])) {

            $pastaProduto = "../../assets/imagens/";
            if (!is_dir($pastaProduto)) mkdir($pastaProduto, 0777, true);

            foreach ($_FILES['produto_imagens']['tmp_name'] as $i => $tmp) {
                if ($tmp == '' || !validarImagem($tmp)) continue;

                $nomeArquivo = uniqid() . '_' . $_FILES['produto_imagens']['name'][$i];

                if (move_uploaded_file($tmp, $pastaProduto . $nomeArquivo)) {
                    $mysqli->query("
                        INSERT INTO produto_imagens (produto_id, imagem)
                        VALUES ($produto_id, '$nomeArquivo')
                    ");
                }
            }
        }

        /* =====================================================
           VARIANTES + IMAGENS DAS VARIANTES
           PASTA: /assets/imagens/variantes/
           ===================================================== */
        $coresAtivas = $_POST['cor_ativa'] ?? [];

        if (!empty($_POST['cor'])) {
            foreach ($_POST['cor'] as $v => $cor) {

                $cor = $mysqli->real_escape_string($cor);
                $ativo = isset($coresAtivas[$v]) ? 1 : 0;

                if (empty($_POST['qtd_tamanho'][$v])) continue;

                // imagem da variante (UMA por cor)
                $imagemVariante = null;

                if (
                    $has_variante_imagem &&
                    !empty($_FILES['variante_img'][$v]['tmp_name'][0])
                ) {
                    $pastaVariante = "../../assets/imagens/variantes/";
                    if (!is_dir($pastaVariante)) mkdir($pastaVariante, 0777, true);

                    $tmpVar = $_FILES['variante_img'][$v]['tmp_name'][0];

                    if ($tmpVar && validarImagem($tmpVar)) {
                        $nomeVar = uniqid() . '_' . $_FILES['variante_img'][$v]['name'][0];
                        if (move_uploaded_file($tmpVar, $pastaVariante . $nomeVar)) {
                            $imagemVariante = $nomeVar;
                        }
                    }
                }

                foreach ($_POST['qtd_tamanho'][$v] as $tamanho => $qtd) {
                    $qtd = (int)$qtd;
                    if ($qtd <= 0) continue;

                    $sku = $produto_id . '-' . strtoupper(substr($cor, 0, 3)) . '-' . $tamanho;

                    $mysqli->query("
                        INSERT INTO produto_variantes
                        (produto_id, cor, tamanho, quantidade, sku, ativo, imagem)
                        VALUES
                        (
                            $produto_id,
                            '$cor',
                            '$tamanho',
                            $qtd,
                            '$sku',
                            $ativo,
                            " . ($imagemVariante ? "'$imagemVariante'" : "NULL") . "
                        )
                    ");
                }
            }
        }

        header("Location: listar_produtos.php");
        exit;
    }
}
?>

<style>
/* (Seu CSS original — mantive o estilo) */
.conteudo {
    max-width: 850px;
    margin: 40px auto;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.12);
    font-family: Arial, sans-serif;
}
label{font-weight:bold;margin-top:12px;display:block}
input[type="text"], input[type="number"], textarea, select { width:100%; padding:10px; margin-top:6px; border-radius:6px; border:1px solid #ccc; }
.tamanhos-box{display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:10px}
.linha-tamanho{display:flex;align-items:center;gap:6px}
.variante{border:1px solid #ddd;padding:15px;border-radius:8px;margin-bottom:15px}
.btn-salvar{margin-top:20px;background:#0b837a;color:#fff;padding:12px 20px;border-radius:6px;border:none;cursor:pointer}
</style>

<div class="conteudo">
<h2>Cadastro de Produto</h2>

<form method="POST" enctype="multipart/form-data" onsubmit="return prepararEnvio();">

    <label>Nome:</label>
    <input type="text" name="nome" required>

    <label>Descrição:</label>
    <textarea name="descricao"></textarea>

    <label>Marca:</label>
    <input type="text" name="marca">

    <label>Gênero:</label>
    <select name="genero">
        <option>Masculino</option>
        <option>Feminino</option>
        <option>Infantil</option>
        <option>Unissex</option>
    </select>

    <label>Categoria:</label>
    <select name="categoria_id" required>
        <option value="">Selecione</option>
        <?php
        $cats = $mysqli->query("SELECT id,nome FROM categorias WHERE ativa=1");
        while($c=$cats->fetch_assoc()){
            echo "<option value='{$c['id']}'>{$c['nome']}</option>";
        }
        ?>
    </select>

    <label>Preço (R$):</label>
    <input type="number" name="preco" step="0.01" required>

    <label>Imagens do produto</label>
    <input type="file" name="produto_imagens[]" multiple accept="image/*">

    <hr><h3>Variantes</h3>

    <div id="variantes">
        <div class="variante">
            <label>Cor:</label>
            <label style="margin-top:6px;">
                <input type="checkbox" name="cor_ativa[0]" value="1" checked> Cor ativa
            </label>
            <input type="text" name="cor[]">

            <label>Tamanhos e Quantidades:</label>
            <div class="tamanhos-box">
                <?php for($i=33;$i<=45;$i++): ?>
                <div class="linha-tamanho">
                    <label><input type="checkbox" onchange="atualizarTotais()"> <?= $i ?></label>
                    <input type="number" value="0" min="0" oninput="atualizarTotais()">
                </div>
                <?php endfor; ?>
            </div>

            <label>Estoque desta cor:</label>
            <input type="number" class="total-cor" value="0" readonly>

            <label>Imagens da Variante (opcional):</label>
            <?php if ($has_variante_imagem): ?>
                <input type="file" class="img-variante" name="variante_img[]" multiple accept="image/*">
            <?php else: ?>
                <small>Para usar imagens por variante, adicione a coluna `imagem` na tabela produto_variantes.</small>
            <?php endif; ?>
        </div>
    </div>

    <label>Estoque total do produto:</label>
    <input type="number" id="total-produto" value="0" readonly>

    <br>
    <button type="button" onclick="addVariante()">+ Adicionar Outra Variante</button>

    <br><br>
    <button class="btn-salvar" type="submit">Salvar</button>
</form>
</div>

<script>
let varianteIndex = 0;

function addVariante() {
    const original = document.querySelector('.variante');
    const clone = original.cloneNode(true);

    // limpar campos
    clone.querySelectorAll('input').forEach(i => {
        if (i.type === 'checkbox') i.checked = false;
        else if (i.type === 'number') i.value = 0;
        else if (i.type === 'text') i.value = '';
        else if (i.type === 'file') i.value = '';
    });

    // atualizar name do cor_ativa para manter índices
    const index = document.querySelectorAll('.variante').length;
    const chk = clone.querySelector('input[name^="cor_ativa"]');
    if (chk) chk.name = `cor_ativa[${index}]`;

    document.getElementById('variantes').appendChild(clone);
    atualizarTotais();
}

function atualizarTotais() {
    let totalProduto = 0;
    document.querySelectorAll('.variante').forEach(variante => {
        let totalCor = 0;
        variante.querySelectorAll('.linha-tamanho').forEach(linha => {
            const chk = linha.querySelector('input[type="checkbox"]');
            const qtd = linha.querySelector('input[type="number"]');
            if (chk.checked) totalCor += parseInt(qtd.value) || 0;
        });
        const totalCorInput = variante.querySelector('.total-cor');
        if (totalCorInput) totalCorInput.value = totalCor;
        totalProduto += totalCor;
    });
    document.getElementById('total-produto').value = totalProduto;
}

// preparar nomes para envio e atribuir names aos inputs file por variante
function prepararEnvio() {
    document.querySelectorAll('.variante').forEach((variante, v) => {
        // cor ativa checkbox already named as cor_ativa[index] by addVariante / initial template
        // sizes + qtd names
        variante.querySelectorAll('.linha-tamanho').forEach(linha => {
            const chk = linha.querySelector('input[type="checkbox"]');
            const qtd = linha.querySelector('input[type="number"]');
            const tamanho = chk.parentElement.textContent.trim();
            if (chk.checked && (parseInt(qtd.value) || 0) > 0) {
                chk.name = `tamanhos[${v}][]`;
                chk.value = tamanho;
                qtd.name = `qtd_tamanho[${v}][${tamanho}]`;
            } else {
                // disable so PHP won't see them
                chk.disabled = true;
                qtd.disabled = true;
            }
        });

        // arquivos da variante (se existir)
        const inputImg = variante.querySelector('.img-variante');
        if (inputImg) {
            inputImg.name = `variante_img[${v}][]`;
        }
    });

    return true;
}

window.onload = atualizarTotais;
</script>

<?php require_once '../rodapeadmin.php'; ?>
