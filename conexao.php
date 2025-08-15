<?php
$host = "localhost";
$user = "root"; // seu usuário do MySQL
$pass = ""; // sua senha do MySQL
$db = "carteirinha_pet";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}
?>
