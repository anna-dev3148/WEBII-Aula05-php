<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salvando no Diário</title>
</head>
<body>
    <?php
    $data = $_POST['data'];
    $texto = str_replace(["\r\n", "\r", "\n"], "<br>", trim($_POST['texto']));

    $arquivo = fopen("diario.md", "a");
    fwrite($arquivo, "### " . $data . "\n");
    fwrite($arquivo, $texto . "\n\n");
    fclose($arquivo);

    echo "Anotação salva no diário com sucesso!<br><br>";
    echo "<a href='mostra_diario.php'>Ver diário</a> | ";
    echo "<a href='diario.html'>Escrever novamente</a>";
    ?>
</body>
</html>