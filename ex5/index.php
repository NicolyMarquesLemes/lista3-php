<!DOCTYPE html>
 <html lang="pt-BR">
 <head> <meta charset="UTF-8"> 
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 5</title>
  <link rel="stylesheet" href="estilo.css">

 </head>
  <body> <h1>Exercício 5</h1>

<form action="index.php" method="POST"> 

<label>Digite um número:</label>
    <input type="number" name="numero" required>
    <button type="submit">Verificar</button>
</form>

<?php
if(isset($_POST['numero'])){
    $numero = $_POST['numero'];

    if($numero % 2 == 0){
        echo "<p>O número $numero é Par</p>";
    } else {
        echo "<p>O número $numero é Ímpar</p>";
    }
}
?>

</body> 
 </html>