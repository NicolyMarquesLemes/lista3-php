<!DOCTYPE html>
 <html lang="pt-BR">
 <head> <meta charset="UTF-8"> 
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 1</title>
  <link rel="stylesheet" href="estilo.css">

 </head>
  <body> <h1>Exercício 1</h1>

<form action="index.php" method="POST"> 

<label>Nome:</label> 
<input type="text" name="nome">

 <button type="submit">Enviar</button>

</form> <?php if(isset($_POST['nome'])){
 $nome = $_POST['nome']; 
 echo "Olá, " . $nome . "!"; } ?>

 </body> 
 </html>