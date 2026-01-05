<?php
require_once __DIR__ . '/global.php';

if (!isset($_SESSION['usuario_id'])) {
    redirecionar('../login.php');
}
?>
