<!DOCTYPE html>
<html lang="pt-br"
    <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Alunos</title>
</head>

<body>

    <h2>Alunos</h2>
    <p>

        <?php

        $alunos = ["Italo", "Jõao", "Erick", "Julia", "Ana"];

        foreach ($alunos as $aluno) {
            echo $aluno . "<br>";
        }

        echo "Quantidade: " . count($alunos) . "<br>";
        echo "Primeiro aluno: " . $alunos[0] . "<br>";
        echo "Ultimo aluno: " . $alunos[count($alunos) - 1];







        ?>

    </p>

</body>

</html>