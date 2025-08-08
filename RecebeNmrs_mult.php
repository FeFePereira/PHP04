<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Calculadora de Multiplicação</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php
    $pg_atual = 'multi';
    include 'navbar.php';
?>
    <div class='container mt-4'>
        <h1>Calculadora de Multiplicação</h1>
        
        <form action="multi.php" method="get">
            <div class="mb-3">
                <label for="num1" class="form-label">Primeiro número:</label>
                <input type="number" id="num1" name="num1" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="num2" class="form-label">Segundo número:</label>
                <input type="number" id="num2" name="num2" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="num3" class="form-label">Terceiro número:</label>
                <input type="number" id="num3" name="num3" class="form-control" required>
            </div>
            
            <input type="submit" value="Multiplicar" class="btn btn-primary">
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>