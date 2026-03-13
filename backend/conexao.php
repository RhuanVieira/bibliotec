<?php
$host = "localhost";   // MySQL Hostname
$user = "root";              // MySQL Username
$pass = "";            // MySQL Password
$db   = "bibliotec";          // MySQL Database Name          // MySQL Database Name


$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>
