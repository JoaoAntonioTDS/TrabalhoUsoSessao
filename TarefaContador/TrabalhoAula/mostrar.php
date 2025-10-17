<?php
session_start();
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
$erro = isset($_GET['erro']) ? $_GET['erro'] : '';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contador exercícios academia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Contador exercícios academia</h2>

        <div class="mt-4">
            <a class="btn btn-success" href="./php/criar.php">Criar contagem de exercícios</a>
            <a class="btn btn-primary" href="./php/alterar.php">Aumentar contagem do exercício</a>
            <a class="btn btn-danger" href="./php/excluir.php">Apagar contagem</a>
        </div>

        <div class="mt-5">
            <span style="font-weight: bold;">Contagem:</span>
            <span>
                <?php
                if (isset($_SESSION['contagem'])) {
                    echo $_SESSION['contagem'];
                } else {
                    echo "Contagem não existe";
                }
                ?>
            </span>
        </div>

        <?php if ($erro): ?>
            <div class="alert alert-danger mt-3"><?= htmlspecialchars($erro) ?></div>
        <?php elseif ($msg): ?>
            <div class="alert alert-success mt-3"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
