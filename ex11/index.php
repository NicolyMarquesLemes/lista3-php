<!DOCTYPE html>
 <html lang="pt-BR">
 <head> <meta charset="UTF-8"> 
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 11</title>
  <link rel="stylesheet" href="estilo.css">

 </head>
  <body> <h1>Exercício 11</h1>

<form action="index.php" method="POST"> 

<label>Nome:</label>
<input type="text" name="nome" required>
<br><br>

<label>Email:</label>
<input type="email" name="email" required>
<br><br>

<label>Assunto:</label>
<input type="text" name="assunto" required>
<br><br>

<label>Mensagem:</label>
<br>
<textarea name="mensagem" rows="5" cols="40" required></textarea>
<br><br>

<button type="submit">Enviar</button>

</form>

<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    // Receber e limpar os dados
    $nome = htmlspecialchars(trim($_POST['nome'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $assunto = htmlspecialchars(trim($_POST['assunto'] ?? ''));
    $mensagem = htmlspecialchars(trim($_POST['mensagem'] ?? ''));

    // Verificar campos vazios
    if($nome === '' || $email === '' || $assunto === '' || $mensagem === ''){
        echo "<p style='color:red;'>Por favor, preencha todos os campos!</p>";
    } else {
        // Mostrar a mensagem enviada
        echo "<h2>Mensagem enviada com sucesso!</h2>";
        echo "<p><strong>Nome:</strong> $nome</p>";
        echo "<p><strong>Email:</strong> $email</p>";
        echo "<p><strong>Assunto:</strong> $assunto</p>";
        echo "<p><strong>Mensagem:</strong><br>$mensagem</p>";
    }
}
?>

</body> 
 </html>