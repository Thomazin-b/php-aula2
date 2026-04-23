<?php
$nome = $_POST['nome'];
$email = $_POST['email'];
$valorcompra = $_POST['valorcompra'] ?? '' ;

if(empty($nome) || empty($email) || empty($valorcompra)){
    echo "preencha todos os campos!";
    exit;
}
$valorvenda = $valorcompra * 1.4;
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>

  
  <body class = "bg-ligth">
   <div class = "container mt-5">
    <div class= "card p-4 shadow">
        <h3 class="mb-3">cadastro</h3>

        <P><strong>nome:</strong> <?php echo $nome; ?></p>
        <P><strong>email:</strong> <?php echo $email; ?></p>

        <p><strong>Valor da Compra:</strong>RS<?php echo number_format($valorcompra, 2,',', ',');?></p>
 
        <p><strong>Valor de Venda:</strong>RS<?php echo number_format($valorvenda, 2,',', ',');?></p>
 
        <div class="d-flex gap-2 mt-3">

        <form action="salvar.php" method="POST">
        <input type="hidden" name="nome" value="<?php echo $nome;?>">
        <input type="hidden" name="email" value="<?php echo $email; ?>">
        <input type="hidden" name="valorcompra" value="<?php echo $valorcompra; ?>">
        <input type="hidden" name="valorvenda" value="<?php echo $valorvenda; ?>">

        <button type="submit" class="btn btn-success">
        cadastrar no banco
        </button>
        </form>

        <form action="cadastrar.php" method="GET">
        <input type="hidden" name="nome" value="<?php echo $nome; ?>">
        <input type="hidden" name="email" value="<?php echo $email; ?>">
        <input type="hidden" name="valorcompra" value="<?php echo $valorcompra; ?>">

        <button type="submit" class="btn btn-warning">
        voltar e alterar
        </button>
        </form>