<?php
 function gerar_tabuada($numero) {
    for ($i = 1; $i <= 10; $i++) {
        $resultado = $numero * $i;

        echo $numero . " x " . $i . " = " . $resultado . "<br/>";
    }

    echo "<br/>";

 }

 gerar_tabuada(5);
 gerar_tabuada(9)

?>
