<?php
require "conexao.php";

header("Content-Type: application/json; charset=UTF-8");

// Verifica se veio CPF
if (!isset($_GET['cpf']) || empty($_GET['cpf'])) {
    echo json_encode(["erro" => true, "msg" => "CPF não enviado"]);
    exit;
}

$cpf = mysqli_real_escape_string($con, $_GET['cpf']);

// 1) Buscar o cliente
$sqlCli = "SELECT nome FROM clientes WHERE cpf = '$cpf'";
$resCli = mysqli_query($con, $sqlCli);

if (mysqli_num_rows($resCli) == 0) {
    echo json_encode(["erro" => true, "msg" => "Cliente não encontrado"]);
    exit;
}

$cliente = mysqli_fetch_assoc($resCli);

// 2) Buscar os endereços do cliente
$sqlEnd = "SELECT * FROM enderecos WHERE cliente_cpf = '$cpf'";
$resEnd = mysqli_query($con, $sqlEnd);

$listaEnd = [];

while ($e = mysqli_fetch_assoc($resEnd)) {

    // Monta texto bonito para exibição na lista
    $texto = $e['logradouro'] . ", " . $e['numero'];

    if (!empty($e['complemento'])) {
        $texto .= " - " . $e['complemento'];
    }

    $texto .= " (CEP " . $e['cep'] . ")";

    if (!empty($e['referencia'])) {
        $texto .= " - Ref: " . $e['referencia'];
    }

    // adiciona ao array final
    $listaEnd[] = [
        "id" => $e['id'],
        "texto" => $texto
    ];
}

// 3) Retorno final em JSON
echo json_encode([
    "erro" => false,
    "nome" => $cliente['nome'],
    "enderecos" => $listaEnd
]);
exit;
