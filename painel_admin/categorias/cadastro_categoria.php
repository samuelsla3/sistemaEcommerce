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
        background: #09675e;
    }

    .voltar {
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
        color: #0b837a;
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

<h2>Cadastro de Categoria</h2>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $mysqli->real_escape_string($_POST['nome']);
    $descricao = $mysqli->real_escape_string($_POST['descricao']);
    $categoria_pai_id = $_POST['categoria_pai_id'] ?: "NULL";
    $ativa = isset($_POST['ativa']) ? 1 : 0;

    $sql = "INSERT INTO categorias (nome, descricao, categoria_pai_id, ativa)
            VALUES ('$nome', '$descricao', $categoria_pai_id, $ativa)";
    
    if ($mysqli->query($sql)) {
        echo "<p class='alerta-sucesso'>Categoria cadastrada com sucesso!</p>";
    } else {
        echo "<p class='alerta-erro'>Erro ao cadastrar categoria: {$mysqli->error}</p>";
    }
}
?>

<form method="POST">

  <label>Nome da Categoria:</label>
  <input type="text" name="nome" required>

  <br><br>

  <label>Descrição:</label>
  <textarea name="descricao" rows="3"></textarea>

  <br><br>

  <label>Categoria Pai (opcional):</label>
  <select name="categoria_pai_id">
    <option value="">Nenhuma</option>
    <?php
    $res = $mysqli->query("SELECT id, nome FROM categorias WHERE ativa = 1 ORDER BY nome");
    while ($cat = $res->fetch_assoc()) {
        echo "<option value='{$cat['id']}'>{$cat['nome']}</option>";
    }
    ?>
  </select>

  <div class="checkbox-area">
    <label>
      <input type="checkbox" name="ativa" checked> Ativa
    </label>
  </div>

  <button type="submit">Salvar Categoria</button>

</form>

<a class="voltar" href="listar_categorias.php">← Ver Categorias</a>

</div>

<?php require_once '../rodapeadmin.php'; ?>