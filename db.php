<?php
$servername = "localhost";
$username   = "root";   // padrão do XAMPP
$password   = "";       // no XAMPP geralmente a senha vem vazia
$dbname     = "biblioteca"; // nome do banco de dados que criamos

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
?>
