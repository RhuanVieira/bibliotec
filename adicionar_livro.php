<?php
require "./backend/conexao.php";

$titulo = $_POST['titulo'];
$autor = $_POST['autor'];
$capa = $_POST['capa'];
$lore = $_POST['lore'];

$sql = "INSERT INTO livros (titulo, autor, capa, lore) 
        VALUES ('$titulo', '$autor', '$capa', '$lore')";

$conn->query($sql);

header("Location: admin.php?sucesso=1");
exit();
?>
