<table border="1">
<?php
$arquivo = fopen('php_aula5_exemplo1.txt', 'r');
while (!feof($arquivo)) {
    $linha = trim(fgets($arquivo));
    if ($linha != "") {
        $dados = explode(", ", $linha);
        echo "<tr>";
        foreach ($dados as $item) {
            echo "<td>$item</td>";
        }
        echo "</tr>";
    }
}
fclose($arquivo);
?>
</table>