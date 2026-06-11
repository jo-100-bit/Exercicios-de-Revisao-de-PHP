<?php
$numeros_aleatorios = [5, 12, 8, 21, 3, 14, 7, 18, 1, 10];
function filtrar_maiores($lista) {
    $resultado_filtrado =[];
    foreach ($lista as $numero) {
        if ($numero > 10) {
            $resultado_filtrado[] = $numero;
        }
    }
    return $resultado_filtrado;
}

$meu_array_filtrado = filtrar_maiores($numeros_aleatorios);
    echo "Números Maiores que 10: <br/>";
    foreach ($meu_array_filtrado as $num) {
        echo $num . "<br/>";
    }
    ?>