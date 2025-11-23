<?php
session_start();
require "conexao.php";

// segurança
if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'cliente') {
    header("Location: login.php");
    exit;
}

$cpf = $_SESSION['user']['cpf'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $cep = $_POST['cep'];
    $logradouro = $_POST['logradouro'];
    $numero = $_POST['numero'];
    $complemento = $_POST['complemento'];
    $referencia = $_POST['referencia'];

    $sql = "
        INSERT INTO enderecos (cliente_cpf, cep, logradouro, numero, complemento, referencia)
        VALUES ('$cpf', '$cep', '$logradouro', '$numero', '$complemento', '$referencia')
    ";

    if (mysqli_query($con, $sql)) {
        header("Location: enderecos_cliente.php");
        exit;
    }

    echo "Erro ao inserir endereço!";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Adicionar Endereço</title>
</head>
<body>

<div class="container">

<h1>➕ Adicionar Endereço</h1>
<a href="enderecos_cliente.php">⬅ Voltar</a>
<hr>

<form method="POST">

<label>CEP:</label><br>
<input type="text" name="cep" required><br><br>

<label>Logradouro:</label><br>
<input type="text" name="logradouro" required><br><br>

<label>Número:</label><br>
<input type="text" name="numero" required><br><br>

<label>Complemento:</label><br>
<input type="text" name="complemento"><br><br>

<label>Referência:</label><br>
<input type="text" name="referencia"><br><br>

<button type="submit">Salvar</button>

</form>

</div>

</body>
</html>
