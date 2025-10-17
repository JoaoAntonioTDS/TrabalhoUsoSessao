<?php
session_start();

if (isset($_SESSION['contagem'])) {
    // Já existe — erro
    $erro = "Contagem já criada anteriormente.";
    header("Location: ../mostrar.php?erro=" . urlencode($erro));
    exit;
} 

// Cria contagem
$_SESSION['contagem'] = 0;
header("Location: ../mostrar.php");
exit;
?>


