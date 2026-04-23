<!doctype html>
<html lang="pt-br">
 
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
 
<body class="bg-ligth">
  <?php
  $nome = $_GET['nome'] ?? '';
  $email = $_GET['email'] ?? '';
  $valorcompra = $_GET['valorcompra'] ?? '';
  $valorvenda = '';
 
  if ($valorcompra !== '') {
    $valorvenda = $valorcompra * 1.4;
  }
  ?>
  <div class="container mt-5">
    <div class="card p-4 shadow">
      <h3 class="mb-3">Cadastro</h3>
 
      <form action="validar.php" method="POST">
        <div class="mb-3">
          <label for="inputnomel4" class="form-label">Nome</label>
          <input type="text" name="nome" class="form-control" value="<?php echo $nome; ?>" required>
        </div>
 
        <div class="mb-3">
          <label for="inputemail14" class="form-label">email</label>
          <input type="text" name="email" class="form-control" value="<?php echo $email; ?>" required>
        </div>
 
        <div class="mb-3">
          <label for="inputvalorcompra14" class="form-label">valor compra:</label>
          <input type="number" step="0.01" name="valorcompra" class="form-control" value="<?php echo $valorcompra; ?>"
            required>
        </div>
        <?php
        if ($valorcompra !== '') {
          ?>
 
          <div class="mb-3">
            <label>Valor venda com 40%:</label>
            <input type="number" step="0.01" name="valorvenda" class="form-control" value="<?php echo $valorvenda; ?>"
              readonly>
          </div>
          <?php
        }
        ?>
 
 
        <button type="submit" class="btn btn-primary">Enviar</button>
 
      </form>
 
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
</body>
 
</html>
 