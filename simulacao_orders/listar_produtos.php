<?php
session_start();
require "conexao.php";

// consulta de produtos
$sql = "SELECT * FROM produtos";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Lista de Produtos</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">
    <h1>Produtos Disponíveis</h1>

    <table class="table">
        <tr>
            <th>Código</th>
            <th>Nome</th>
            <th>Valor</th>
            <th>Descrição</th>
        </tr>

        <?php while($p = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $p['CodigoProduto'] ?></td>
            <td><?= $p['NomeProduto'] ?></td>
            <td>R$ <?= number_format($p['valor'], 2, ',', '.') ?></td>
            <td><?= $p['descricao'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <br>
    <a href="painel_cliente.php">Voltar ao painel</a>
</div>

</body>
</html>
