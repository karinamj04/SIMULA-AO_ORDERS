<?php
session_start();
require "conexao.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'entregador') {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$cpf = $_SESSION['user']['cpf'];

$sql = "
    UPDATE pedidos 
    SET status = 'ENTREGUE'
    WHERE CodigoPedidos = $id AND Entregador_cpf = '$cpf'
";

mysqli_query($con, $sql);

header("Location: painel_entregador.php");
exit;
