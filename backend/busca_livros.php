<?php
require "conexao.php";

$termo = $_GET['q'] ?? '';

if (strlen($termo) < 2) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT id, titulo, autor, capa 
        FROM livros 
        WHERE titulo LIKE ? OR autor LIKE ?
        LIMIT 6";

$stmt = $conn->prepare($sql);
$like = "%$termo%";
$stmt->bind_param("ss", $like, $like);
$stmt->execute();
$result = $stmt->get_result();

$livros = [];
while ($row = $result->fetch_assoc()) {
    $livros[] = $row;
}

echo json_encode($livros);
