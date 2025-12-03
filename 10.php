<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 10</title>
</head>
<body>
    <h1>Gerador de Sequência Numérica</h1>

    <form method="POST">
        <label for="a">Início: </label>
        <input type="number" name="a" id="a" required><br><br>

        <label for="b">Fim: </label>
        <input type="number" name="b" id="b" required><br><br>

        <button type="submit">Mostrar</button><br>
    </form>

    <?php
        if (isset($_POST['a']) && isset($_POST['b'])) {
            $a = $_POST['a'];
            $b = $_POST['b'];
            echo "<h2>Resultado:</h2>";
            if ($a <= $b) {
                echo "<table border='1' cellpadding='5' cellspacing='0'>";
                echo "<tr><th>Números</th></tr>";
                for ($i = $a; $i <= $b; $i++) {
                    echo "<tr><td>$i</td></tr>";
                }
                echo "</table>";
            } else {
                echo "<p>O valor inicial deve ser menor ou igual ao final.</p>";
            }
        }
    ?>
</body>
</html>