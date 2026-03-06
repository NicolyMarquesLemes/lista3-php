<!DOCTYPE html>
 <html lang="pt-BR">
 <head> <meta charset="UTF-8"> 
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 10</title>
  <link rel="stylesheet" href="estilo.css">

 </head>
  <body> <h1>Exercício 10</h1>

<form action="index.php" method="POST"> 

<label>Nome:</label>
<input type="text" name="nome" required>
<br><br>

<label>Email:</label>
<input type="email" name="email" required>
<br><br>

<label>Senha:</label>
<input type="password" name="senha" required>
<br><br>

<label>Idade:</label>
<input type="number" name="idade" required>
<br><br>

<label>Sexo:</label>
<label><input type="radio" name="sexo" value="Masculino" required> Masculino</label>
<label><input type="radio" name="sexo" value="Feminino"> Feminino</label>
<label><input type="radio" name="sexo" value="Outro"> Outro</label>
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

<label>Linguagens favoritas:</label><br>
<label><input type="checkbox" name="linguagens[]" value="HTML"> HTML</label><br>
<label><input type="checkbox" name="linguagens[]" value="CSS"> CSS</label><br>
<label><input type="checkbox" name="linguagens[]" value="JavaScript"> JavaScript</label><br>
<label><input type="checkbox" name="linguagens[]" value="PHP"> PHP</label><br>
<label><input type="checkbox" name="linguagens[]" value="Java"> Java</label><br><br>

<button type="submit">Cadastrar</button>

</form>

<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $nome = htmlspecialchars(trim($_POST['nome'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $senha = htmlspecialchars(trim($_POST['senha'] ?? ''));
    $idade = htmlspecialchars(trim($_POST['idade'] ?? ''));
    $sexo = htmlspecialchars($_POST['sexo'] ?? '');
    $cidade = htmlspecialchars($_POST['cidade'] ?? '');
    $linguagens = $_POST['linguagens'] ?? [];

    if($nome === '' || $email === '' || $senha === '' || $idade === '' || $sexo === '' || $cidade === ''){
        echo "<p style='color:red;'>Por favor, preencha todos os campos obrigatórios!</p>";
    } else {
        echo "<h2>Cadastro realizado com sucesso!</h2>";
        echo "<p>Nome: $nome</p>";
        echo "<p>Email: $email</p>";
        echo "<p>Idade: $idade</p>";
        echo "<p>Sexo: $sexo</p>";
        echo "<p>Cidade: $cidade</p>";

        echo "<p>Linguagens favoritas:</p>";
        if(count($linguagens) > 0){
            echo "<ul>";
            foreach($linguagens as $linguagem){
                echo "<li>".htmlspecialchars($linguagem)."</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>Nenhuma linguagem selecionada.</p>";
        }
    }
}
?>


</body> 
 </html>