<?php
function calcularICMS($valor) {
    return $valor * 0.18; // 18%
}

function calcularIPI($valor) {
    return $valor * 0.10; // Exemplo: 10%
}

function calcularISS($valor) {
    return $valor * 0.05; // Exemplo: 5%
}

function calcularPISCOFINS($valor, $regime = "cumulativo") {
    if ($regime === "cumulativo") {
        $pis = $valor * 0.0065;
        $cofins = $valor * 0.03;
    } else {
        $pis = $valor * 0.0165;
        $cofins = $valor * 0.076;
    }
    return $pis + $cofins;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Cálculo de Impostos</title>
</head>
<body>
    <h2>Cálculo de Impostos</h2>
    <form method="post">
        Nome do Produto/Serviço: <input type="text" name="nome" required><br><br>
        Valor: <input type="number" step="0.01" name="valor" required><br><br>
        Tipo: 
        <select name="tipo" required>
            <option value="produto">Produto</option>
            <option value="servico">Serviço</option>
        </select><br><br>
        Regime: 
        <select name="regime" required>
            <option value="cumulativo">Cumulativo</option>
            <option value="nao-cumulativo">Não Cumulativo</option>
        </select><br><br>
        <input type="submit" value="Calcular">
    </form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $valor = (float)$_POST["valor"];
    $tipo = strtolower($_POST["tipo"]);
    $regime = strtolower($_POST["regime"]);

    $totalImpostos = 0;

    // ICMS sempre aplicável
    $icms = calcularICMS($valor);
    $totalImpostos += $icms;

    // IPI só para produtos
    if ($tipo === "produto") {
        $ipi = calcularIPI($valor);
        $totalImpostos += $ipi;
    }

    // ISS só para serviços
    if ($tipo === "serviço" || $tipo === "servico") {
        $iss = calcularISS($valor);
        $totalImpostos += $iss;
    }

    // PIS/COFINS sempre aplicável
    $pisCofins = calcularPISCOFINS($valor, $regime);
    $totalImpostos += $pisCofins;

    $precoFinal = $valor + $totalImpostos;

    echo "<h3>Resumo do cálculo de impostos:</h3>";
    echo "Nome: $nome<br>";
    echo "Valor original: R$ " . number_format($valor, 2, ',', '.') . "<br>";
    echo "ICMS: R$ " . number_format($icms, 2, ',', '.') . "<br>";
    if ($tipo === "produto") {
        echo "IPI: R$ " . number_format($ipi, 2, ',', '.') . "<br>";
    }
    if ($tipo === "serviço" || $tipo === "servico") {
        echo "ISS: R$ " . number_format($iss, 2, ',', '.') . "<br>";
    }
    echo "PIS/COFINS: R$ " . number_format($pisCofins, 2, ',', '.') . "<br>";
    echo "<b>Total de Impostos: R$ " . number_format($totalImpostos, 2, ',', '.') . "</b><br>";
    echo "<b>Preço Final: R$ " . number_format($precoFinal, 2, ',', '.') . "</b><br>";
}
?>
</body>
</html>
