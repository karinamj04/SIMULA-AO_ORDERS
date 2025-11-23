<?php
session_start();
require "conexao.php";

// segurança
if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'cliente') {
    header("Location: login.php");
    exit;
}

$cpf = $_SESSION['user']['cpf'];

// buscar endereços
$sql = "SELECT * FROM enderecos WHERE cliente_cpf = '$cpf'";
$res = mysqli_query($con, $sql);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Meus Endereços</title>

<style>
body {
    font-family: Arial;
    background: #f2f2f2;
}
.container {
    width: 900px;
    margin: auto;
}
.card {
    background: white;
    padding: 20px;
    margin: 15px 0;
    border-radius: 12px;
    box-shadow: 0 0 10px #ccc;
}
.card h3 {
    margin: 0;
    margin-bottom: 10px;
}
.btn {
    padding: 8px 15px;
    background: #333;
    color: white;
    text-decoration: none;
    border-radius: 8px;
}
.btn-danger {
    background: #c62828;
}
.btn-edit {
    background: #1565c0;
}
.btn-add {
    background: #2e7d32;
    display: inline-block;
    margin-bottom: 20px;
}
</style>

</head>
<body>

<div class="container">

<h1>🏠 Meus Endereços</h1>
<a href="painel_cliente.php">⬅ Voltar ao painel</a>
<br><br>

<a class="btn btn-add" href="adicionar_endereco.php">➕ Adicionar Endereço</a>

<?php while ($e = mysqli_fetch_assoc($res)): ?>
<div class="card">

    <h3>📍 Endereço</h3>

    <p><strong>Logradouro:</strong> <?= $e['logradouro'] ?></p>
    <p><strong>Número:</strong> <?= $e['numero'] ?></p>
    <p><strong>Complemento:</strong> <?= $e['complemento'] ?: "Não informado" ?></p>
    <p><strong>CEP:</strong> <?= $e['cep'] ?></p>
    <p><strong>Referência:</strong> <?= $e['referencia'] ?: "Nenhuma" ?></p>

    <br>

    <a class="btn btn-edit" href="editar_endereco.php?id=<?= $e['id'] ?>">✏ Editar</a>
    <a class="btn btn-danger"
       href="delete_endereco.php?id=<?= $e['id'] ?>"
       onclick="return confirm('Deseja realmente excluir este endereço?')">
        🗑 Excluir
    </a>

</div>
<?php endwhile; ?>

</div>

</body>
</html>
