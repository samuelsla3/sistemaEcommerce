<?php
$host = 'localhost';
$usuario = 'root';
$senha = '';
$banco = 'calcados_online';

$mysqli = new mysqli($host, $usuario, $senha, $banco);

if ($mysqli->connect_errno) {
    die("Erro ao conectar ao banco de dados: " . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");
?>