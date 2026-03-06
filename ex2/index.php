<!DOCTYPE html>
 <html lang="pt-BR">
 <head> <meta charset="UTF-8"> 
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 2</title>
  <link rel="stylesheet" href="estilo.css">

 </head>
  <body> <h1>Exercício 2</h1>

<form action="index.php" method="POST"> 

<label>Nome:</label>
<input type="text" name="nome">

<label>Idade:</label>
<input type="number" name="idade">

 <button type="submit">Enviar</button>

</form> 
<?php if(isset($_POST['nome'])){
 $nome = $_POST['nome']; 
 echo "Nome: " . $nome . "<br>"; 
 } 
 ?>

<?php
if(isset($_POST['idade'])){
    $idade = $_POST['idade'];
    echo "Idade: " . $idade . "<br>";

    if($idade >= 18){
        echo "Você é maior de idade";
    } else {
        echo "Você é menor de idade";
    }

}
?>
 

 </body> 
 </html>