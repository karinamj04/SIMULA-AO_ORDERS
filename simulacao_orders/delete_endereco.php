<?php
session_start();
require "conexao.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'cliente') {
    header("Location: login.php");
    exit;
}

$cpf = $_SESSION['user']['cpf'];
$id = $_GET['id'];

$sql = "DELETE FROM enderecos WHERE id=$id AND cliente_cpf='$cpf'";
mysqli_query($con, $sql);

header("Location: enderecos_cliente.php");
exit;
