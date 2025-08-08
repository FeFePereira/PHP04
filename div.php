<?php
    function dividir(float &$x, float $y)
    {
        if ($y != 0) {
            $x = $x / $y;
        }
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado da Divisão</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <?php
        
        $pg_atual = 'div';
        include 'navbar.php';
    ?>
    
    <h1>Resultado</h1>
    <hr>

    <?php
        
       
            
            $x = (float)$_GET['dividendo'];
            $y = (float)$_GET['divisor'];
            $x_original = $x;

            if ($y == 0) {
                echo '<div class="alert alert-danger fs-4">Erro: Não é possível dividir por zero.</div>';
            } else {
                dividir($x, $y);
                
                echo "$x_original / $y = <strong>$x</strong>";
            }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>