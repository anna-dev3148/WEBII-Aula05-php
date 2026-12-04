<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salvando Notas</title>
</head>
<body>
    <?php
    $nome = trim($_POST['nome']);
    $nota1 = $_POST['nota1'];
    $nota2 = $_POST['nota2'];
    $nota3 = $_POST['nota3'];

    $arquivo = fopen("notas.txt", "a");
    fwrite($arquivo, $nome . ", " . $nota1 . ", " . $nota2 . ", " . $nota3 . "\n");
    fclose($arquivo);

    echo "Notas salvas com sucesso no arquivo <b>notas.txt</b>!<br><br>";
    echo "<a href='notas.html'>Cadastrar outro aluno</a>";
    ?>
</body>
</html>