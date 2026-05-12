<!DOCTYPE html>
<html>

<head>
    <title>Validador de CPF</title>
</head>

<body>

    <form method="POST">
        <label>Digite o CPF:</label>
        <input type="text" name="cpf" placeholder="000.000.000-00" required>
        <button type="submit">Validar</button>
    </form>

    <br>

    <?php

    if (isset($_POST['cpf'])) {


        $cpf = preg_replace('/[^0-9]/', '', $_POST['cpf']);


        if (strlen($cpf) != 11) {
            echo "CPF inválido";
            return;
        }


        if (preg_match('/(\d)\1{10}/', $cpf)) {
            echo "CPF inválido";
            return;
        }


        $soma = 0;
        for ($i = 0, $peso = 10; $i < 9; $i++, $peso--) {
            $soma = $soma + $cpf[$i] * $peso;
        }

        $resto = ($soma * 10) % 11;
        if ($resto == 10) {
            $resto = 0;
        }

        if ($resto != $cpf[9]) {
            echo "CPF inválido";
            return;
        }

        $soma = 0;
        for ($i = 0, $peso = 11; $i < 10; $i++, $peso--) {
            $soma = $soma + $cpf[$i] * $peso;
        }

        $resto = ($soma * 10) % 11;
        if ($resto == 10) {
            $resto = 0;
        }

        if ($resto != $cpf[10]) {
            echo "CPF inválido";
            return;
        }


        echo "CPF válido";
    }

    ?>

</body>

</html>