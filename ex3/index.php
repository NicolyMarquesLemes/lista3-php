<!DOCTYPE html>
 <html lang="pt-BR">
 <head> <meta charset="UTF-8"> 
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 3</title>
  <link rel="stylesheet" href="estilo.css">

 </head>
  <body> <h1>Exercício 3</h1>

<form action="index.php" method="POST"> 

<label>Número 1:</label>
<input type="number" name="num1" required>

<label>Número 2:</label>
<input type="number" name="num2" required>


 <button type="submit">Calcular</button>

</form> 
<?php 
if(isset($_POST['num1']) && isset($_POST['num2'])){

    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];

    $soma = $num1 + $num2;

    echo "<p>Resultado da soma: $soma</p>";
}

?>
 

 </body> 
 </html>