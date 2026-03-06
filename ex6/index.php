<!DOCTYPE html>
 <html lang="pt-BR">
 <head> <meta charset="UTF-8"> 
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 6</title>
  <link rel="stylesheet" href="estilo.css">

 </head>
  <body> <h1>Exercício 6</h1>

<form action="index.php" method="POST"> 

<label>Nome:</label>
<input type="text" name="nome" required>
<br><br>

<label>Email:</label>
<input type="email" name="email" required>
<br><br>

<label>Idade:</label>
<input type="number" name="idade" required>
<br><br>

<button type="submit">Cadastrar</button>

</form>

<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $idade = trim($_POST['idade'] ?? '');

    if($nome === '' || $email === '' || $idade === ''){
        echo "<p style='color:red;'>Por favor, preencha todos os campos!</p>";
    } else {
        echo "<h2>Cadastro realizado com sucesso!</h2>";
        echo "<p>Nome: $nome</p>";
        echo "<p>Email: $email</p>";
        echo "<p>Idade: $idade</p>";
    }
}
?>

</body> 
 </html>