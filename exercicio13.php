 <?php

 function calculadora($n1, $n2, $operacao) {
    switch ($operacao) {
        case "+":
            return $n1 + $n2;
        case "-":
            return $n1 - $n2;
        case "*";
            return $n1 * $n2;
        case "/";
            if ($n2 == 0) {
                return "Erro: Divisão por zero não permitida!";
            }
            return $n1 / $n2;

        default:
            return "Erro: Operação inválida!";
    }   

 }

 echo "Soma (10 + 5 ):  " . calculadora(10, 5, "+") . "<br/>";
 echo "Subtração (10 - 5): " . calculadora(10, 5, "-") . "<br/>";
 echo "Multiplicação (10 * 5): " . calculadora(10, 5, "*") . "<br/>";
 echo "Divisão (10 / 2): " . calculadora(10, 2, "/")  . "<br/>";
 echo "Teste Divisão por Zero (10 / 0): " . calculadora(10, 0, "/") . "<br/>";
 ?>