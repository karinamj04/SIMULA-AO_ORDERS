<?php
session_start();
require "conexao.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$cpf = $_GET['cpf'];

// excluir o usuário
$sql = "DELETE FROM clientes WHERE cpf='$cpf'";
mysqli_query($con, $sql);

header("Location: crud_usuarios.php");
exit;
