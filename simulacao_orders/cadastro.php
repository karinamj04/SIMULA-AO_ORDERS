<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Cadastro</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
<h1>Cadastrar Cliente</h1>

<form action="inseri_cliente.php" method="post">

<label>CPF</label>
<input type="text" name="cpf" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Senha</label>
<input type="password" name="senha" required>

<label>Nome</label>
<input type="text" name="nome" required>

<label>Data de nascimento</label>
<input type="date" name="data_nascimento" required>

<button type="submit">Cadastrar</button>
</form>

<a href="login.php">Já tenho conta</a>

</div>
</body>
</html>
