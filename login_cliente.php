<?php
require_once __DIR__ . '/cabecalho_cliente_geral.php';
require_once __DIR__ . '/includes/global.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $mysqli->real_escape_string($_POST['email']);
  $senha = $_POST['senha'];

  $sql = "SELECT * FROM clientes WHERE email = '$email' LIMIT 1";
  $res = $mysqli->query($sql);

  if ($res && $res->num_rows === 1) {
    $cliente = $res->fetch_assoc();
    if (password_verify($senha, $cliente['senha'])) {
      $_SESSION['cliente_id'] = $cliente['id'];
      $_SESSION['cliente_nome'] = $cliente['nome'];
      header("Location: index.php");
      exit;
    } else {
      $erro = "Senha incorreta.";
    }
  } else {
    $erro = "Cliente não encontrado.";
  }
}
?>

<div class="pagina-login">
    <h2 class="titulo-login">Entrar na sua conta</h2>

    <?php if ($erro): ?>
      <p class="erro-login"><?= $erro ?></p>
    <?php endif; ?>

    <form method="post" class="form-login">
      <label>Email:</label>
      <input type="email" name="email" required>

      <label>Senha:</label>
      <div class="campo-senha">
    <input type="password" id="senha" name="senha" class="senha">

    <button type="button" class="toggle-senha" data-target="#senha">
        <img src="assets/imagens/icones/olhofechado.png" class="icone-olho">
    </button>
</div>


      <button class="btn-login">Entrar</button>
    </form>

    <p class="link-cadastro">Ainda não tem conta?  
       <a href="cadastro_cliente.php">Cadastre-se</a>
    </p>
</div>

<?php require_once 'includes/rodape.php';?>