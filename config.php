<?php
$host = "127.0.0.1";           // usar 127.0.0.1 evita problemas de IPv6
$db   = "banco_qestionario";    // nome correto do banco
$user = "root";                 // usuário MySQL
$pass = "";                     // senha vazia

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>
