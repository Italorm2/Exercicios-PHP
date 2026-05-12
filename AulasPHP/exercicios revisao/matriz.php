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

        $numeros = [[1, 2, 3], [3, 5, 9], [4, 6, 9]];

        echo "<table border='1'>";
        foreach ($numeros as $linha) {
            echo "<tr>";
            foreach ($linha as $valor) {
                echo "<td>$valor</td>";
            }
            echo "</tr>";
        }
        echo "</table>";

        $soma = 0;
        foreach ($numeros as $linha) {
            foreach ($linha as $valor) {
                $soma += $valor;
            }
        }
        echo "A soma total é: $soma";

        echo "<br>Diagonal principal:<br>";
        foreach ($numeros as $i => $linha) {
            echo $linha[$i] . "<br>";
        }

        ?>






    </p>




</body>

</html>