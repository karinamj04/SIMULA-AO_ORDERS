<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "orders";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) { die("Erro: " . $conn->connect_error); }

$result = $conn->query("
    SELECT p.CodigoPedidos, c.nome AS Cliente, p.endereco, pr.NomeProduto, pr.valor
    FROM pedidos p
    JOIN clientes c ON p.Clientes_cpf = c.cpf
    JOIN pedidos_has_produtos php ON p.CodigoPedidos = php.Pedidos_CodigoPedidos
    JOIN produtos pr ON php.Produtos_CodigoProduto = pr.CodigoProduto
    ORDER BY p.CodigoPedidos;
");

echo "<h2> Lista de Pedidos:</h2>";
echo "<table border='1' cellpadding='8'>";
echo "<tr>
        <th>ID Pedido</th>
        <th>Cliente</th>
        <th>Endereço</th>
        <th>Produto</th>
        <th>Valor</th>
      </tr>";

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
