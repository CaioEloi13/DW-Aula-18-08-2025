<?php
session_start();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['pedido'] = [
        'consumo'    => $_POST['consumo'] ?? '',
        'pao'        => $_POST['pao'] ?? '',
        'proteina'   => $_POST['proteina'] ?? '',
        'queijo'     => $_POST['queijo'] ?? '',
        'vegetais'   => $_POST['vegetais'] ?? [],
        'molhos'     => $_POST['molhos'] ?? [],
        'pagamento'  => $_POST['pagamento'] ?? ''
    ];
}

$pedido = $_SESSION['pedido'] ?? null;

$pagina = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resumo do Pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- MENU (igual ao index.php) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Sanduicheria</a>
        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Monte seu Sanduíche</a>
            <a class="nav-link active" href="resumo.php">Resumo do Pedido</a>
            <a class="nav-link" href="limpar.php">Limpar</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Resumo do seu Sanduíche</h4>
                </div>
                <div class="card-body">
                    <?php if ($pedido): ?>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><strong>Consumo:</strong> <?= $pedido['consumo'] == 'local' ? 'Comer no local' : 'Levar' ?></li>
                            <li class="list-group-item"><strong>Pão:</strong> <?= ucfirst($pedido['pao']) ?></li>
                            <li class="list-group-item"><strong>Proteína:</strong> <?= $pedido['proteina'] == 'carne' ? 'Carne' : 'Frango grelhado' ?></li>
                            <li class="list-group-item"><strong>Queijo:</strong> <?= $pedido['queijo'] == 'sem' ? 'Sem queijo' : ucfirst($pedido['queijo']) ?></li>
                            <li class="list-group-item"><strong>Vegetais:</strong> <?= !empty($pedido['vegetais']) ? implode(', ', array_map('ucfirst', $pedido['vegetais'])) : 'Nenhum' ?></li>
                            <li class="list-group-item"><strong>Molhos:</strong> <?= !empty($pedido['molhos']) ? implode(', ', array_map('ucfirst', $pedido['molhos'])) : 'Nenhum' ?></li>
                            <li class="list-group-item"><strong>Pagamento:</strong> <?= $pedido['pagamento'] == 'pix' ? 'Pix' : 'Cartão' ?></li>
                        </ul>
                        <div class="card-body text-center">
                            <a href="index.php" class="btn btn-outline-primary">Voltar e alterar</a>
                            <a href="limpar.php" class="btn btn-warning">Cancelar pedido</a>
                        </div>
                    <?php else: ?>
                        <div class="card-body text-center py-5">
                            <h5>Nenhum pedido encontrado.</h5>
                            <a href="index.php" class="btn btn-primary mt-3">Fazer um pedido</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>