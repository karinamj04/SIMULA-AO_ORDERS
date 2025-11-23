<?php
session_start();

// se não estiver logado, não acessa o painel
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$nome = $_SESSION['user']['nome'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Painel do Cliente</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">

    <h1>Bem-vindo, <?= $nome ?>!</h1>
    <p>Escolha uma das opções abaixo:</p>

    <div class="nav">
        <a href="listar_produtos.php"> Ver Produtos</a> <br><br>

        <a href="form_pedidos.php"> Fazer Pedido</a> <br><br>

        <a href="acompanhar_pedidos.php"> Acompanhar Meus Pedidos</a> <br><br>

        <a class="btn" href="enderecos_cliente.php"> Meus Endereços</a> <br><br>

        <a class="btn" href="perfil_cliente.php"> Meus Dados</a> <br><br>



        <a href="logout.php" style="color:red;"> Sair</a>
    </div>

</div>

</body>
</html>
