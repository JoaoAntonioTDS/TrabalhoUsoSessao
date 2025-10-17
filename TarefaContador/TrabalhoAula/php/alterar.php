<?php
session_start();

if (!isset($_SESSION['contagem'])) {
    // Não existe — erro
    $erro = "Contagem não existe.";
    header("Location: ../mostrar.php?erro=" . urlencode($erro));
    exit;
}

// Aumenta contagem
$_SESSION['contagem']++;
header("Location: ../mostrar.php");
exit;
?>

