<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="width=device-width , initial-sclale=1.0">
    <tittle>Document</tittle>
</head>


<body>
    <form method="post">
        <input type="password" name="senha" placeholder="digite sua senha">
        <button type="submit">Enviar</button>
    </form>

    <p>


        <?php

        $tentativas = 3;

        if (isset($_POST['senha'])) {
            $senha = $_POST['senha'];

            for ($i = 0; $i < $tentativas; $i++) {
                if ($senha == 'php123') {
                    echo 'Acesso liberado!';
                    break;
                } else {
                    echo 'Senha incorreta! Você tem ' . ($tentativas - $i - 1) . ' tentativa(s) restante(s).<br>';
                    break;
                }
            }
        }

        ?>




    </p>



</body>






























</html>