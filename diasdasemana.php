<!DOCTYPE html>
<html lang="pt-br"
    <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
</head>

<body>
    <form method="post">
        <input type="number" name="numero" placeholder="Digite o dia da semana" required>

        <button type="submit">Enviar</button>
    </form>

    <p>

        <?php
        if (isset($_POST['numero']) && isset($_POST['numero'])) {
            $numero = $_POST['numero'];

            switch ($numero) {
                case 1:
                    echo "Segunda-feira";
                    break;
                case 2:
                    echo "Terça-feira";
                    break;
                case 3:
                    echo "Quarta-feira";
                    break;
                case 4:
                    echo "Quinta-feira";
                    break;
                case 5:
                    echo "Sexta-feira";
                    break;
                case 6:
                    echo "Sabádo";
                    break;
                case 7:
                    echo "Domingo";
                    break;
                default:
                    echo "Dia da semana inexistente";
                    break;
            }
        }

        ?>

    </p>

</body>