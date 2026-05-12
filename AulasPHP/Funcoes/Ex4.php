<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <p>
        <?php

        $numeros = [1, 5, 4, 2, 6];

        $npares = array_filter($numeros, fn($n) => $n % 2 == 0);

        print_r($npares);




        ?>
    </p>



</body>

</html>