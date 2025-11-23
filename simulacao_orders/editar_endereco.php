<?php
session_start();
require "conexao.php";

// segurança
if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'cliente') {
    header("Location: login.php");
    exit;
}

$cpf = $_SESSION['user']['cpf'];
$id = $_GET['id'];

$sql = "SELECT * FROM enderecos WHERE id=$id AND cliente_cpf='$cpf'";
$res = mysqli_query($con, $sql);
$e = mysqli_fetch_assoc($res);

if (!$e) {
    die("Endereço não encontrado!");
}

// SE FOI POST → ATUALIZA
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $cep = $_POST['cep'];
    $logradouro = $_POST['logradouro'];
    $numero = $_POST['numero'];
    $complemento = $_POST['complemento'];
    $referencia = $_POST['referencia'];

    $sql = "
        UPDATE enderecos
        SET cep='$cep', logradouro='$logradouro', numero='$numero',
            complemento='$complemento', referencia='$referencia'
        WHERE id=$id AND cliente_cpf='$cpf'
    ";

    mysqli_query($con, $sql);

    header("Location: enderecos_cliente.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Editar Endereço</title>
</head>
<body>

<div class="container">

<h1>✏ Editar Endereço</h1>
<a href="enderecos_cliente.php">⬅ Voltar</a>
<hr>

<form method="POST">

<label>CEP:</label><br>
<input type="text" name="cep" value="<?= $e['cep'] ?>" required><br><br>

<label>Logradouro:</label><br>
<input type="text" name="logradouro" value="<?= $e['logradouro'] ?>" required><br><br>

<label>Número:</label><br>
<input type="text" name="numero" value="<?= $e['numero'] ?>" required><br><br>

<label>Complemento:</label><br>
<input type="text" name="complemento" value="<?= $e['complemento'] ?>"><br><br>

<label>Referência:</label><br>
<input type="text" name="referencia" value="<?= $e['referencia'] ?>"><br><br>

<button type="submit">Salvar Alterações</button>

</form>

</div>

</body>
</html>
