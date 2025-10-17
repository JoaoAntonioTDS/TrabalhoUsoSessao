<?php
session_start();

// Se existir, apaga
if (isset($_SESSION['contagem'])) {
    session_unset();
    session_destroy();
}

header("Location: ../mostrar.php");
exit;
?>

