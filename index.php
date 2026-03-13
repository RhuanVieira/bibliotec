<?php
session_start();

if (isset($_SESSION['usuario_id'])) {
    header("Location: inicial.php");
    exit();
} else {
    header("Location: login.php");
    exit();
}
?>
