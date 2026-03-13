<?php
session_start();
require "./backend/conexao.php";

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_POST['livro_id'], $_POST['data_devolucao'])) {
    die("Dados da reserva não recebidos.");
}

$usuario_id = $_SESSION['usuario_id'];
$usuario    = $_SESSION['usuario_nome'];
$livro_id   = intval($_POST['livro_id']);
$data_dev   = $_POST['data_devolucao'];

// Verifica se já tem reserva
$check = $conn->prepare("SELECT livro_reservado_id FROM usuarios WHERE id = ?");
$check->bind_param("i", $usuario_id);
$check->execute();
$res = $check->get_result()->fetch_assoc();

if (!empty($res['livro_reservado_id'])) {
    die("Você já possui um livro reservado.");
}

// Busca livro
$sql = $conn->prepare("SELECT titulo, autor, capa FROM livros WHERE id = ?");
$sql->bind_param("i", $livro_id);
$sql->execute();
$result = $sql->get_result();

if ($result->num_rows === 0) {
    die("Livro não encontrado.");
}

$livro = $result->fetch_assoc();

// Atualiza usuário
$update = $conn->prepare("
    UPDATE usuarios 
    SET livro_reservado_id = ?, 
        data_devolucao = ?
    WHERE id = ?
");
$update->bind_param("isi", $livro_id, $data_dev, $usuario_id);
$update->execute();

$data_formatada = date("d/m/Y", strtotime($data_dev));
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Reserva Confirmada</title>
    <link rel="stylesheet" href="./css/final.css">
</head>
<body>

<header>
    <img src="img/Logo (1) 1.png" class="logo-icon">
</header>

<main id="final-confirmation-screen">
    <div class="confirmation-text-box">
        <h1>RESERVA CONFIRMADA!</h1>

        <div class="book-box">
            <img src="<?= htmlspecialchars($livro['capa']) ?>">
            <p><b><?= htmlspecialchars($livro['titulo']) ?></b></p>
            <p><?= htmlspecialchars($livro['autor']) ?></p>
        </div>

        <p class="date"><b>Devolução:</b> <?= $data_formatada ?></p>
        <p>Responsável: <b><?= htmlspecialchars($usuario) ?></b></p>

        <a href="reservas.php" class="btn-voltar">Minhas Reservas</a>
    </div>
</main>

</body>
</html>
