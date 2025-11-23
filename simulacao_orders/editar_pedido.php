<?php
session_start();
require "conexao.php";

// Apenas admin pode acessar
if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) die("<h3>ID inválido</h3>");

// ======================================
// 1) FORM FOI ENVIADO — ATUALIZAR
// ======================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $cpf     = mysqli_real_escape_string($con, $_POST['cpf']);
    $endereco = mysqli_real_escape_string($con, $_POST['endereco']);
    $status   = mysqli_real_escape_string($con, $_POST['status']);
    $produtos = $_POST['produtos'] ?? [];

    // Validar se o cliente existe
    $checkCliente = mysqli_query($con, "SELECT cpf FROM clientes WHERE cpf = '$cpf'");
    if (mysqli_num_rows($checkCliente) == 0) {
        die("<h3>O CPF informado não existe no sistema!</h3>
             <a href='editar_pedido.php?id=$id'>Voltar</a>");
    }

    // Atualizar pedido
    $sql = "
        UPDATE pedidos 
        SET Clientes_cpf = '$cpf',
            endereco = '$endereco',
            status = '$status'
        WHERE CodigoPedidos = $id
    ";

    if (!mysqli_query($con, $sql)) {
        die("<h3>Erro ao atualizar pedido: " . mysqli_error($con) . "</h3>");
    }

    // Remover produtos antigos
    mysqli_query($con, "DELETE FROM pedidos_has_produtos WHERE Pedidos_CodigoPedidos = $id");

    // Inserir novos produtos
    foreach ($produtos as $p) {
        $p = intval($p);
        mysqli_query(
            $con,
            "INSERT INTO pedidos_has_produtos (Pedidos_CodigoPedidos, Produtos_CodigoProduto)
             VALUES ($id, $p)"
        );
    }

    header("Location: crud_pedidos.php");
    exit;
}

// ======================================
// 2) CARREGAR DADOS DO PEDIDO PARA O FORM
// ======================================
$sqlPedido = "
    SELECT * FROM pedidos WHERE CodigoPedidos = $id
";
$res = mysqli_query($con, $sqlPedido);

if (mysqli_num_rows($res) == 0) {
    die("<h3>Pedido não encontrado.</h3>");
}

$pedido = mysqli_fetch_assoc($res);

// ======================================
// 3) CARREGAR PRODUTOS MARCADOS DO PEDIDO
// ======================================
$sqlProdutosPedido = "
    SELECT Produtos_CodigoProduto 
    FROM pedidos_has_produtos 
    WHERE Pedidos_CodigoPedidos = $id
";

$resPP = mysqli_query($con, $sqlProdutosPedido);
$prodMarcados = [];

while ($linha = mysqli_fetch_assoc($resPP)) {
    $prodMarcados[] = $linha['Produtos_CodigoProduto'];
}

// ======================================
// 4) CARREGAR TODOS OS PRODUTOS
// ======================================
$produtos = mysqli_query($con, "SELECT * FROM produtos");

// ======================================
// 5) CARREGAR TODOS OS CLIENTES
// ======================================
$clientes = mysqli_query($con, "SELECT cpf, nome FROM clientes");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Pedido</title>

<style>
body { font-family: Arial; padding: 20px; }
input, select, textarea { padding: 6px; width: 350px; margin-bottom: 12px; }
.btn { padding: 8px 16px; background: #444; color: white; text-decoration: none; border-radius: 4px; }
</style>

</head>
<body>

<h2>🔧 Editar Pedido #<?= $pedido['CodigoPedidos'] ?></h2>

<form method="POST">

<!-- CLIENTE -->
<label>Cliente (CPF):</label><br>
<select name="cpf" required>
    <?php while ($c = mysqli_fetch_assoc($clientes)): ?>
        <option value="<?= $c['cpf'] ?>" 
            <?= ($c['cpf'] == $pedido['Clientes_cpf']) ? "selected" : "" ?>>
            <?= $c['nome'] ?> — CPF: <?= $c['cpf'] ?>
        </option>
    <?php endwhile; ?>
</select>

<br><br>

<!-- ENDEREÇO -->
<label>Endereço:</label><br>
<textarea name="endereco" rows="3" required><?= $pedido['endereco'] ?></textarea>

<br><br>

<!-- STATUS -->
<label>Status:</label><br>
<select name="status" required>
    <option value="PENDENTE"      <?= ($pedido['status']=="PENDENTE"?"selected":"") ?>>PENDENTE</option>
    <option value="EM ANDAMENTO" <?= ($pedido['status']=="EM ANDAMENTO"?"selected":"") ?>>EM ANDAMENTO</option>
    <option value="ENTREGUE"     <?= ($pedido['status']=="ENTREGUE"?"selected":"") ?>>ENTREGUE</option>
    <option value="CANCELADO"    <?= ($pedido['status']=="CANCELADO"?"selected":"") ?>>CANCELADO</option>
</select>

<br><br>

<!-- PRODUTOS -->
<label>Produtos:</label><br>

<?php while ($p = mysqli_fetch_assoc($produtos)): ?>
    <input 
        type="checkbox" 
        name="produtos[]" 
        value="<?= $p['CodigoProduto'] ?>"
        <?= (in_array($p['CodigoProduto'], $prodMarcados) ? "checked" : "") ?>
    >
    <?= $p['NomeProduto'] ?> — R$ <?= number_format($p['valor'], 2, ',', '.') ?><br>
<?php endwhile; ?>

<br>

<button class="btn" type="submit">Salvar Alterações</button>
<a class="btn" href="crud_pedidos.php">Voltar</a>

</form>

</body>
</html>
