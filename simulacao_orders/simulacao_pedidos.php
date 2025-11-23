<?php
// -------------------------------
// CONEXÃO COM O BANCO
// -------------------------------
$servername = "localhost";
$username = "root";
$password = "";
$database = "orders";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// -------------------------------
// BUSCAR CLIENTES E PRODUTOS
// -------------------------------
$clientes = $conn->query("SELECT cpf FROM clientes");
$produtos = $conn->query("SELECT CodigoProduto FROM produtos");

if ($clientes->num_rows == 0 || $produtos->num_rows == 0) {
    die("Certifique-se de que há clientes e produtos cadastrados.");
}

// Converter resultados em arrays
$lista_clientes = [];
while ($c = $clientes->fetch_assoc()) {
    $lista_clientes[] = $c['cpf'];
}

$lista_produtos = [];
while ($p = $produtos->fetch_assoc()) {
    $lista_produtos[] = $p['CodigoProduto'];
}

// -------------------------------
// GERAR PEDIDOS SIMULADOS
// -------------------------------
$qtd_pedidos = 5; // número de pedidos a gerar

for ($i = 0; $i < $qtd_pedidos; $i++) {

    // Cliente aleatório
    $cliente = $lista_clientes[array_rand($lista_clientes)];

    // Endereço fictício
    $endereco = "Rua Exemplo " . rand(1, 1000);

    // Inserir pedido
    $sql = "INSERT INTO pedidos (Clientes_cpf, endereco) VALUES ('$cliente', '$endereco')";
    if ($conn->query($sql) === TRUE) {
        $codigo_pedido = $conn->insert_id;

        // Adicionar de 1 a 3 produtos aleatórios (sem repetir)
        $num_produtos = rand(1, 3);
        $produtos_escolhidos = [];

        for ($j = 0; $j < $num_produtos; $j++) {
            do {
                $produto = $lista_produtos[array_rand($lista_produtos)];
            } while (in_array($produto, $produtos_escolhidos)); // evita duplicados

            $produtos_escolhidos[] = $produto;

            $sql_item = "INSERT INTO pedidos_has_produtos (Pedidos_CodigoPedidos, Produtos_CodigoProduto)
                         VALUES ($codigo_pedido, $produto)";
            $conn->query($sql_item);
        }
    } else {
        echo "Erro ao inserir pedido: " . $conn->error . "<br>";
    }
}

// -------------------------------
// EXIBIR PEDIDOS GERADOS
// -------------------------------
$result = $conn->query("
    SELECT p.CodigoPedidos, c.nome AS Cliente, p.endereco, pr.NomeProduto, pr.valor
    FROM pedidos p
    JOIN clientes c ON p.Clientes_cpf = c.cpf
    JOIN pedidos_has_produtos php ON p.CodigoPedidos = php.Pedidos_CodigoPedidos
    JOIN produtos pr ON php.Produtos_CodigoProduto = pr.CodigoProduto
    ORDER BY p.CodigoPedidos;
");

echo "<h2> Lista de Pedidos Gerados:</h2>";
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th>ID Pedido</th><th>Cliente</th><th>Endereço</th><th>Produto</th><th>Valor</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['CodigoPedidos']}</td>
            <td>{$row['Cliente']}</td>
            <td>{$row['endereco']}</td>
            <td>{$row['NomeProduto']}</td>
            <td>R$ {$row['valor']}</td>
          </tr>";
}
echo "</table>";

$conn->close();
?>
