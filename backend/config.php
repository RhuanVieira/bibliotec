<?php
$host = "localhost";   // MySQL Hostname
$user = "root";              // MySQL Username
$pass = "";            // MySQL Password
$db   = "bibliotec";          // MySQL Database Name


try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar: " . $e->getMessage());
}
?>
