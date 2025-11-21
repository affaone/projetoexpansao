<?php
// Certifique-se de que esta é a PRIMEIRA linha do arquivo.

$host = "localhost";
$user = "root";
$pass = ""; // No XAMPP a senha padrão é vazia
$db   = "sistema_vida";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
// Não use a tag de fechamento ?>