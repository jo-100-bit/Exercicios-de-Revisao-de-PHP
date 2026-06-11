<?php
$escola = [
    "Turma A" => ["Ana", "Carlos", "Bruno"],
    "Turma B" => ["Mariana", "Fernanda", "João"]
];

foreach ($escola as $turma => $alunos) {
    echo "<h3>" . $turma . "</h3>";
    echo "<ul>";

    foreach ($alunos as $aluno) {
        echo "<li>" . $aluno . "</li>";
        
    }
        echo "</ul>";
}
?>