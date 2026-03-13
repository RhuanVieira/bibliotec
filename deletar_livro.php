<?php
require "./backend/conexao.php";

$id = $_GET['id'];

$conn->query("DELETE FROM livros WHERE id = $id");

header("Location: admin.php");
exit();
?>
