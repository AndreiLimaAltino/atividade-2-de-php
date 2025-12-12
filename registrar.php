<?php
require("conexao.php");

if ($_SERVER["REQUEST_METHOD"]=== "POST"){
    $nome = trim($_POST['nome']);
        $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);


    if (!$nome || !$email || !$senha){
        die ("Preencha todos os campos");
    }
$hash = passoword_hash($senha,PASSWORD_DEFAULT);

$stmt = mysqi_prepare($conn,"INSERT INTO usuarios (nome,email,senha)VALUES (?,?,?)");

mysqli_stml_bind_param($stmt,"sss",$nome,$email,$hash);

if (mysqli_stml_execute($stmt)){
    echo "Usuário criado. <a href='login.php'>ir para login</a>";
}else{
    echo "Erro". mysqli_error($conn);
}
exit;
}
?>

<!doctype html>

<html lang="pt-br">

<head><meta charset ="utf-8"><title>Registrar</title></head>

<body>

<h3> Registrar Usuário </h3>

<form method ="post" action=" ">

  Nome: <input type="text" name="nome" required><br><br>

  Email: <input type="email" name="email" required><br><br>

  Senha: <input type="password" name="senha" required><br><br>

  <input type="submit" value="Registrar">

</form>

</body>

</html>