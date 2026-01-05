<?php
require_once 'includes/global.php';
session_start();
session_destroy();
header("Location: index.php");
exit;
