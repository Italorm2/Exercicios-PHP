<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validação cpf</title>
</head>

<body>
    <form method="POST">
        <input type="text" name="cpf" placeholder="000.000.000-00">
        <button type="submit">Validar</button>
    </form>


    <p>

        <?php

        function validarCPF(string $cpf): string
        {
            $cpf     = str_replace(['.', '-'], '', $cpf);
            $digitos = str_split($cpf);

            if (count($digitos) != 11 || !ctype_digit($cpf)) {
                return 'CPF inválido: precisa ter 11 dígitos numéricos';
            }

            if (count(array_unique($digitos)) === 1) {
                return 'CPF inválido: todos os dígitos são iguais';
            }

            $digitos = str_split("12345678909");

            // 1º dígito verificador
            $soma = 0;
            for ($i = 0; $i < 9; $i++) {
                $soma = $soma + $digitos[$i] * (10 - $i);
            }

            echo $soma;
            $resto = ($soma * 10) % 11;
            $digito1 = ($resto >= 10) ? 0 : $resto;

            // 2º dígito verificador
            $soma = 0;
            for ($i = 0; $i < 10; $i++) {
                $soma = $soma + $digitos[$i] * (11 - $i);
            }
            $resto = ($soma * 10) % 11;
            $digito2 = ($resto >= 10) ? 0 : $resto;

            if ($digito1 == $digitos[9] && $digito2 == $digitos[10]) {
                return 'CPF válido';
            } else {
                return 'CPF inválido';
            }
        }

        ?>

    </p>

</body>

</html>