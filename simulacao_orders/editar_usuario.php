<?php
session_start();
require "conexao.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$cpf = $_GET['cpf'];

$sql = "SELECT * FROM clientes WHERE cpf='$cpf'";
$res = mysqli_query($con, $sql);
$u = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Editar Usuário</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">

<h1>Editar Usuário</h1>
<a href="crud_usuarios.php">⬅ Voltar</a>
<hr>

<form action="update_usuario.php" method="POST">
    <input type="hidden" name="cpf" value="<?= $u['cpf'] ?>">

    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?= $u['nome'] ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?= $u['email'] ?>" required><br><br>

    <label>Data de Nascimento:</label><br>
    <input type="date" name="data_nascimento" value="<?= $u['data_nascimento'] ?>" required><br><br>

    <button type="submit">Salvar Alterações</button>
</form>

</div>

</body>
</html>
