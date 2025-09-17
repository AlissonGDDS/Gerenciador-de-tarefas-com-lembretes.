<?php
$host = "localhost";
$dbname = "saborela_2024";
$user = "root";  // padrão XAMPP
$pass = "";      // senha geralmente em branco no XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>
