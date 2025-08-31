<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>PTI - Linguagens de Servidor</title>
</head>
<body>
    <h1>Classificação do IMC</h1>

    <form method="get" action="">
        <label for="imc">Digite o valor do seu IMC:</label>
        <input type="number" step="0.01" name="imc" id="imc" required>
        <button type="submit">Calcular</button>
    </form>

    <?php
    if (isset($_GET['imc'])) {
        $imc = floatval($_GET['imc']);

        function classificarIMC($imc) {
            $faixas = [
                ["max" => 18.5, "classificacao" => "Magreza"],
                ["min" => 18.51, "max" => 24.9, "classificacao" => "Saudável"],
                ["min" => 25.0, "max" => 29.9, "classificacao" => "Sobrepeso"],
                ["min" => 30.0, "max" => 34.9, "classificacao" => "Obesidade Grau I"],
                ["min" => 35.0, "max" => 39.9, "classificacao" => "Obesidade Grau II"],
                ["min" => 40.0, "classificacao" => "Obesidade Grau III"]
            ];

            foreach ($faixas as $faixa) {
                if (isset($faixa["max"]) && $imc <= $faixa["max"] && (!isset($faixa["min"]) || $imc >= $faixa["min"])) {
                    return "Seu IMC é de <strong>" . number_format($imc, 2) . "</strong>, e você está classificado como <strong>" . $faixa["classificacao"] . "</strong>.";
                } elseif (isset($faixa["min"]) && !isset($faixa["max"]) && $imc >= $faixa["min"]) {
                    return "Seu IMC é de <strong>" . number_format($imc, 2) . "</strong>, e você está classificado como <strong>" . $faixa["classificacao"] . "</strong>.";
                }
            }
        }

        echo "<p>" . classificarIMC($imc) . "</p>";
    }
    ?>
</body>
</html>
