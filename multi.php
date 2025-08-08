<?php
    /**
     * 
     * @param array 
     * @return float
     */
    function multiplicarVetor(array $vetor): float
    {
        $resultado = 1; 
        foreach ($vetor as $numero) {
            $resultado *= $numero;
        }
        return $resultado;
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado da Multiplicação</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <?php
  
        $pg_atual = 'mult';
        include 'navbar.php';
    ?>
    
    <h1>Resultado</h1>
    <hr>

    <?php
        
            $num1 = (float)$_GET['num1'];
            $num2 = (float)$_GET['num2'];
            $num3 = (float)$_GET['num3'];
            $vetorDeNumeros = [$num1, $num2, $num3];
            $resultadoFinal = multiplicarVetor($vetorDeNumeros);
            

            echo implode(' * ', $vetorDeNumeros) . ' = <strong>' . $resultadoFinal . '</strong>';
            echo '</div>';
            
       
    ?>
    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>