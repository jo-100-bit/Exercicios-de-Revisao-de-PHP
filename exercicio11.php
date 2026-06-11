<?php

$cargo = "Gerente";

switch ($cargo) {
    case "Gerente";
        echo "Acesso Total";
        break;

    case "Professor";
        echo "Acesso Total";
        break;

    case "Aluno";
        echo "Acesso Limitado";
        break;
    
    default:
        echo "Acesso Negado";
        break;
}
?>