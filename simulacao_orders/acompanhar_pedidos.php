<?php
session_start();
require "conexao.php";

// segurança: apenas CLIENTE pode acessar
if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'cliente') {
    header("Location: login.php");
    exit;
}

$cpf = $_SESSION['user']['cpf'];

// Buscar pedidos do cliente
$sql = "
    SELECT 
        p.CodigoPedidos,
        p.endereco,
        p.status,
        e.nome AS entregador_nome
    FROM pedidos p
    LEFT JOIN clientes e ON p.Entregador_cpf = e.cpf
    WHERE p.Clientes_cpf = '$cpf'
    ORDER BY p.CodigoPedidos DESC
";

$pedidos = mysqli_query($con, $sql);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Meus Pedidos</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f2f2f2;
}
.container {
    width: 900px;
    margin: auto;
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0px 0px 10px #ccc;
}
.card {
    background: #fafafa;
    padding: 18px;
    margin-bottom: 15px;
    border-radius: 10px;
    border: 1px solid #ddd;
}
.status {
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 14px;
}
.st-pendente {
    background: #ffeb3b;
}
.st-entrega {
    background: #03a9f4;
    color: white;
}
.st-concluido {
    background: #4caf50;
    color: white;
}
.btn {
    padding: 8px 12px;
    background: #1565c0;
    color: white;
    border-radius: 8px;
    text-decoration: none;
}
</style>

</head>
<body>

<div class="container">

<h1>📦 Meus Pedidos</h1>
<a href="painel_cliente.php">⬅ Voltar ao painel</a>
<hr>

<?php if (mysqli_num_rows($pedidos) == 0): ?>

    <p>Você ainda não fez nenhum pedido.</p>

<?php else: ?>

    <?php while ($p = mysqli_fetch_assoc($pedidos)): ?>

        <div class="card">

            <h2>Pedido #<?= $p['CodigoPedidos'] ?></h2>

            <!-- STATUS -->
            <p>
                <strong>Status:</strong>
                <?php if ($p['status'] == 'PENDENTE'): ?>
                    <span class="status st-pendente">PENDENTE</span>
                <?php elseif ($p['status'] == 'EM ENTREGA'): ?>
                    <span class="status st-entrega">EM ENTREGA</span>
                <?php else: ?>
                    <span class="status st-concluido">ENTREGUE</span>
                <?php endif; ?>
            </p>

            <!-- ENDEREÇO -->
            <p><strong>Endereço:</strong> <?= $p['endereco'] ?></p>

            <!-- ENTREGADOR -->
            <p><strong>Entregador:</strong>
                <?= $p['entregador_nome'] ?: "<i>Aguardando retirada</i>" ?>
            </p>

            <br>

            <a class="btn" href="ver_itens_pedido.php?id=<?= $p['CodigoPedidos'] ?>">
                Ver itens do pedido
            </a>

        </div>

    <?php endwhile; ?>

<?php endif; ?>

</div>

</body>
</html>
 