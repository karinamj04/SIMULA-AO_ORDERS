<?php
session_start();
require "conexao.php";

// segurança
if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Buscar todos os pedidos com cliente e entregador
$sql = "
    SELECT 
        p.CodigoPedidos,
        p.endereco,
        p.status,
        c.nome AS cliente_nome,
        e.nome AS entregador_nome
    FROM pedidos p
    JOIN clientes c ON p.Clientes_cpf = c.cpf
    LEFT JOIN clientes e ON p.Entregador_cpf = e.cpf
    ORDER BY p.CodigoPedidos DESC
";

$pedidos = mysqli_query($con, $sql);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>CRUD de Pedidos</title>

<style>
body {
    font-family: Arial;
    background: #f2f2f2;
}
.container {
    width: 1000px;
    margin: auto;
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0px 0px 10px #ccc;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: left;
}
th {
    background: #333;
    color: white;
}
.btn {
    padding: 6px 10px;
    border-radius: 5px;
    color: white;
    font-size: 14px;
    text-decoration: none;
}
.btn-view { background: #1565c0; }
.btn-edit { background: #ff9800; }
.btn-del  { background: #c62828; }
.btn-add  { background: #2e7d32; margin-bottom: 15px; display: inline-block; }
</style>

</head>
<body>

<div class="container">

<h1>📦 Gestão de Pedidos</h1>
<a href="painel_admin.php">⬅ Voltar</a>

<br><br>

<a class="btn btn-add" href="adicionar_pedido.php">➕ Criar Novo Pedido</a>

<table>
    <tr>
        <th>ID</th>
        <th>Cliente</th>
        <th>Endereço</th>
        <th>Status</th>
        <th>Entregador</th>
        <th>Ações</th>
    </tr>

<?php while ($p = mysqli_fetch_assoc($pedidos)): ?>
    <tr>
        <td><?= $p['CodigoPedidos'] ?></td>
        <td><?= $p['cliente_nome'] ?></td>
        <td><?= $p['endereco'] ?></td>
        <td><?= $p['status'] ?></td>
        <td><?= $p['entregador_nome'] ?: "<i>Não atribuído</i>" ?></td>

        <td>
            <a class="btn btn-view" href="ver_itens_pedido.php?id=<?= $p['CodigoPedidos'] ?>">Ver itens</a>
            <a class="btn btn-edit" href="editar_pedido.php?id=<?= $p['CodigoPedidos'] ?>">Status</a>
            <a class="btn btn-del"
               onclick="return confirm('Excluir pedido?')"
               href="delete_pedido.php?id=<?= $p['CodigoPedidos'] ?>">Excluir</a>
        </td>
    </tr>
<?php endwhile; ?>

</table>

</div>

</body>
</html>
 