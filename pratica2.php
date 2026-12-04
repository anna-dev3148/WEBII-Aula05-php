<?php
$produto = [
    'nome' => 'Filamento PLA 1kg',
    'preco' => 89.90,
    'estoque' => 3
];

echo "Produto: " . $produto['nome'] . "<br>";
echo "Preço: R$ " . $produto['preco'] . "<br>";

$produto['estoque'] -= 2;
echo "Estoque atual: " . $produto['estoque'];
?>