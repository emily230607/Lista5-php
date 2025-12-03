<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 8</title>
</head>
<body>
    <p>Digite uma palavra para analisar:</p>

    <form method="POST">
        <label for="txt">Texto: </label>
        <input type="text" name="txt" id="txt" required>
        <button type="submit">Analisar</button><br>
    </form>

    <?php
        if (isset($_POST['txt'])) {
            $s = strtolower($_POST['txt']);
            $semEspaco = str_replace(" ", "", $s);

            $tamanho = strlen($semEspaco);
            $palindromo = ($semEspaco == strrev($semEspaco)) ? "Sim" : "Não";

            $consoantes = preg_match_all('/[bcdfghjklmnpqrstvwxyz]/', $semEspaco);
            $vogais = preg_match_all('/[aeiou]/', $semEspaco);

            echo "<h2>Resultados da Análise:</h2>";

            echo "<table border='1' cellpadding='5' cellspacing='0'>";

            echo "<tr><td><strong>Tamanho</strong></td><td>$tamanho</td></tr>";

            echo "<tr><td><strong>Palíndromo</strong></td><td>$palindromo</td></tr>";

            echo "<tr><td><strong>Vogais</strong></td><td>$vogais</td></tr>";

            echo "<tr><td><strong>Consoantes</strong></td><td>$consoantes</td></tr>";
            
            echo "</table>";
        }
    ?>
</body>
</html>