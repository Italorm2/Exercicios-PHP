<!DOCTYPE html>
<html lang="pt-br"
    <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
</head>

<body>
    <form method="post">
        <input type="number" name="numero">

        <button type="submit">Enviar</button>
    </form>

    <p>

        <?php
        if (isset($_POST['numero']) && isset($_POST['numero'])) {
            $numero = $_POST['numero'];

            for ($i = 1; $i <= $numero; $i++) {
                echo "<br>";

                if ($i % 2 == 0) {
                    echo $i  . " -"  . "Par";
                } else {
                    echo $i  . " -"  . "Ímpar";
                }
            }
        }


        ?>

    </p>







</body>

</html>