<?php
// Encerra a sessão e volta para a página inicial
session_start();
session_destroy();
header('Location: index.php');
exit;
?>

