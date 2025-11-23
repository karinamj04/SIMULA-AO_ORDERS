<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "orders";

$con = mysqli_connect($host, $user, $pass, $db);

if (!$con) {
    die("Erro de conexão: " . mysqli_connect_error());
}

mysqli_set_charset($con, "utf8");
?>
