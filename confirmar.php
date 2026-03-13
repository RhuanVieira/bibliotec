<?php
session_start();
require "./backend/conexao.php";

// Usuário precisa estar logado
if (!isset($_SESSION['usuario_nome'])) {
    header("Location: login.php");
    exit;
}

// Verifica ID DO LIVRO
if (!isset($_GET['id'])) {
    die("Nenhum livro selecionado.");
}

$livro_id = intval($_GET['id']);

// Busca o livro escolhido
$sql = $conn->prepare("SELECT * FROM livros WHERE id = ?");
$sql->bind_param("i", $livro_id);
$sql->execute();
$res = $sql->get_result();

if ($res->num_rows === 0) {
    die("Livro não encontrado.");
}

$livro = $res->fetch_assoc();

// Criar código da reserva
$codigo = strtoupper(substr(md5(uniqid()), 0, 8));

// Usuário logado
$usuario = $_SESSION['usuario_nome'];

// CALCULA A DATA DE DEVOLUÇÃO (15 DIAS)
$data_devolucao = date("Y-m-d", strtotime("+15 days"));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Biblioteca Virtual - Confirmação de Reserva</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
 <link rel="stylesheet" href="./css/confirmar.css">
    <style>
      
    </style>
</head>
<body>

<div class="overlay" id="overlay"></div>

<header>
    <img src="img/Logo (1) 1.png" class="logo-icon">
  
</header>

<main id="confirmation-screen">
    <div class="confirmation-box">
        <h1>CONFIRME SUA RESERVA</h1>

        <p><strong><?= $livro['titulo'] ?> - <?= $livro['autor'] ?></strong></p>
        <p><b>Código:</b> #<?= $codigo ?></p>
        <p><b>Responsável:</b> <?= $usuario ?></p>
        <p>Devolução prevista: <b><?= date("d/m/Y", strtotime($data_devolucao)) ?></b></p>



        <!-- AGORA SALVA A RESERVA E REDIRECIONA -->
        <form action="final.php" method="POST">
            <input type="hidden" name="livro_id" value="<?= $livro_id ?>">
            <input type="hidden" name="codigo" value="<?= $codigo ?>">
            <input type="hidden" name="data_devolucao" value="<?= $data_devolucao ?>">

            <div class="related-book">
                <img src="<?= $livro['capa'] ?>" alt="Capa de <?= $livro['titulo'] ?>" style:>

            </div>

            <button type="submit" class="confirm-btn">CONFIRMAR</button>
        </form>
    </div>
</main>

<script>
document.getElementById('openSidebar').onclick = () => {
    sidebar.classList.add('open');
    overlay.classList.add('visible');
};
document.getElementById('closeSidebar').onclick = () => {
    sidebar.classList.remove('open');
    overlay.classList.remove('visible');
};
overlay.onclick = () => {
    sidebar.classList.remove('open');
    overlay.classList.remove('visible');
};
</script>

</body>
</html>
