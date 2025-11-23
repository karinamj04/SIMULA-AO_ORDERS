<?php
session_start();
require "conexao.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

// BUSCAR DADOS DO PEDIDO
$sql = "
    SELECT 
        p.*,
        c.nome AS cliente,
        e.nome AS entregador
    FROM pedidos p
    JOIN clientes c ON p.Clientes_cpf = c.cpf
    LEFT JOIN clientes e ON p.Entregador_cpf = e.cpf
    WHERE p.CodigoPedidos = $id
";

$pedido = mysqli_fetch_assoc(mysqli_query($con, $sql));

// BUSCAR PRODUTOS DO PEDIDO
$sqlItens = "
    SELECT pr.NomeProduto, pr.valor
    FROM pedidos_has_produtos php
    JOIN produtos pr ON pr.CodigoProduto = php.Produtos_CodigoProduto
    WHERE php.Pedidos_CodigoPedidos = $id
";
$itens = mysqli_query($con, $sqlItens);

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Detalhes do Pedido</title>
</head>
<body>

<div class="container">

<h1>Detalhes do Pedido #<?= $id ?></h1>
<a href="crud_pedidos.php">⬅ Voltar</a>
<hr>

<p><strong>Cliente:</strong> <?= $pedido['cliente'] ?></p>
<p><strong>CPF:</strong> <?= $pedido['Clientes_cpf'] ?></p>
<p><strong>Endereço:</strong> <?= $pedido['endereco'] ?></p>

<p><strong>Status:</strong> <?= $pedido['status'] ?></p>
<p><strong>Entregador:</strong> <?= $pedido['entregador'] ?? '–' ?></p>

<hr>

<h2>Produtos</h2>

<table border="1" cellpadding="8">
<tr>
    <th>Produto</th>
    <th>Valor</th>
</tr>

<?php while ($i = mysqli_fetch_assoc($itens)): ?>
<tr>
    <td><?= $i['NomeProduto'] ?></td>
    <td>R$ <?= number_format($i['valor'], 2, ',', '.') ?></td>
</tr>

<?php
$total += $i['valor'];
endwhile;
?>

<tr>
    <th>Total</th>
    <th>R$ <?= number_format($total, 2, ',', '.') ?></th>
</tr>

</table>

</div>
</body>
</html>
