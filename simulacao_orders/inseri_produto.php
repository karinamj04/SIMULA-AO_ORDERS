<?php
// conexão
$servername = "localhost";
$username = "root";
$password = "";
$database = "orders";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$cpf = $_POST['cpf'];
$endereco = $_POST['endereco'];
$produtos = $_POST['produtos'] ?? [];

// precisa ter ao menos 1 produto
if (count($produtos) == 0) {
    die("Escolha pelo menos um produto.");
}

// 1) Insere o pedido
$sql = "INSERT INTO pedidos (Clientes_cpf, endereco) VALUES ('$cpf', '$endereco')";
$conn->query($sql);

$codigo_pedido = $conn->insert_id;

// 2) Insere os itens selecionados
foreach ($produtos as $prod) {
    $sql_item = "
        INSERT INTO pedidos_has_produtos 
        (Pedidos_CodigoPedidos, Produtos_CodigoProduto)
        VALUES ($codigo_pedido, $prod)
    ";
    $conn->query($sql_item);
}

echo "<h2>Pedido criado com sucesso!</h2>";
echo "<a href='listar_pedidos.php'>Listar pedidos</a>";
