<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documento</title>
</head>

<body>
    <form method="POST">
        <input type="number" name="termos" placeholder="quantos termos?" required>
        <button type="submit">Gerar</button>





        <p>
            <?php

            if (isset($_POST['termos'])) {
                $termos = (int) $_POST['termos'];
                $a = 0;
                $b = 1;


                for ($i = 0; $i < $termos; $i++) {
                    echo $a . ' ';
                    [$a, $b] = [$b, $a + $b];
                }
            }













            ?>


        </p>

</body>

</html>