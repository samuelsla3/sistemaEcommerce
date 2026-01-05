<?php
require_once __DIR__ . '/cabecalho_cliente_geral.php';
require_once __DIR__ . '/includes/global.php';

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = $mysqli->real_escape_string($_POST['nome']);
  $email = $mysqli->real_escape_string($_POST['email']);
  $telefone = $mysqli->real_escape_string($_POST['telefone']);
  $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

  $sql = "INSERT INTO clientes (nome, email, telefone, senha)
          VALUES ('$nome', '$email', '$telefone', '$senha')";

  if ($mysqli->query($sql)) {
    $novo_id = $mysqli->insert_id;

    header("Location: cadastro_endereco_redirect.php?cliente_id=$novo_id");
    exit;
}
 else {
    $erro = "Erro ao cadastrar: " . $mysqli->error;
}

}
?>

<div class="pagina-login">
    <h2 class="titulo-login">Criar sua conta</h2>

    <?php if ($erro): ?>
      <p class="erro-login"><?= $erro ?></p>
    <?php elseif ($sucesso): ?>
      <p class="sucesso-login"><?= $sucesso ?></p>
    <?php endif; ?>

    <form method="post" class="form-login">

        <label>Nome:</label>
        <input type="text" name="nome" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Telefone:</label>
        <input type="text" id="telefone" name="telefone" 
       class="mascara-telefone" oninput="mascaraTelefone(this)">

        <label>Senha:</label>
        <div class="campo-senha">
            <input type="password" id="senha" name="senha">
            <button type="button" class="toggle-senha" data-target="#senha">
                <img src="assets/imagens/icones/olhofechado.png" class="icone-olho">
            </button>
        </div>

        <label>Confirmar senha:</label>
        <div class="campo-senha">
            <input type="password" id="senha2" name="senha2">
            <button type="button" class="toggle-senha" data-target="#senha2">
                <img src="assets/imagens/icones/olhofechado.png" class="icone-olho">
            </button>
        </div>

        <button class="btn-login">Cadastrar</button>
    </form>

    <p class="link-cadastro">
        Já tem conta? <a href="login_cliente.php">Entrar</a>
    </p>
</div>

<?php require_once 'includes/rodape.php'; ?>
