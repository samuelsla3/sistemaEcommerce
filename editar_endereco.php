<?php
require_once 'cabecalho_cliente.php';
require_once 'includes/global.php';
protegerCliente(); // garante que só cliente logado acesse

$cliente_id = $_SESSION['cliente_id'];

// Buscar o endereço principal
$sql = "SELECT * FROM enderecos WHERE cliente_id = $cliente_id AND principal = 1 LIMIT 1";
$res = $mysqli->query($sql);
$end = $res && $res->num_rows > 0 ? $res->fetch_assoc() : null;

$mensagem = "";

// Se enviou o formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $logradouro = $mysqli->real_escape_string($_POST['logradouro']);
    $numero = $mysqli->real_escape_string($_POST['numero']);
    $bairro = $mysqli->real_escape_string($_POST['bairro']);
    $cidade = $mysqli->real_escape_string($_POST['cidade']);
    $estado = $mysqli->real_escape_string($_POST['estado']);
    $cep = $mysqli->real_escape_string($_POST['cep']);

    if ($end) {
        // Atualiza
        $sqlUp = "
            UPDATE enderecos SET
                logradouro = '$logradouro',
                numero     = '$numero',
                bairro     = '$bairro',
                cidade     = '$cidade',
                estado     = '$estado',
                cep        = '$cep'
            WHERE id = {$end['id']} LIMIT 1
        ";
        $mysqli->query($sqlUp);
        $mensagem = "<p style='color:green'>Endereço atualizado com sucesso!</p>";
    } else {
        // Cria endereço principal (caso ainda não exista)
        $sqlIns = "
            INSERT INTO enderecos (cliente_id, logradouro, numero, bairro, cidade, estado, cep, principal)
            VALUES ($cliente_id, '$logradouro', '$numero', '$bairro', '$cidade', '$estado', '$cep', 1)
        ";
        $mysqli->query($sqlIns);
        $mensagem = "<p style='color:green'>Endereço cadastrado com sucesso!</p>";
    }
}


?>

<div class="pagina-login">
    <h2 class="titulo-login">Meu Endereço</h2>

    <?= $mensagem ?>

    <form method="post" class="form-login">

        <label>Logradouro:</label>
        <input type="text" name="logradouro"
               value="<?= $end['logradouro'] ?? '' ?>" required>

        <label>Número:</label>
        <input type="text" name="numero"
               value="<?= $end['numero'] ?? '' ?>" required>

        <label>Bairro:</label>
        <input type="text" name="bairro"
               value="<?= $end['bairro'] ?? '' ?>" required>

        <label>Cidade:</label>
        <input type="text" name="cidade"
               value="<?= $end['cidade'] ?? '' ?>" required>

        <label>Estado (UF):</label>
        <input type="text" maxlength="2" name="estado"
               value="<?= $end['estado'] ?? '' ?>" required>

        <label>CEP:</label>
        <input type="text" id="cep" name="cep"
               class="mascara-cep"
               value="<?= $end['cep'] ?? '' ?>"
               oninput="mascaraCEP(this)" required>

        <button class="btn-login">Salvar Alterações</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/rodape.php'; ?>
