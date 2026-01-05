<?php
require_once '../includes/global.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $mysqli->real_escape_string($_POST['email']);
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email = '$email' AND status = 'ativo' LIMIT 1";
    $resultado = $mysqli->query($sql);

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();
        if (password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_perfil'] = $usuario['perfil'];
            redirecionar('painel_admin/dashboard.php');
        } else {
            $erro = "Senha incorreta!";
        }
    } else {
        $erro = "Usuário não encontrado ou inativo.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login Administrativo</title>
<link rel="stylesheet" href="../assets/estilos.css"> <!-- MESMO CSS DO CLIENTE -->
</head>
<body>

<div class="pagina-login">
    <h2 class="titulo-login">Acesso Administrativo</h2>

    <?php if (!empty($erro)): ?>
        <p class="erro-login"><?= $erro ?></p>
    <?php endif; ?>

    <form method="post" class="form-login">
        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Senha:</label>
        <input type="password" name="senha" required>

        <button type="submit" class="btn-login">Entrar</button>
    </form>
</div>

</body>
</html>
