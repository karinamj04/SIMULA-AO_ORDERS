<?php
session_start();
require "conexao.php";

// segurança: só quem está logado pode mudar senha
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$cpf = $_SESSION['user']['cpf'];
$senhaAtual = $_POST['senha_atual'];
$novaSenha = $_POST['nova_senha'];

// busca senha do banco
$sql = "SELECT senha FROM clientes WHERE cpf='$cpf'";
$res = mysqli_query($con, $sql);
$user = mysqli_fetch_assoc($res);

// verifica senha atual
if (!password_verify($senhaAtual, $user['senha'])) {
    die("<h3>Senha atual incorreta!</h3><a href='perfil.php'>Voltar</a>");
}

// criptografar nova senha
$hash = password_hash($novaSenha, PASSWORD_DEFAULT);

// atualizar senha
$sql = "UPDATE clientes SET senha='$hash' WHERE cpf='$cpf'";
mysqli_query($con, $sql);

// atualizar sessão também
$_SESSION['user']['senha'] = $hash;

echo "<h2>Senha alterada com sucesso!</h2>";
echo "<a href='perfil_entregador.php'>Voltar ao Perfil</a>";
