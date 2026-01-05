<?php
require_once '../../includes/global.php';
require_once '../../includes/autenticacao.php';

if ($_SESSION['usuario_perfil'] !== 'admin') {
    header('Location: ../dashboard.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $mysqli->query("DELETE FROM categorias WHERE id = $id");
}

// REDIRECT SEGURO (arquivo irmão)
header('Location: listar_categorias.php');
exit;
