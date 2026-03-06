<!DOCTYPE html>
 <html lang="pt-BR">
 <head> <meta charset="UTF-8"> 
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 4</title>
  <link rel="stylesheet" href="estilo.css">

 </head>
  <body> <h1>Exercício 4</h1>

<form action="index.php" method="POST"> 

<label>Número 1:</label>
<input type="number" name="num1" required>

<br><br>

<label>Número 2:</label>
<input type="number" name="num2" required>

<br><br>

<label>Operação:</label>
<select name="operacao">
<option value="somar">Somar</option>
<option value="subtrair">Subtrair</option>
<option value="multiplicar">Multiplicar</option>
<option value="dividir">Dividir</option>
</select>

<button type="submit">Calcular</button>

</form>

<?php

if(isset($_POST['num1']) && isset($_POST['num2']) && isset($_POST['operacao'])){

    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operacao = $_POST['operacao'];

    if($operacao == "somar"){
        $resultado = $num1 + $num2;
    }

    elseif($operacao == "subtrair"){
        $resultado = $num1 - $num2;
    }

    elseif($operacao == "multiplicar"){
        $resultado = $num1 * $num2;
    }

    elseif($operacao == "dividir"){
        if($num2 != 0){
            $resultado = $num1 / $num2;
        }else{
            echo "Não é possível dividir por zero.";
            exit;
        }
    }

    echo "<p>Resultado: $resultado</p>";
}

?>

 

 </body> 
 </html>