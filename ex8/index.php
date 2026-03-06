<!DOCTYPE html>
 <html lang="pt-BR">
 <head> <meta charset="UTF-8"> 
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 8</title>
  <link rel="stylesheet" href="estilo.css">

 </head>
  <body> <h1>Exercício 8</h1>

<form action="index.php" method="POST"> 

<label>Nome:</label>
<input type="text" name="nome" required>
<br><br>

<label>Cidade:</label>
<select name="cidade" required>
    <option value="">Selecione</option>
    <option value="Sapucaia">Sapucaia</option>
    <option value="Esteio">Esteio</option>
    <option value="São Leopoldo">São Leopoldo</option>
    <option value="Porto Alegre">Porto Alegre</option>
</select>
<br><br>

<button type="submit">Enviar</button>

</form>

<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $nome = trim($_POST['nome'] ?? '');
    $cidade = $_POST['cidade'] ?? '';

    if($nome === '' || $cidade === ''){
        echo "<p style='color:red;'>Por favor, preencha todos os campos!</p>";
    } else {
        echo "<p>$nome mora em $cidade</p>";
    }
}
?>


</body> 
 </html>