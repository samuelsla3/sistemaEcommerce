<?php require_once '../../includes/cabecalho.php'; ?>
<?php require_once '../../includes/global.php'; ?>

<style>
    .conteudo {
        max-width: 700px;
        margin: 40px auto;
        padding: 25px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        font-family: Arial, sans-serif;
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        font-size: 26px;
        color: #333;
    }

    form label {
        font-weight: bold;
        color: #444;
    }

    input[type="text"],
    textarea,
    select {
        width: 100%;
        padding: 10px;
        margin-top: 6px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 15px;
        transition: 0.2s;
    }

    input[type="text"]:focus,
    textarea:focus,
    select:focus {
        border-color: #0b837a;
        outline: none;
        box-shadow: 0 0 4px rgba(0,123,255,0.4);
    }

    textarea {
        height: 90px;
        resize: vertical;
    }

    .checkbox-area {
        margin-top: 15px;
        font-size: 15px;
    }

    button {
        margin-top: 20px;
        width: 100%;
        padding: 12px;
        background: #0b837a;
        border: none;
        font-size: 16px;
        color: #fff;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.2s;
        font-weight: bold;
    }

    button:hover {
        background: #0b837a;
    }

    .voltar {
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
        color:#0b837a;
        font-weight: bold;
        transition: 0.2s;
    }

    .voltar:hover {
        text-decoration: underline;
    }

    .alerta-sucesso {
        padding: 12px;
        background: #d4edda;
        color: #155724;
        border-left: 4px solid #28a745;
        margin-bottom: 20px;
        border-radius: 4px;
    }

    .alerta-erro {
        padding: 12px;
        background: #f8d7da;
        color: #721c24;
        border-left: 4px solid #dc3545;
        margin-bottom: 20px;
        border-radius: 4px;
    }
</style>

<div class="conteudo">

<h2>Editar Categoria</h2>

<?php
$id = intval($_GET['id']);
$res = $mysqli->query("SELECT * FROM categorias WHERE id = $id");
$categoria = $res->fetch_assoc();

if (!$categoria) {
    echo "<p class='alerta-erro'>Categoria não encontrada.</p>";
    require_once '../includes/rodape.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $mysqli->real_escape_string($_POST['nome']);
    $descricao = $mysqli->real_escape_string($_POST['descricao']);
    $categoria_pai_id = $_POST['categoria_pai_id'] ?: "NULL";
    $ativa = isset($_POST['ativa']) ? 1 : 0;

    $sql = "UPDATE categorias 
            SET nome = '$nome', descricao = '$descricao', categoria_pai_id = $categoria_pai_id, ativa = $ativa
            WHERE id = $id";

    if ($mysqli->query($sql)) {
        echo "<p class='alerta-sucesso'>Categoria atualizada com sucesso!</p>";
    } else {
        echo "<p class='alerta-erro'>Erro ao atualizar: {$mysqli->error}</p>";
    }
}
?>

<form method="POST">

  <label>Nome:</label>
  <input type="text" name="nome" value="<?= htmlspecialchars($categoria['nome']) ?>" required>

  <br><br>

  <label>Descrição:</label>
  <textarea name="descricao"><?= htmlspecialchars($categoria['descricao']) ?></textarea>

  <br><br>

  <label>Categoria Pai:</label>
  <select name="categoria_pai_id">
    <option value="">Nenhuma</option>
    <?php
    $resPai = $mysqli->query("SELECT id, nome FROM categorias WHERE id != $id AND ativa = 1 ORDER BY nome");
    while ($cat = $resPai->fetch_assoc()) {
        $sel = ($categoria['categoria_pai_id'] == $cat['id']) ? 'selected' : '';
        echo "<option value='{$cat['id']}' $sel>{$cat['nome']}</option>";
    }
    ?>
  </select>

  <div class="checkbox-area">
    <label>
      <input type="checkbox" name="ativa" <?= $categoria['ativa'] ? 'checked' : '' ?>>
      Ativa
    </label>
  </div>

  <button type="submit">Salvar Alterações</button>

</form>

<a class="voltar" href="listar_categorias.php">← Voltar à lista</a>

</div>

<?php require_once '../rodapeadmin.php'; ?>