<?php
$filme = '{"titulo": "O Senhor dos Anéis", "ano": 2001, "diretor": "Peter Jackson"}';
$vetor = json_decode($filme, true);

echo "Título: " . $vetor['titulo'] . "<br>";
echo "Ano: " . $vetor['ano'];
?>