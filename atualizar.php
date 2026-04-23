<?php 
require 'conexao.php'; 
$id = $_POST['id']; 
$nome = trim($_POST['nome']); 
$email = trim($_POST['email']);  
$valorvenda = trim($_POST['valorvenda']); 
$valorcompra = trim($_POST['valorcompra']);  

if ($nome == '' || $email == ''|| $valorvenda == ''|| $valorcompra == '') { 
    die("Preencha tudo.");
}
$sql = "UPDATE usuarios SET nome = :nome, email = :email, valorvenda = :valorvenda, valorcompra = :valorcompra WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([
  ':nome' => $nome,
  ':email' => $email,
   ':valorvenda' => $valorvenda,
  ':valorcompra' => $valorcompra,

  ':id' => $id
 ]);
header("Location: index.php");
exit;                                        