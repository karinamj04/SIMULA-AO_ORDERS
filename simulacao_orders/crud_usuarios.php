<?php
session_start();
require "conexao.php";

// segurança
if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// BUSCA
$busca = $_GET['busca'] ?? "";

$sql = "
    SELECT cpf, nome, email, data_nascimento, nivel
    FROM clientes
    WHERE nome LIKE '%$busca%' OR cpf LIKE '%$busca%'
    ORDER BY nome
";

$res = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Gerenciar Usuários</title>
<link rel="stylesheet" href="styles.css">

<style>
.table {
    width: 100%;
    border-collapse: collapse;
}
.table th, .table td {
    border: 1px solid #ddd;
    padding: 10px;
}
.table th {
    background: #eee;
}
.btn {
    padding: 6px 12px;
    background: #333;
    color: white;
    border-radius: 5px;
    text-decoration: none;
}
</style>

</head>
<body>

<div class="container">

<h1>👥 Gerenciar Usuários</h1>
<a href="painel_admin.php">⬅ Voltar</a>

<br><br>

<a class="btn" href="adicionar_usuario.php" style="background:green;">➕ Adicionar Usuário</a>

<hr>

<form method="GET" action="crud_usuarios.php">
    <input type="text" name="busca" placeholder="Buscar por nome ou CPF" value="<?= $busca ?>">
    <button type="submit">Buscar</button>
</form>

<br>

<table class="table">
    <tr>
        <th>CPF</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Nascimento</th>
        <th>Nível</th>
        <th>Ações</th>
    </tr>

<?php while ($u = mysqli_fetch_assoc($res)): ?>
    <tr>
        <td><?= $u['cpf'] ?></td>
        <td><?= $u['nome'] ?></td>
        <td><?= $u['email'] ?></td>
        <td><?= $u['data_nascimento'] ?></td>
        <td><?= $u['nivel'] ?></td>

        <td>
            <a class="btn" href="editar_usuario.php?cpf=<?= $u['cpf'] ?>">Editar</a>

            <a class="btn" style="background:red;"
               href="delete_usuario.php?cpf=<?= $u['cpf'] ?>"
               onclick="return confirm('Tem certeza que deseja excluir este usuário?');">
                Excluir
            </a>
        </td>
    </tr>
<?php endwhile; ?>

</table>

</div>
</body>
</html>
