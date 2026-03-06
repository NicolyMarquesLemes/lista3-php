<!DOCTYPE html>
 <html lang="pt-BR">
 <head> <meta charset="UTF-8"> 
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 9</title>
  <link rel="stylesheet" href="estilo.css">

 </head>
  <body> <h1>Exercício 9</h1>

<form action="index.php" method="POST"> 

<label><input type="checkbox" name="linguagens[]" value="HTML"> HTML</label><br>
<label><input type="checkbox" name="linguagens[]" value="CSS"> CSS</label><br>
<label><input type="checkbox" name="linguagens[]" value="JavaScript"> JavaScript</label><br>
<label><input type="checkbox" name="linguagens[]" value="PHP"> PHP</label><br>
<label><input type="checkbox" name="linguagens[]" value="Java"> Java</label><br><br>

<button type="submit">Enviar</button>

</form>

<?php
if(isset($_POST['linguagens']) && is_array($_POST['linguagens'])){

    $linguagens = $_POST['linguagens'];

    if(count($linguagens) > 0){
        echo "<p>Linguagens escolhidas:</p><ul>";
        foreach($linguagens as $linguagem){
            echo "<li>$linguagem</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>Nenhuma linguagem selecionada.</p>";
    }

}
?>


</body> 
 </html>