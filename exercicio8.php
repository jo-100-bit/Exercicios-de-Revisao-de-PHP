<?php
$tentativas_restantes = 0;

echo "--- Testando com WHILE tradicional ---<br/>";
while ($tentativas_restantes > 0) {
    echo "Tentando conectar ao banco...<br/>";
    $tentativas_restantes--;
}
// Resultado: Não porque 0 não é maior que 0.


echo "--- Testando com DO-WHILE ---<br/>";
do {
    echo "Tentando conectar ao banco...<br/>";
    $tentativas_restantes--;
} while ($tentativas_restantes > 0);
// Resultado: Vai imprimir "Tentando conectar ao banco..." exatamente 1 vez!
// "Quando a condição inicial já é falsa, o laço while tradicional não executa nenhuma vez, pois o teste é feito no início. Já o laço do-while executa o bloco de código exatamente uma vez, porque ele realiza a execução primeiro e só testa a condição no final da estrutura."

?>

