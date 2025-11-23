<?php
session_start();
$flash = $_SESSION['flash'] ?? "";
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">

<h1>Login</h1>
<?= $flash ?>

<form action="valida.php" method="post">

<label>CPF</label>
<input type="text" name="cpf" required>

<label>Senha</label>
<input type="password" name="senha" required>

<button type="submit">Entrar</button>

</form>

<a href="cadastro.php">Criar conta</a>

</div>
</body>
</html>
