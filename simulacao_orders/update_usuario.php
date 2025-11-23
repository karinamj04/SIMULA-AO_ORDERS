<?php
session_start();
require "conexao.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$cpf = $_POST['cpf'];
$nome = $_POST['nome'];
$email = $_POST['email'];
$data = $_POST['data_nascimento'];

$sql = "
    UPDATE clientes 
    SET nome='$nome', email='$email', data_nascimento='$data'
    WHERE cpf='$cpf'
";

mysqli_query($con, $sql);

header("Location: crud_usuarios.php");
exit;
    