<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela</title>
</head>

<body>

    <p>

        <?php

        $matriz = [[12, 7, 14], [12, 20, 55], [5, 12, 30]];



        echo "<table border='1'>";
        for ($i = 0; $i < count($matriz); $i++) {
            echo "<tr>";

            for ($j = 0; $j < count($matriz[$i]); $j++) {
                echo "<td>" . $matriz[$i][$j] . "<td>";
            }
            echo "</tr>";
        }

        echo "</table>";

        $soma = 0;


        for ($i = 0; $i < count($matriz); $i++) {
            for ($j = 0; $j < count($matriz[$i]); $j++) {
                $soma = $soma + $matriz[$i][$j];
            }
        }

        echo "Soma total: " .  "$soma";


        echo "<br>";

        for ($i = 0; $i < count($matriz); $i++) {
            echo $matriz[$i][$i] . "--- "  .  "<br>";
        }



        ?>

    </p>


</body>

</html>