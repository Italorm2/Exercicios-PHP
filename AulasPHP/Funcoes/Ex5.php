<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="POST">
        <input type="number" name="numero">
        <button type="submit">Calcular fatorial</button>
    </form>

    <p>

        <?php
        function fatorial($numero)
        {
            if ($numero <= 1) {
                return 1;
            }
            return $numero * fatorial($numero - 1);
        }

        if (isset($_POST['numero'])) {
            $numero = $_POST['numero'];

            $resultado = fatorial($numero);

            echo "Resultado: $resultado";
        }



        ?>

    </p>

</body>

</html>