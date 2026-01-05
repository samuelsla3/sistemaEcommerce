<?php
require_once __DIR__ . '/cabecalho_cliente_geral.php';
require_once __DIR__ . '/includes/global.php';

$erro = '';
$sucesso = '';

if (!isset($_GET['cliente_id'])) {
    die("Cliente inválido.");
}

$cliente_id = (int) $_GET['cliente_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $logradouro = $mysqli->real_escape_string($_POST['logradouro']);
    $numero     = $mysqli->real_escape_string($_POST['numero']);
    $bairro     = $mysqli->real_escape_string($_POST['bairro']);
    $cidade     = $mysqli->real_escape_string($_POST['cidade']);
    $estado     = $mysqli->real_escape_string($_POST['estado']);
    $cep        = $mysqli->real_escape_string($_POST['cep']);

    $sql = "
        INSERT INTO enderecos 
        (cliente_id, logradouro, numero, bairro, cidade, estado, cep, tipo, principal)
        VALUES ($cliente_id, '$logradouro', '$numero', '$bairro', '$cidade', '$estado', '$cep', 'Residencial', 1)
    ";

    if ($mysqli->query($sql)) {
        header("Location: login_cliente.php");
        exit;
    } else {
        $erro = "Erro ao salvar endereço: " . $mysqli->error;
    }
}
?>

<div class='pagina-login'>
    <h2 class='titulo-login'>Cadastrar Endereço</h2>

    <?php if ($erro): ?>
        <p class='erro-login'><?= $erro ?></p>
    <?php endif; ?>

    <form method="post" class="form-login">

        <label>Logradouro:</label>
        <input type="text" name="logradouro" required>

        <label>Número:</label>
        <input type="text" name="numero" required>

        <label>Bairro:</label>
        <input type="text" name="bairro" required>

        <label>Cidade:</label>
        <input type="text" name="cidade" required>

        <label>Estado:</label>
        <input type="text" name="estado" maxlength="2" required>

        <label>CEP:</label>
        <input type="text" id="cep" name="cep" class="mascara-cep" oninput="mascaraCEP(this)">

        <button class="btn-login">Salvar Endereço</button>
    </form>
</div>

<?php require_once 'includes/rodape.php'; ?>
