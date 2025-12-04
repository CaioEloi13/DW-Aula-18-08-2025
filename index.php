<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Monte seu Sanduíche</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php
// Página atual para o menu ativo
$pagina = basename($_SERVER['PHP_SELF']);
?>

<!-- MENU BOOTSTRAP -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Sanduicheria</a>
        <div class="navbar-nav">
            <a class="nav-link <?= $pagina=='index.php'?'active':'' ?>" href="index.php">Monte seu Sanduíche</a>
            <a class="nav-link <?= $pagina=='resumo.php'?'active':'' ?>" href="resumo.php">Resumo do Pedido</a>
            <a class="nav-link <?= $pagina=='limpar.php'?'active':'' ?>" href="limpar.php">Limpar</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="card-title text-center mb-4">Monte seu Sanduíche</h3>

                    <form action="resumo.php" method="post">

                        <!-- 1. Levar ou comer no local -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Como vai consumir?</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="consumo" value="local" id="local" checked required>
                                        <label class="form-check-label" for="local">Comer no local</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="consumo" value="levar" id="levar">
                                        <label class="form-check-label" for="levar">Levar</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Tipo de pão -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Tipo de pão</label>
                            <select class="form-select" name="pao" required>
                                <option value="integral">Integral</option>
                                <option value="australiano">Australiano</option>
                                <option value="brioche">Brioche</option>
                                <option value="tradicional" selected>Tradicional</option>
                            </select>
                        </div>

                        <!-- 3. Proteína -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Carne ou Frango?</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="proteina" value="carne" id="carne" checked required>
                                        <label class="form-check-label" for="carne">Carne</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="proteina" value="frango" id="frango">
                                        <label class="form-check-label" for="frango">Frango grelhado</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 4. Queijo -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Tipo de queijo</label>
                            <select class="form-select" name="queijo" required>
                                <option value="sem">Sem queijo</option>
                                <option value="cheddar">Cheddar</option>
                                <option value="prato">Prato</option>
                                <option value="mussarela" selected>Mussarela</option>
                                <option value="suico">Suíço</option>
                            </select>
                        </div>

                        <!-- 5. Vegetais (múltipla) -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Vegetais (pode escolher vários)</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="vegetais[]" value="alface" id="alface" checked>
                                        <label class="form-check-label" for="alface">Alface</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="vegetais[]" value="tomate" id="tomate" checked>
                                        <label class="form-check-label" for="tomate">Tomate</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="vegetais[]" value="cebola" id="cebola">
                                        <label class="form-check-label" for="cebola">Cebola</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox name="vegetais[]" value="picles" id="picles">
                                        <label class="form-check-label" for="picles">Picles</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="vegetais[]" value="pepino" id="pepino">
                                        <label class="form-check-label" for="pepino">Pepino</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="vegetais[]" value="rucula" id="rucula">
                                        <label class="form-check-label" for="rucula">Rúcula</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 6. Molhos (múltipla) -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Molhos (pode escolher vários)</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="molhos[]" value="maionese" id="maionese" checked>
                                        <label class="form-check-label" for="maionese">Maionese da casa</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="molhos[]" value="mostarda" id="mostarda">
                                        <label class="form-check-label" for="mostarda">Mostarda</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="molhos[]" value="barbecue" id="barbecue">
                                        <label class="form-check-label" for="barbecue">Barbecue</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="molhos[]" value="chipotle" id="chipotle">
                                        <label class="form-check-label" for="chipotle">Chipotle</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 7. Pagamento -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Forma de pagamento</label>
                            <select class="form-select" name="pagamento" required>
                                <option value="pix">Pix</option>
                                <option value="cartao">Cartão</option>
                            </select>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-success btn-lg px-5">Ver Resumo e Confirmar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>