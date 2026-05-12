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

        function aplicarCallback($array, $callback)
        {
            $resultado = [];

            foreach ($array as $item) {
                $resultado[] = $callback($item);
            }
            return $resultado;
        }

        $numeros = [1, 2, 3, 4];

        $resultado = aplicarCallback($numeros, function ($n) {
            return $n * 2;
        });

        print_r($resultado);


        ?>

    </p>




</body>

</html>