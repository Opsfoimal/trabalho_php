<?php
require_once 'funcoes.php';
unset($_SESSION['usuario_logado']);
header('Location: login.php');
exit;
?>
