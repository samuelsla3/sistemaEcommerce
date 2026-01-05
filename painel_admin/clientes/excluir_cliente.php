<?php
require_once '../../includes/global.php';
require_once '../../includes/autenticacao.php';

// só admin pode excluir
if (!isAdmin()) {
    $_SESSION['msg'] = 'Acesso negado!';
    $_SESSION['msg_tipo'] = 'erro';
    header('Location: ../dashboard.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    $_SESSION['msg'] = 'ID inválido!';
    $_SESSION['msg_tipo'] = 'erro';
    header('Location: listar_clientes.php');
    exit;
}

// Excluir endereços primeiro (FK)
$mysqli->query("DELETE FROM enderecos WHERE cliente_id = $id");

// Excluir cliente
$mysqli->query("DELETE FROM clientes WHERE id = $id");

// Mensagem para a próxima página
$_SESSION['msg'] = 'Cliente excluído com sucesso!';
$_SESSION['msg_tipo'] = 'sucesso';

// arquivos irmãos → redirect simples
header('Location: listar_clientes.php');
exit;
