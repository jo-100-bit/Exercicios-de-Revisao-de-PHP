<?php

$grade = [
    "Programação Web" => "Lucas",
    "Banco de Dados"=> "Mario",
    "POO" => "Roberto"

];

foreach ($grade as $disciplina => $professor) {
    echo "A disciplina de " .  $disciplina . " é ministrada pelo professor " .  $professor  . "<br/>";

}
?>
