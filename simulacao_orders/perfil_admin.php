<?php
session_start();
require "conexao.php";

// Verifica se é admin
if (!isset($_SESSION['user']) || $_SESSION['user']['nivel'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$cpf = $_SESSION['user']['cpf'];

// Buscar dados do admin
$sql = "SELECT * FROM clientes WHERE cpf = '$cpf'";
$res = mysqli_query($con, $sql);
$admin = mysqli_fetch_assoc($res);

// ==============================
// 1️⃣ SE O ADMIN EDITOU OS DADOS
// ==============================
if (isset($_POST['acao']) && $_POST['acao'] === 'editar_dados') {

    $nome  = mysqli_real_escape_string($con, $_POST['nome']);
    $email = mysqli_real_escape_string($con, $_POST['email']);

    $sqlUp = "
        UPDATE clientes 
        SET nome = '$nome', email = '$email'
        WHERE cpf = '$cpf'
    ";

    mysqli_query($con, $sqlUp);

    // Atualiza sessão
    $_SESSION['user']['nome'] = $nome;
    $_SESSION['user']['email'] = $email;

    header("Location: perfil_admin.php?ok_dados=1");
    exit;
}

// ==============================
// 2️⃣ SE ALTEROU A SENHA
// ==============================
if (isset($_POST['acao']) && $_POST['acao'] === 'alterar_senha') {

    $senha_atual = $_POST['senha_atual'];
    $senha_nova  = $_POST['senha_nova'];
    $senha_conf  = $_POST['senha_conf'];

    // Verificar senha antiga
    if (!password_verify($senha_atual, $admin['senha'])) {
        header("Location: perfil_admin.php?erro_senha=1");
        exit;
    }

    if ($senha_nova !== $senha_conf) {
        header("Location: perfil_admin.php?erro_conf=1");
        exit;
    }

    $senhaHash = password_hash($senha_nova, PASSWORD_DEFAULT);

    mysqli_query($con, "
        UPDATE clientes 
        SET senha = '$senhaHash'
        WHERE cpf = '$cpf'
    ");

    header("Location: perfil_admin.php?ok_senha=1");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Perfil do Administrador</title>
<link rel="stylesheet" href="styles.css">

<style>
.box {
    border:1px solid #ddd;
    padding:15px;
    border-radius:6px;
    width:400px;
    margin-bottom:25px;
}
label { font-weight: bold; }
input { width:100%; padding:6px; }
</style>
</head>

<body>

<div class="container">

<h1>👤 Perfil do Administrador</h1>

<?php if (isset($_GET['ok_dados'])): ?>
<p style="color:green;">Dados atualizados com sucesso!</p>
<?php endif; ?>

<?php if (isset($_GET['ok_senha'])): ?>
<p style="color:green;">Senha alterada com sucesso!</p>
<?php endif; ?>

<?php if (isset($_GET['erro_senha'])): ?>
<p style="color:red;">Senha atual incorreta!</p>
<?php endif; ?>

<?php if (isset($_GET['erro_conf'])): ?>
<p style="color:red;">As senhas não coincidem!</p>
<?php endif; ?>

<!-- ================================== -->
<!-- DADOS DO ADMIN                     -->
<!-- ================================== -->
<div class="box">
    <h3>📌 Meus Dados</h3>

    <p><strong>CPF:</strong><br><?= $admin['cpf'] ?></p>

    <form method="POST">
        <input type="hidden" name="acao" value="editar_dados">

        <label>Nome:</label>
        <input type="text" name="nome" value="<?= $admin['nome'] ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= $admin['email'] ?>" required>

        <br><br>
        <button class="btn">Salvar Alterações</button>
    </form>
</div>

<!-- ================================== -->
<!-- ALTERAR SENHA                       -->
<!-- ================================== -->
<div class="box">
    <h3>🔑 Alterar Senha</h3>

    <form method="POST">
        <input type="hidden" name="acao" value="alterar_senha">

        <label>Senha Atual:</label>
        <input type="password" name="senha_atual" required>

        <label>Nova Senha:</label>
        <input type="password" name="senha_nova" required>

        <label>Confirmar Nova Senha:</label>
        <input type="password" name="senha_conf" required>

        <br><br>
        <button class="btn">Atualizar Senha</button>
    </form>
</div>

<br>

<a href="painel_admin.php">⬅ Voltar ao Painel</a>

</div>

</body>
</html>
