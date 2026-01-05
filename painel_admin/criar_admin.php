<?php
require_once __DIR__ . '/../includes/conexao.php';

$nome = "Administrador";
$email = "admin@loja.com";
$senha_plana = "123456";
$senha_hash = password_hash($senha_plana, PASSWORD_DEFAULT);
$perfil = "admin";
$status = "ativo";

$sql = "INSERT INTO usuarios (nome, email, senha, perfil, status)
        VALUES ('$nome', '$email', '$senha_hash', '$perfil', '$status')";

if ($mysqli->query($sql)) {
    echo "<h3>Administrador criado com sucesso!</h3>";
    echo "Email: $email<br>Senha: $senha_plana<br>";
} else {
    echo "Erro: " . $mysqli->error;
}