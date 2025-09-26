<?php

    function calcularTotalComDesconto(array $precos, float $desconto): float
    {
        $totalSomado = array_sum($precos);
        $valorDoDesconto = $totalSomado * $desconto;
        $totalComDesconto = $totalSomado - $valorDoDesconto;

        return $totalComDesconto;
    }

    $listaDePrecos = [50.0, 150.0, 80.50, 19.99];
    $percentualDeDesconto = 0.10;
    $valorFinal = calcularTotalComDesconto($listaDePrecos, $percentualDeDesconto);

    echo "Valor final com desconto: R$ " . number_format($valorFinal, 2, ',', '.') . "\n";

?>