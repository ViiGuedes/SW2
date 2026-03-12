
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>processa</title>
</head>
<body>
<?php

$nome = $_POST['nome'];
$email = $_POST['email']; 
$idade = $_POST['idade'];
$ano_atual = date ('Y');
$ano_nasc = $ano_atual - $idade;

?>

<p> O nome é : <?php echo $nome; ?> </p>
<p> O email é : <?php echo $email; ?> </p>
<p> O idade é : <?php echo $idade; ?> </p>
<p> Seu ano de nascimento é : <?php echo $ano_nasc; ?> <p>

   <?php

if ($idade >= 18) {
    echo "<p sytle='color:red;'> VOCÊ É MAIOR DE IDADE </p>";
 }

else {
    echo "<p sytle='color:blue;'> VOCÊ É MENOR DE IDADE </p>"; 
}



echo "<h1> LISTA DE CLIENTES </h1>";
echo " <ul>";
// LACO DE REPETICAO
for ($i=0; $i <=3 ; $i++) { 
    echo "<li> Cliente $i </li>";
}

echo "</ul>";
?>

<!-- <h1> LISTA DE CLIENTES </h1>
<ul>
    <LI> Cliente 1 </LI>
    <LI> Cliente 2 </LI>
    <LI> Cliente 3 </LI>

</ul> -->



</body>
</html>