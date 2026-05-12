<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>

<body>
    <form method="POST">
        <input type="text" name="nome">
        <button type="submit">Enviar</button>
    </form>


    <p>


        <?php

        if (isset($_POST['nome'])) {
            $nome = $_POST['nome'];

            function saudacao($nome)
            {
                echo "Olá , $nome! Seja muito bem-vindo.";
            }
            saudacao("Italo");
        }

        ?>

    </p>



</body>

</html>