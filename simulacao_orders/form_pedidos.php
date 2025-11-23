<?php
session_start();
require "conexao.php";

// segurança
if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'cliente') {
    header("Location: login.php");
    exit;
}

$cpf = $_SESSION['user']['cpf'];

// buscar endereços do cliente
$sqlEnd = "SELECT * FROM enderecos WHERE cliente_cpf = '$cpf'";
$enderecos = mysqli_query($con, $sqlEnd);

// buscar produtos
$sqlProd = "SELECT CodigoProduto, NomeProduto, valor FROM produtos";
$produtos = mysqli_query($con, $sqlProd);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Fazer Pedido</title>

<style>
body {
    font-family: Arial;
    background: #f2f2f2;
}
.container {
    width: 900px;
    margin: auto;
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 0 10px #ccc;
}
.card {
    background: #fafafa;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 10px;
    border: 1px solid #ddd;
}
.btn {
    padding: 10px 15px;
    background: #333;
    color: white;
    text-decoration: none;
    border-radius: 8px;
}
.btn-add {
    background: #2e7d32;
}
</style>

</head>
<body>

<div class="container">

<h1>🛒 Fazer Pedido</h1>
<a href="painel_cliente.php">⬅ Voltar</a>
<hr>

<form method="POST" action="inseri_pedido.php">

<h2>📍 Selecione o endereço de entrega</h2>

<?php if (mysqli_num_rows($enderecos) == 0): ?>

    <p style="color:red;">Você não tem endereços cadastrados.</p>
    <a class="btn btn-add" href="adicionar_endereco.php">➕ Adicionar Endereço</a>
    <br><br>

<?php else: ?>

    <?php while ($e = mysqli_fetch_assoc($enderecos)): ?>
        <div class="card">
            <input type="radio" name="endereco_id" value="<?= $e['id'] ?>" required>
            <strong><?= $e['logradouro'] ?>, <?= $e['numero'] ?></strong><br>
            <?= $e['complemento'] ?> <br>
            CEP: <?= $e['cep'] ?><br>
            Referência: <?= $e['referencia'] ?>
        </div>
    <?php endwhile; ?>

    <a class="btn btn-add" href="adicionar_endereco.php">➕ Adicionar novo endereço</a>

<?php endif; ?>

<hr>

<h2>📦 Selecione os produtos</h2>

<?php while ($p = mysqli_fetch_assoc($produtos)): ?>
    <input type="checkbox" name="produtos[]" value="<?= $p['CodigoProduto'] ?>">
    <?= $p['NomeProduto'] ?> — R$ <?= number_format($p['valor'], 2, ',', '.') ?><br>
<?php endwhile; ?>

<br>

<button class="btn" type="submit">Fazer Pedido</button>

</form>

</div>

</body>
</html>
