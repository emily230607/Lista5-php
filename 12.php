<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 12</title>
</head>
<body>

    <h1>Analisador de Números</h1>

    <form method="POST">
        <label for="nums">Digite os números:</label><br>
        <input type="text" name="nums" id="nums" placeholder="ex: 5,10,25,2,99" required>
        <br><br>
        <button type="submit">Calcular</button> <br>
    </form>

    <?php
        if (isset($_POST['nums'])) {

            $input = trim($_POST['nums']);
            $numeros = array_map('intval', explode(",", $input));

            if (count($numeros) > 0) {

                $soma = array_sum($numeros);
                $maior = max($numeros);
                $menor = min($numeros);

                echo "<h2>Resultados:</h2>";

                echo "<p><strong>Números informados:</strong><br>";

                echo implode(", ", $numeros) . "</p>";

                echo "<p><strong>Soma:</strong> $soma</p>";

                echo "<p><strong>Maior número:</strong> $maior</p>";
                
                echo "<p><strong>Menor número:</strong> $menor</p>";
            }
        }
    ?>

</body>
</html>