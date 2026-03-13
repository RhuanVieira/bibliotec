<?php
session_start();
require "./backend/conexao.php";

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

$sql = $conn->prepare("
    UPDATE usuarios 
    SET livro_reservado_id = NULL, 
        data_devolucao = NULL
    WHERE id = ?
");
$sql->bind_param("i", $usuario_id);
$sql->execute();

header("Location: reservas.php");
exit;
