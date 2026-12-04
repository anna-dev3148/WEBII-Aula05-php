<?php
$json = file_get_contents("https://viacep.com.br/ws/14784326/json/");
$endereco = json_decode($json, true);

foreach ($endereco as $chave => $valor) {
    echo "$chave: $valor<br>";
}
?>