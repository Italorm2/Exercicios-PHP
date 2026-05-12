<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documento</title>
</head>

<body>
    <form method="post">
        <input type="number" name="numero" placeholder="Digite o numero" required>
        <button type="submit">calcular</button>


    </form>

    <p>

        <?php

        if (isset($_POST['numero'])) {
            $n = $_POST['numero'];
        }

        function fatorial($n)
        {
            if ($n <= 1) {
                return 1;
            }
            return $n  * fatorial($n - 1);
        }

        if ($n < 0) {
            echo "Numero Inválido";
        } else {
            echo "fatorial do $n é: " . fatorial($n);
        }

        ?>

    </p>


</body>

</html>