<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Calculadora Simples</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php
    
    $pg_atual = 'div';
    include 'navbar.php';
?>
    <div class='container mt-4'>
        <h1>Calculadora de Divisão</h1>
        
        <form action="div.php" method="get">
            <div class="mb-3">
                <label for="dividendo" class="form-label">Dividendo:</label>
                <input type="number" step="any" id="dividendo" name="dividendo" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="divisor" class="form-label">Divisor:</label>
                <input type="number" step="any" id="divisor" name="divisor" class="form-control" required>
            </div>
            
            <input type="submit" value="Calcular" class="btn btn-primary">
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>