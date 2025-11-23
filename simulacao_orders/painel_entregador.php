<?php
session_start();
require "conexao.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'entregador') {
    header("Location: login.php");
    exit;
}

$cpf_entregador = $_SESSION['user']['cpf'];

// PEDIDOS PENDENTES (ninguém pegou ainda)
$pendentes = mysqli_query($con, "
    SELECT * FROM pedidos 
    WHERE status = 'PENDENTE'
    ORDER BY CodigoPedidos DESC
");

// PEDIDOS EM ENTREGA DO ENTREGADOR
$emEntrega = mysqli_query($con, "
    SELECT * FROM pedidos 
    WHERE status = 'EM ENTREGA'
    AND Entregador_cpf = '$cpf_entregador'
    ORDER BY CodigoPedidos DESC
");

// PEDIDOS FINALIZADOS PELO ENTREGADOR
$finalizados = mysqli_query($con, "
    SELECT * FROM pedidos 
    WHERE status = 'ENTREGUE'
    AND Entregador_cpf = '$cpf_entregador'
    ORDER BY CodigoPedidos DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Painel do Entregador</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">

<h1>Painel do Entregador</h1>
<a href="perfil_entregador.php">👤 Meus Dados</a>
<br><br>

<!-- ============================= -->
<!-- PENDENTES -->
<!-- ============================= -->
<h2>📌 Pedidos Pendentes</h2>

<?php if (mysqli_num_rows($pendentes) == 0): ?>
<p>Nenhum pedido pendente.</p>
<?php else: ?>
<?php while ($p = mysqli_fetch_assoc($pendentes)): ?>
<div class="box">
    <strong>Pedido #<?= $p['CodigoPedidos'] ?></strong><br>
    Endereço: <?= $p['endereco'] ?><br><br>

    <a class="btn" href="aceitar_pedido.php?id=<?= $p['CodigoPedidos'] ?>">
        ✔ Aceitar Pedido
    </a>
</div>
<hr>
<?php endwhile; ?>
<?php endif; ?>

<!-- ============================= -->
<!-- EM ENTREGA -->
<!-- ============================= -->
<h2>🚚 Em Entrega</h2>

<?php if (mysqli_num_rows($emEntrega) == 0): ?>
<p>Nenhum pedido em entrega.</p>
<?php else: ?>
<?php while ($p = mysqli_fetch_assoc($emEntrega)): ?>
<div class="box" style="background:#ffffd0;">
    <strong>Pedido #<?= $p['CodigoPedidos'] ?></strong><br>
    Endereço: <?= $p['endereco'] ?><br><br>

    <a class="btn" href="finalizar_pedido.php?id=<?= $p['CodigoPedidos'] ?>">
        ✔ Finalizar Entrega
    </a>
</div>
<hr>
<?php endwhile; ?>
<?php endif; ?>

<!-- ============================= -->
<!-- FINALIZADOS -->
<!-- ============================= -->
<h2>✔ Finalizados</h2>

<?php if (mysqli_num_rows($finalizados) == 0): ?>
<p>Nenhum pedido finalizado.</p>
<?php else: ?>
<?php while ($p = mysqli_fetch_assoc($finalizados)): ?>
<div class="box" style="background:#d0ffd0;">
    <strong>Pedido #<?= $p['CodigoPedidos'] ?></strong><br>
    Endereço: <?= $p['endereco'] ?><br>
    <small>✔ Entrega concluída</small>
</div>
<hr>
<?php endwhile; ?>
<?php endif; ?>

<br>
<a href="logout.php" style="color:red;">Sair</a>

</div>

</body>
</html>
