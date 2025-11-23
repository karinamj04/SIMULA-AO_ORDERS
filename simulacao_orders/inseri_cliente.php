<?php
session_start();
require "conexao.php";

$cpf = $_POST['cpf'];
$email = $_POST['email'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
$nome = $_POST['nome'];
$data = $_POST['data_nascimento'];

$nivel = "cliente"; // sempre cliente no cadastro


$sql = "INSERT INTO clientes (cpf, email, senha, nome, data_nascimento, nivel)
VALUES ('$cpf', '$email', '$senha', '$nome', '$data', 'cliente');
";

if (mysqli_query($con, $sql)) {
    $_SESSION['flash'] = "Cadastro realizado!";
    header("Location: login.php");
} else {
    $_SESSION['flash'] = "Erro: " . mysqli_error($con);
    header("Location: cadastro.php");
}
