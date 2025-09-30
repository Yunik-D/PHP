<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora</title>
</head>
<body>
    <form method="POST">
    <label for="n1">Valor 1: <input type="number" name="n1" required></label><br>
    <label for="n2">Valor 2: <input type="number" name="n2" required></label><br>
    <label>Escolha a operação desejada:
        <select name="operacao" required>
            <option value="soma">+</option>
            <option value="subtracao">-</option>
            <option value="multiplicacao">*</option>
            <option value="divisao">/</option>
        </select>
    </label><br>
    <button type="submit">Calcular</button><br>
    
</form>

<?php
require_once "Calculadora.php"; //inclui a classe Calculadora.php. require_once é usado para incluir arquivos externos e impedir redeclarações de classes.

    if (isset($_POST["n1"], $_POST["n2"], $_POST["operacao"])) { //verifica se os dados foram enviados
        $n1 = $_POST["n1"]; //pega os valores do formulário
        $n2 = $_POST["n2"];
        $operacao = $_POST["operacao"];
        $resultado = new Calculadora(); //cria um objeto da classe Calculadora

        switch ($operacao) { //verifica a operação escolhida
            case "soma": //se for soma
                $resultado->soma($n1, $n2); //chama o método soma do objeto
                echo $resultado->mostraResultado(); //mostra o resultado
                break;
            case "subtracao":
                $resultado->subtracao($n1, $n2);
                echo $resultado->mostraResultado();
                break;
            case "multiplicacao":
                $resultado->multiplicacao($n1, $n2);
                echo $resultado->mostraResultado();
                break;
            case "divisao":
                $resultado->divisao($n1, $n2);
                echo $resultado->mostraResultado();
                break;
            default:
                die("Operação inválida."); //se a operação for inválida, encerra o script
        }
    }

?>
</body>
</html>