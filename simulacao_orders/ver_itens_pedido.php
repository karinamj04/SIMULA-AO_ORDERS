<?php
session_start();
require "conexao.php";

// Se não estiver logado → volta
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$nivel = $_SESSION['user']['nivel'];
$cpfUser = $_SESSION['user']['cpf'];

$idPedido = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($idPedido <= 0) {
    die("<h3>ID de pedido inválido.</h3>");
}

// =============================
// 1️⃣ BUSCAR PEDIDO
// =============================
$sqlPedido = "
    SELECT p.*, 
           c.nome AS nome_cliente,
           e.nome AS nome_entregador
    FROM pedidos p
    JOIN clientes c ON p.Clientes_cpf = c.cpf
    LEFT JOIN clientes e ON p.Entregador_cpf = e.cpf
    WHERE p.CodigoPedidos = $idPedido
";

$resPedido = mysqli_query($con, $sqlPedido);

if (mysqli_num_rows($resPedido) == 0) {
    die("<h3>Pedido não encontrado.</h3>");
}

$pedido = mysqli_fetch_assoc($resPedido);

// =============================
// 2️⃣ CHECAR PERMISSÃO
// =============================
if ($nivel === "cliente" && $pedido['Clientes_cpf'] !== $cpfUser) {
    die("<h3>Você não tem permissão para ver este pedido.</h3>");
}

if ($nivel === "entregador" && $pedido['Entregador_cpf'] !== $cpfUser) {
    die("<h3>Esse pedido não está atribuído a você.</h3>");
}

// ADMIN pode ver tudo → nenhuma restrição

// =============================
// 3️⃣ BUSCAR PRODUTOS DO PEDIDO
// =============================
$sqlItens = "
    SELECT pr.NomeProduto, pr.valor 
    FROM pedidos_has_produtos php
    JOIN produtos pr ON php.Produtos_CodigoProduto = pr.CodigoProduto
    WHERE php.Pedidos_CodigoPedidos = $idPedido
";

$resItens = mysqli_query($con, $sqlItens);

// Calcular total
$total = 0;
$listaProdutos = [];
while ($i = mysqli_fetch_assoc($resItens)) {
    $listaProdutos[] = $i;
    $total += $i['valor'];
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Itens do Pedido</title>

<style>
body { font-family: Arial; padding: 20px; }
table { border-collapse: collapse; width: 60%; }
td, th { border: 1px solid #999; padding: 8px; }
th { background: #eee; }
</style>

</head>

<body>

<h2>📦 Detalhes do Pedido #<?= $pedido['CodigoPedidos'] ?></h2>

<p><strong>Cliente:</strong> <?= $pedido['nome_cliente'] ?></p>
<p><strong>Endereço:</strong> <?= $pedido['endereco'] ?></p>
<p><strong>Status:</strong> <?= $pedido['status'] ?></p>

<?php if (!empty($pedido['Entregador_cpf'])): ?>
    <p><strong>Entregador:</strong> <?= $pedido['nome_entregador'] ?></p>
<?php else: ?>
    <p><strong>Entregador:</strong> Não atribuído</p>
<?php endif; ?>

<hr><br>

<h3>🛒 Produtos do Pedido</h3>

<table>
<tr>
    <th>Produto</th>
    <th>Valor</th>
</tr>

<?php foreach ($listaProdutos as $p): ?>
<tr>
    <td><?= $p['NomeProduto'] ?></td>
    <td>R$ <?= number_format($p['valor'], 2, ',', '.') ?></td>
</tr>
<?php endforeach; ?>

<tr>
    <th>Total</th>
    <th>R$ <?= number_format($total, 2, ',', '.') ?></th>
</tr>
</table>

<br>

<a href="javascript:history.back()">⬅ Voltar</a>

</body>
</html>
