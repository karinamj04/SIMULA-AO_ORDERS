<?php
session_start();
require "conexao.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

// excluir itens do pedido
mysqli_query($con, "DELETE FROM pedidos_has_produtos WHERE Pedidos_CodigoPedidos = $id");

// excluir pedido
mysqli_query($con, "DELETE FROM pedidos WHERE CodigoPedidos = $id");

header("Location: crud_pedidos.php");
exit;
