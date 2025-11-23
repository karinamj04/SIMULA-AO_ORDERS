<?php
session_start();
require "conexao.php";

// Verifica se o usuário está logado e é cliente
if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'cliente') {
    header("Location: login.php");
    exit;
}

$cpf = $_SESSION['user']['cpf'];

// Dados enviados pelo formulário
$endereco_id = isset($_POST['endereco_id']) ? intval($_POST['endereco_id']) : 0;
$produtos = $_POST['produtos'] ?? [];

// 1️⃣ Verificar se escolheu pelo menos um produto
if (count($produtos) == 0) {
    die("<h3>Selecione pelo menos um produto.</h3><a href='form_pedidos.php'>Voltar</a>");
}

// 2️⃣ Verificar se o endereço é válido
if ($endereco_id <= 0) {
    die("<h3>Selecione um endereço válido.</h3><a href='form_pedidos.php'>Voltar</a>");
}

// 3️⃣ Verificar se o endereço pertence ao cliente
$sqlEnd = "
    SELECT * FROM enderecos 
    WHERE id = $endereco_id 
    AND cliente_cpf = '" . mysqli_real_escape_string($con, $cpf) . "'
";

$resEnd = mysqli_query($con, $sqlEnd);

if (!$resEnd || mysqli_num_rows($resEnd) == 0) {
    die("<h3>Endereço não encontrado ou não pertence à sua conta!</h3>
         <a href='form_pedidos.php'>Voltar</a>");
}

$end = mysqli_fetch_assoc($resEnd);

// 4️⃣ Montar string completa do endereço
$cep = mysqli_real_escape_string($con, $end['cep']);
$logradouro = mysqli_real_escape_string($con, $end['logradouro']);
$numero = mysqli_real_escape_string($con, $end['numero']);
$complemento = mysqli_real_escape_string($con, $end['complemento']);
$referencia = mysqli_real_escape_string($con, $end['referencia']);

$endereco_final = $logradouro . ", " . $numero;

if (!empty($complemento)) {
    $endereco_final .= " - " . $complemento;
}

$endereco_final .= " (CEP $cep)";

if (!empty($referencia)) {
    $endereco_final .= " - Ref: " . $referencia;
}

// 5️⃣ Inserir pedido
$sqlPedido = "
    INSERT INTO pedidos (Clientes_cpf, endereco, status, Entregador_cpf)
    VALUES (
        '" . mysqli_real_escape_string($con, $cpf) . "',
        '" . mysqli_real_escape_string($con, $endereco_final) . "',
        'PENDENTE',
        NULL
    )
";

if (!mysqli_query($con, $sqlPedido)) {
    die("<h3>Erro ao criar pedido: </h3>" . mysqli_error($con));
}

$idPedido = mysqli_insert_id($con);

// 6️⃣ Inserir produtos do pedido
foreach ($produtos as $prod) {
    $prodInt = intval($prod);
    if ($prodInt <= 0) continue;

    mysqli_query(
        $con,
        "INSERT INTO pedidos_has_produtos (Pedidos_CodigoPedidos, Produtos_CodigoProduto)
         VALUES ($idPedido, $prodInt)"
    );
}

// 7️⃣ Redirecionar
header("Location: acompanhar_pedidos.php");
exit;
