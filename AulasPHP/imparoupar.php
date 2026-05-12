<!DOCTYPE html>
<html lang="pt-br"
    <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
</head>

<body>
    <form method="post">
        <h2>Digite um numero </h2>
        <h3>para saber se ele é impar ou par</h3>
        <input type="number" name="numero">

        <button type="submit">Enviar</button>
    </form>

    <p>

        <?php

        $matriz = [
            [2, 4, 6],
            [1, 3, 5],
            [7, 8, 9]
        ];


        echo "<table style='border-collapse: collapse;'>";

        for ($i = 0; $i < 3; $i++) {
            echo "<tr>";
            for ($j = 0; $j < 3; $j++) {
                echo "<td style='border:1px solid black; padding:10px; text-align:center;'>";
                echo $matriz[$i][$j];
                echo "</td>";
            }
            echo "</tr>";
        }

        echo "</table>";

        echo "<br>";


        $soma = 0;

        for ($i = 0; $i < 3; $i++) {
            for ($j = 0; $j < 3; $j++) {
                $soma += $matriz[$i][$j];
            }
        }

        echo "Soma total: " . $soma;

        echo "<br><br>";

        echo "Diagonal principal:<br>";

        for ($i = 0; $i < 3; $i++) {
            echo $matriz[$i][$i] . "<br>";
        }

        ?>

    </p>







</body>

</html>