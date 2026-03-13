<?php
session_start();
require "./backend/conexao.php";

// Verifica login
if (!isset($_SESSION['usuario_nome'])) {
    header("Location: login.php");
    exit;
}

// Verifica ID
if (!isset($_GET['id'])) {
    die("Livro não encontrado.");
}

$id = intval($_GET['id']);

// Buscar livro específico
$sql = "SELECT * FROM livros WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    die("Livro não encontrado.");
}

$livro = $result->fetch_assoc();

// Buscar livros relacionados
$sql_rel = "SELECT * FROM livros WHERE id != $id ORDER BY RAND() LIMIT 5";
$relacionados = $conn->query($sql_rel);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= $livro['titulo'] ?></title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
 <link rel="stylesheet" href="./css/showbook.css">
    <style>
      
    </style>
</head>

<body>

<!-- Overlay -->
<div class="overlay" id="overlay"></div>

<!-- HEADER -->
<header>
    <div class="logo">
        <img src="img/Logo (1) 1.png">
    </div>

   
</header>

<!-- SIDEBAR -->

<!-- PÁGINA DO LIVRO -->
<main id="book-detail">
    <div class="book-header">
        <h1><?= $livro['titulo'] ?></h1>
        <p>AUTOR: <?= $livro['autor'] ?></p>
    </div>
    
    <div class="book-content">
        <div class="cover-box">
            <img src="<?= $livro['capa'] ?>" alt="Capa do livro">
        </div>
        
        <div class="info-box">
            <p><?= nl2br($livro['lore']) ?></p>

           <a href="confirmar.php?id=<?= $livro['id'] ?>">
    <button class="emprestimo-btn">EMPRÉSTIMO</button>
</a>


        <a href="acervo.php">
            <button class="voltar-btn">VOLTAR</button>
        </a>
           
        </div>
    </div>
</main>



<!-- JS MENU -->
<script>
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
const openBtn = document.getElementById('openSidebar');

openBtn.onclick = () => {
    sidebar.classList.add('open');
    overlay.classList.add('visible');
};

overlay.onclick = () => {
    sidebar.classList.remove('open');
    overlay.classList.remove('visible');
};
</script>

</body>
</html>
