<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leitura do Diário</title>
</head>
<body>
    <h2>Minhas Anotações</h2>
    <a href="diario.html">Nova anotação</a>
    <hr>

    <?php
    if (file_exists("diario.md")) {
        $arquivo = fopen("diario.md", "r");

        while (!feof($arquivo)) {
            $linha = trim(fgets($arquivo));
            if ($linha != "") {
                if (str_starts_with($linha, "### ")) {
                    echo "<h3>" . substr($linha, 4) . "</h3>";
                } else {
                    echo "<p>" . $linha . "</p><hr>";
                }
            }
        }
        fclose($arquivo);
    } else {
        echo "<p>Nenhuma anotação salva ainda.</p>";
    }
    ?>
</body>
</html>