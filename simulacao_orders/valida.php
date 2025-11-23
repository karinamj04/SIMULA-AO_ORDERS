<?php
session_start();
require "conexao.php";

$cpf = $_POST['cpf'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM clientes WHERE cpf = '$cpf'";
$res = mysqli_query($con, $sql);

if (mysqli_num_rows($res) == 0) {
    $_SESSION['flash'] = "CPF não encontrado!";
    header("Location: login.php");
    exit;
}

$user = mysqli_fetch_assoc($res);

if (!password_verify($senha, $user['senha'])) {
    $_SESSION['flash'] = "Senha incorreta!";
    header("Location: login.php");
    exit;
}

// Guarda tudo na sessão
$_SESSION['user'] = $user;

// Verifica o nível do usuário
switch ($user['nivel']) {

    case 'admin':
        header("Location: painel_admin.php");
        exit;

    case 'entregador':
        header("Location: painel_entregador.php");
        exit;

    case 'cliente':
    default:
        header("Location: painel_cliente.php");
        exit;
}
