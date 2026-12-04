<?php
$arquivo = fopen('pessoas.txt', 'a');
$nome = $_GET['nome'];
$idade = $_GET['idade'];
fwrite($arquivo, $nome . ", " . $idade . "\n");
fclose($arquivo);

echo "Pessoa salva em pessoas.txt!";
?>