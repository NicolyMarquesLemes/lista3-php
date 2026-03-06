<!DOCTYPE html>
 <html lang="pt-BR">
 <head> <meta charset="UTF-8"> 
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 7</title>
  <link rel="stylesheet" href="estilo.css">

 </head>
  <body> <h1>Exercício 7</h1>

<form action="index.php" method="POST"> 

<label>Nome:</label>
<input type="text" name="nome" required>
<br><br>

<label>Sexo:</label>
<select name="sexo" required>
    <option value="">Selecione</option>
    <option value="Masculino">Masculino</option>
    <option value="Feminino">Feminino</option>
    <option value="Outro">Outro</option>
</select>
<br><br>

<button type="submit">Enviar</button>

</form>

<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $nome = trim($_POST['nome'] ?? '');
    $sexo = $_POST['sexo'] ?? '';

    if($nome === '' || $sexo === ''){
        echo "<p style='color:red;'>Por favor, preencha todos os campos!</p>";
    } else {
        echo "<p>Nome: $nome</p>";
        echo "<p>Sexo selecionado: $sexo</p>";
    }
}
?>

</body> 
 </html>