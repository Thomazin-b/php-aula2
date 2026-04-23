<?php
require 'conexao.php';
 
//verifica se veio via POST
if ($_SERVER["REQUEST_METHOD"] !== "POST"){
    die("Acesso inválido.");
}
 
// Pegando dados com segurança
$nome = trim ($_POST['nome'] ?? '');
$email = trim ($_POST['email'] ?? '');
$valorcompra = trim($_POST['valorcompra'] ?? '');
$valorvenda = trim($_POST['valorvenda'] ?? '');
 
//Validação
if($nome === '' || $email === '' || $valorcompra ==='' || $valorvenda === '') {
    die("Preencha todos os campos.");
}
if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    die("Email inválido.");
}
if (strlen($nome)> 40 || strlen ($email) > 40){
    die("Dados muito longos.");
}
// INSERÇÃO SEGURA (PDO)
try{
    $sql = "INSERT INTO usuarios (nome, email, valorcompra, valorvenda) VALUES (:nome, :email, :valorcompra, :valorvenda)";
    $stmt = $conn-> prepare($sql);
 
    $stmt->execute([
        ':nome' => $nome,
        ':email' => $email,
        ':valorcompra' => $valorcompra,
        ':valorvenda' => $valorvenda
    ]);
 
    $sucesso = true;
 
} catch (PDOException $e) {
    $sucesso = false;
    $erro = "Erro ao salvar no banco.";
};
?>
<head>
    <meta charset="utf-8">
<!--<meta name="viewport" content="width=device-width, initial-scale=1">-->
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body class="bg-light">
 
<div class="container mt-5">
    <div class="card p-4 shpdow text-center">
 
    <?php if($sucesso):?>
        <div class="alert alert-success">
            Cadastro realizado com sucesso!
        </div>
    <?php else:?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($erro); ?>
    </div>
    <?php endif; ?>
 
    <a href="index.php" class="btn btn-primary mt-3">Voltar</a>
 
    </div>
    </div>
    </body>
    </html>
 
 

