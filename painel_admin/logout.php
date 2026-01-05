<?php
session_start();
session_destroy();

// Remove qualquer buffer antes de enviar header
if (ob_get_length()) {
    ob_end_clean();
}

// Redirecionamento ABSOLUTO para evitar erro de caminho
header("Location: ../login.php");
exit;
?>
