<?php
session_start();
require "conexao.php";

// segurança
if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// SE O FORMULÁRIO FOI ENVIADO (POST) → INSERIR USUÁRIO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $cpf   = $_POST['cpf'];
    $nome  = $_POST['nome'];
    $email = $_POST['email'];
    $data  = $_POST['data_nascimento'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $nivel = $_POST['nivel'];

    $sql = "
        INSERT INTO clientes (cpf, nome, email, data_nascimento, senha, nivel)
        VALUES ('$cpf', '$nome', '$email', '$data', '$senha', '$nivel')
    ";

    if (mysqli_query($con, $sql)) {
        header("Location: crud_usuarios.php");
        exit;
    } else {
        echo "<h3>Erro ao inserir usuário: " . mysqli_error($con) . "</h3>";
    }
}

// CASO CONTRÁRIO (GET) → MOSTRAR FORM
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Adicionar Usuário</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">

<h1>Adicionar Usuário</h1>
<a href="crud_usuarios.php">⬅ Voltar</a>
<hr>

<form method="POST">

    <label>Nome:</label><br>
    <input type="text" name="nome" required><br><br>

    <label>CPF:</label><br>
    <input type="text" name="cpf" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Data de Nascimento:</label><br>
    <input type="date" name="data_nascimento" required><br><br>

    <label>Senha:</label><br>
    <input type="password" name="senha" required><br><br>

    <label>Nível:</label><br>
    <select name="nivel">
        <option value="cliente">Cliente</option>
        <option value="entregador">Entregador</option>
        <option value="admin">Administrador</option>
    </select>

    <br><br>
    <button type="submit">Salvar Usuário</button>

</form>

</div>

</body>
</html>
