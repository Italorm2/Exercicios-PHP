<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fatorial</title>
</head>

<body>
    <h2>Fatorial</h2>
    <form method="Post">
        <input type="number" name="numero" placeholder="Digite o numero" required>
        <button type="submit">calcular</button>
    </form>

    <p>
        <?php
        if (isset($_POST['numero'])) {
            $numero = (int) $_POST['numero'];

            function fatorial($numero)
            {
                if ($numero <= 1) {
                    return 1;
                }
                return $numero * fatorial($numero - 1);
            }

            if ($numero < 0) {
                echo "Número inválido!";
            } else {
                echo "Fatorial de $numero é: " . fatorial($numero);
            }
        }

        ?>
    </p>





</body>

</html>