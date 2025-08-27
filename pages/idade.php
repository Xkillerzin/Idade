<?php
$nome = $_GET["nome"];
$idade = filter_input(INPUT_GET, "idade", FILTER_VALIDATE_INT);



$faixaEtaria = "";
 {
    if ($idade < 12) {
        $faixaEtaria = "Criança";
    } elseif ($idade <= 12 && $idade < 18) {
        $faixaEtaria = "Adolescente";
    } elseif ($idade <= 18 && $idade <= 25) {
        $faixaEtaria = "Jovem";
    } elseif ($idade < 25 && $idade <= 60) {
        $faixaEtaria = "Adulto";
    } else {
        $faixaEtaria = "Melhor Idade";
    }
    $mensagemPrincipal = "<p> Bem Vindo: " . $nome . "</p>" .
                   "<p> Sua idade é: " . $idade . "</p>".
                   "<p> Você é: " . $faixaEtaria . "</p>";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maioridade</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
    <h1>Maioridade</h1>
    <?php echo $mensagemPrincipal . " " ?>
</body>
</html>