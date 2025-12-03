<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 11</title>
</head>
<body>
    <h1>Verificador de Triângulo</h1>

    <form method="POST">
        
        <label for="a">Lado A: </label>

        <input type="number" name="a" id="a" required><br><br>

        <label for="b">Lado B: </label>

        <input type="number" name="b" id="b" required><br><br>

        <label for="c">Lado C: </label>

        <input type="number" name="c" id="c" required><br><br>

        <button type="submit">Verificar</button> <br>

    </form>
    <?php
        if (isset($_POST['a'], $_POST['b'], $_POST['c'])) {
            $a = $_POST['a'];
            $b = $_POST['b'];
            $c = $_POST['c'];

            echo "<h2>Resultado:</h2>";

            if ($a < $b + $c && $b < $a + $c && $c < $a + $b) {

                if ($a == $b && $b == $c) {
                    echo "Triângulo Equilátero";
                } else if ($a == $b || $a == $c || $b == $c) {
                    echo "Triângulo Isósceles";
                } else {
                    echo "Triângulo Escaleno";
                }
            } else {
                echo "Os valores informados NÃO formam um triângulo.";
            }
        }
    ?>
</body>
</html>