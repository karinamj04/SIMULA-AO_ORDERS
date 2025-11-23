<?php
session_start();
require "conexao.php";

// segurança
if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// BUSCA DAS ESTATÍSTICAS
$totalClientes = mysqli_fetch_assoc(mysqli_query($con,
    "SELECT COUNT(*) AS total FROM clientes WHERE nivel='cliente'"
))['total'];

$totalEntregadores = mysqli_fetch_assoc(mysqli_query($con,
    "SELECT COUNT(*) AS total FROM clientes WHERE nivel='entregador'"
))['total'];

$totalAdmins = mysqli_fetch_assoc(mysqli_query($con,
    "SELECT COUNT(*) AS total FROM clientes WHERE nivel='admin'"
))['total'];

$pendentes = mysqli_fetch_assoc(mysqli_query($con,
    "SELECT COUNT(*) AS total FROM pedidos WHERE status='PENDENTE'"
))['total'];

$emEntrega = mysqli_fetch_assoc(mysqli_query($con,
    "SELECT COUNT(*) AS total FROM pedidos WHERE status='EM ENTREGA'"
))['total'];

$entregues = mysqli_fetch_assoc(mysqli_query($con,
    "SELECT COUNT(*) AS total FROM pedidos WHERE status='ENTREGUE'"
))['total'];

$nomeAdmin = $_SESSION['user']['nome'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Painel do Administrador</title>
<link rel="stylesheet" href="styles.css">

<style>
/* Apenas exemplo de estilos internos */
.container {
    max-width: 1100px;
    margin: auto;
}
.menu {
    background: #333;
    padding: 10px;
}
.menu a {
    color: #fff;
    margin-right: 20px;
    text-decoration: none;
}
.box {
    padding: 20px;
    background: #f7f7f7;
    border-radius: 8px;
    margin: 15px 0;
    border: 1px solid #ccc;
}
.grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}
.card {
    background: #ffffff;
    padding: 20px;
    border-radius: 10px;
    border: 1px solid #ddd;
    text-align: center;
    font-size: 20px;
}
.card strong {
    font-size: 30px;
}
</style>
</head>

<body>

<div class="menu">
    <a href="painel_admin.php">🏠 Início</a>
    <a href="crud_usuarios.php">👥 Gerenciar Usuários</a>
    <a href="crud_pedidos.php">📦 Gerenciar Pedidos</a>
    <a href="perfil_admin.php">👤 Meu Perfil</a>
    <a href="logout.php" style="color: red;">Sair</a>
</div>

<div class="container">

<h1>Bem-vindo, <?= $nomeAdmin ?>!</h1>
<p>Use o menu para gerenciar o sistema.</p>

<hr>

<h2>📊 Estatísticas do Sistema</h2>

<div class="grid">
    <div class="card">
        Clientes<br><strong><?= $totalClientes ?></strong>
    </div>

    <div class="card">
        Entregadores<br><strong><?= $totalEntregadores ?></strong>
    </div>

    <div class="card">
        Administradores<br><strong><?= $totalAdmins ?></strong>
    </div>

    <div class="card" style="background:#fff1c4;">
        Pendentes<br><strong><?= $pendentes ?></strong>
    </div>

    <div class="card" style="background:#f2ffe6;">
        Em Entrega<br><strong><?= $emEntrega ?></strong>
    </div>

    <div class="card" style="background:#e3ffe8;">
        Entregues<br><strong><?= $entregues ?></strong>
    </div>
</div>

<hr>

<h2>📌 Ações Rápidas</h2>

<div class="box">
    <a href="crud_usuarios.php">👥 Gerenciar Usuários</a> |
    <a href="crud_pedidos.php">📦 Gerenciar Pedidos</a> |
    <a href="perfil_admin.php">👤 Meu Perfil</a>
</div>

</div>
</body>
</html>
