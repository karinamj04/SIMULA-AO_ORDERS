<?php
session_start();
require "conexao.php";

// segurança
if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// SE FOI ENVIADO (POST) → INSERE O PEDIDO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $cpf = mysqli_real_escape_string($con, $_POST['cpf']);
    $endereco_id = intval($_POST['endereco_id']);
    $produtos = $_POST['produtos'] ?? [];

    // SE NÃO SELECIONOU PRODUTO
    if (count($produtos) === 0) {
        echo "<h3 style='color:red'>Selecione pelo menos um produto.</h3>";
        exit;
    }

    // 1️⃣ >>> VERIFICAR SE O CLIENTE EXISTE <<<
    $sql = "SELECT * FROM clientes WHERE cpf = '$cpf'";
    $res = mysqli_query($con, $sql);

    if (mysqli_num_rows($res) == 0) {
        echo "<h3 style='color:red'>CPF não encontrado no banco!</h3>";
        exit;
    }

    // 2️⃣ >>> VERIFICAR SE O ENDEREÇO É DO CLIENTE <<<
    $sqlEnd = "SELECT * FROM enderecos WHERE id = $endereco_id AND cliente_cpf = '$cpf'";
    $resEnd = mysqli_query($con, $sqlEnd);

    if (mysqli_num_rows($resEnd) == 0) {
        echo "<h3 style='color:red'>Endereço inválido para esse cliente.</h3>";
        exit;
    }

    $end = mysqli_fetch_assoc($resEnd);

    // 3️⃣ >>> MONTAR ENDEREÇO FORMATADO PARA O PEDIDO <<<
    $endereco_final = $end['logradouro'] . ", " . $end['numero'];

    if (!empty($end['complemento'])) {
        $endereco_final .= " - " . $end['complemento'];
    }

    $endereco_final .= " (CEP " . $end['cep'] . ")";

    if (!empty($end['referencia'])) {
        $endereco_final .= " - Ref: " . $end['referencia'];
    }

    // 4️⃣ >>> INSERIR O PEDIDO <<<
    $sqlPedido = "
        INSERT INTO pedidos (Clientes_cpf, endereco, status, Entregador_cpf)
        VALUES ('$cpf', '$endereco_final', 'PENDENTE', NULL)
    ";

    if (!mysqli_query($con, $sqlPedido)) {
        die("<h3>Erro ao criar pedido: " . mysqli_error($con) . "</h3>");
    }

    $pedidoId = mysqli_insert_id($con);

    // 5️⃣ >>> INSERIR OS PRODUTOS DO PEDIDO <<<
    foreach ($produtos as $p) {
        $p = intval($p);
        mysqli_query(
            $con,
            "INSERT INTO pedidos_has_produtos (Pedidos_CodigoPedidos, Produtos_CodigoProduto)
             VALUES ($pedidoId, $p)"
        );
    }

    header("Location: crud_pedidos.php");
    exit;
}

// CARREGAR PRODUTOS PARA MOSTRAR NO FORM
$produtos = mysqli_query($con, "SELECT CodigoProduto, NomeProduto, valor FROM produtos");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Adicionar Pedido</title>

<style>
input, select {
    padding: 6px;
    width: 300px;
    margin-bottom: 10px;
}
</style>

</head>
<body>

<div class="container">

<h1>➕ Criar Pedido</h1>
<a href="crud_pedidos.php">⬅ Voltar</a>
<hr>

<form method="POST">

    <!-- CPF DO CLIENTE -->
    <label>CPF do Cliente:</label><br>
    <input type="text" name="cpf" id="cpf" placeholder="Digite o CPF" required>
    <span id="msg"></span>
    <br><br>

    <!-- SELECT DE ENDEREÇOS (preenchido via AJAX) -->
    <label>Endereço:</label><br>
    <select name="endereco_id" id="endereco_id" required disabled>
        <option value="">Digite um CPF primeiro...</option>
    </select>

    <br><br>

    <!-- PRODUTOS -->
    <label>Produtos:</label><br>
    <?php while ($p = mysqli_fetch_assoc($produtos)): ?>
        <input type="checkbox" name="produtos[]" value="<?= $p['CodigoProduto'] ?>">
        <?= $p['NomeProduto'] ?> — R$ <?= number_format($p['valor'], 2, ',', '.') ?><br>
    <?php endwhile; ?>
    <br>

    <button type="submit">Criar Pedido</button>

</form>

</div>

<script>
document.getElementById("cpf").addEventListener("blur", function() {
    
    let cpf = this.value.trim();
    let msg = document.getElementById("msg");
    let select = document.getElementById("endereco_id");

    if (cpf === "") return;

    msg.innerHTML = "⏳ Verificando...";
    select.innerHTML = "<option>Carregando...</option>";
    select.disabled = true;

    fetch("buscar_cliente.php?cpf=" + cpf)
    .then(res => res.json())
    .then(data => {

        if (data.erro) {
            msg.innerHTML = "<span style='color:red;'>CPF não encontrado</span>";
            select.innerHTML = "<option value=''>Nenhum endereço</option>";
            select.disabled = true;
        } else {
            msg.innerHTML = "<span style='color:green;'>Cliente encontrado!</span>";

            if (data.enderecos.length === 0) {
                select.innerHTML = "<option value=''>Cliente sem endereços</option>";
                select.disabled = true;
            } else {
                select.innerHTML = "";
                data.enderecos.forEach(function(end) {
                    let opt = document.createElement("option");
                    opt.value = end.id;
                    opt.textContent = end.texto;
                    select.appendChild(opt);
                });

                select.disabled = false;
            }
        }
    });
});
</script>

</body>
</html>
