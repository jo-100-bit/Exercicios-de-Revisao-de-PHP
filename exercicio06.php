<?php
$status = 1;

switch ($status) {
    case 1: 
        echo "Iniciado. <br/>"; 
        // Sem break: o código continua descendo...
        
    case 2: 
        echo "Em andamento. <br/>"; 
        // Sem break: o código continua descendo...
        
    case 3: 
        echo "Concluído. <br/>"; 
        break; // Aqui ele encontra o break e para!
        
    default: 
        echo "Status desconhecido.<br/>";
}

/* o resultado impresso será "Iniciado. Em andamento. Concluído"
O switch vai procurar o case 1: e vai começar a executar o código linha por linha O que acontece é que o case 1 e o case 2 estão sem "breal", o codigo vai lendo ineterruptamente até o case 3 que ai sim vai ter o break e o codigo será interrompido
e por conta disso o default não é printado no bloco
*/

?>


