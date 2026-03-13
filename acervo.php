<?php
session_start();
require "./backend/conexao.php";

// Se o usuário não estiver logado, redireciona
if (!isset($_SESSION['usuario_nome'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Biblioteca Virtual - Acervo de Livros</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="./css/acervo.css">
</head>

<body>

<div class="overlay" id="overlay"></div>

<header>
    <div class="logo">
        <img src="img/Logo (1) 1.png" style="width:70px;">
    </div>

    <i class="fas fa-bars toggle" id="openSidebar"></i>
</header>

<div id="sidebar">
    <div class="sidebar-header">
        Acervo
        <i class="fas fa-times close-icon" id="closeSidebar"></i>
    </div>
    <a href="inicial.php">Home</a>
    <a href="acervo.php">Acervo</a>
    <a href="reservas.php">Minhas reservas</a>
    <a href="perfil.php"> <?= htmlspecialchars($_SESSION['usuario_nome']) ?> </a>
    <a href="admin_login.php">Admin</a>
    <a href="logout.php">Logout</a>
</div>

<section class="books-related-section">
    <h2 class="related-title">Nosso Acervo</h2>

    <div class="related-content">

<?php
// Busca todos os livros cadastrados
$sql = "SELECT * FROM livros ORDER BY id DESC";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<p style='color:#777;'>Nenhum livro cadastrado ainda.</p>";
} else {
    while ($livro = $result->fetch_assoc()) {

        echo '
       <a href="showbook.php?id='.$livro['id'].'" class="related-book-container">


            <div class="related-book">
                <img src="'.$livro['capa'].'" alt="Capa de '.$livro['titulo'].'">
            </div>
            <div class="related-book-info">
                <h4>'.$livro['titulo'].'</h4>
                <p>'.$livro['autor'].'</p>
            </div>
        </a>
        ';
    }
}
?>

    </div>
</section>

<script>
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
document.getElementById('openSidebar').onclick = () => { sidebar.classList.add('open'); overlay.classList.add('visible'); };
document.getElementById('closeSidebar').onclick = () => { sidebar.classList.remove('open'); overlay.classList.remove('visible'); };
overlay.onclick = () => { sidebar.classList.remove('open'); overlay.classList.remove('visible'); };
</script>

</body>
</html>
