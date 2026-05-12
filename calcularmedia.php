<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <h2>calcularMedia</h2>
    <p>

        <?php

        function calcularMedia($n1, $n2, $n3)
        {
            $media = ($n1 + $n2 + $n3) / 3;

            if ($media >= 7) {
                echo "Aprovado ";
            } else {
                echo "Reprovado ";
            }
        }

        echo calcularMedia(8, 7, 9);


        ?>


    </p>



</body>

</html>