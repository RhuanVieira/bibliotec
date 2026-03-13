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
    <title>Biblioteca Virtual</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
     <link rel="stylesheet" href="./css/inicial.css">
    <style>
       
    </style>
    <link rel="stylesheet" href="./css/acervo.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
</head>
<body>

<div class="overlay" id="overlay"></div>

<header>
    <div class="logo">
       <img src="img/Logo (1) 1.png" alt="" class="logo-icon">
    </div>
    <nav>
        <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">Disponíveis</a></li>
            
            <li><a href="#">Suporte</a></li>
        </ul>
    </nav>
    <button id="openSidebar" aria-label="Abrir Menu">
        <i class="fas fa-bars toggle" ></i>
    </button> 
</header>

<div id="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-home"></i>
        <h3>Menu Principal</h3>
        <i class="fas fa-times close-icon" id="closeSidebar" title="Fechar menu"></i>
    </div>
    <a href="inicial.php">Home</a>
    <a href="acervo.php">Acervo</a>
    <a href="reservas.php">Minhas reservas</a>
    <a href="perfil.php"> <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></a>
    <a href="admin_login.php">Admin</a>
    <a href="logout.php">Logout</a>
    
   
    
</div>

<section class="hero">
    
      
    <div class="text-rotator">
        <h1>
        <span class="highlight active">SEJA BEM-VINDO À NOSSA BIBLIOTECA VIRTUAL, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?> !</span>
        <span class="highlight">ENCONTRE SEU PRÓXIMO MUNDO EM NOSSAS PÁGINAS.</span>
        <span class="highlight">MILHARES DE TÍTULOS À SUA ESPERA.</span>
        <span class="highlight">LOCAÇÃO E ACESSO VIRTUAL IMEDIATO.</span>
        </h1>
    </div>

       


</section>
<section class="pesquisa">
<div class="search-container">
    <form class="search-box" onsubmit="return false;">
        <input 
            type="text" 
            id="searchInput"
            placeholder="Pesquise por livros ou autores..."
            autocomplete="off"
        >
        <button type="button">
            <i class="fas fa-search"></i>
        </button>
    </form>

    <!-- BOX DE SUGESTÕES -->
   
</div>
 <div id="suggestions" class="suggestions-box"></div>
</section>

<section class="books-related-section">
   

    <div class="related-content">


<?php
// Busca todos os livros cadastrados

// Livros recomendados (ex: últimos adicionados)
$sql = "SELECT * FROM livros ORDER BY id DESC LIMIT 7";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<p style='color:#777;'>Nenhum livro recomendado no momento.</p>";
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
// O Script é o mesmo, mas a correção do ID no HTML garante que ele encontre o botão.
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const openBtn = document.getElementById('openSidebar');
    const closeBtn = document.getElementById('closeSidebar');
    const overlay = document.getElementById('overlay');

    function abrirSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('visible');
    }

    function fecharSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('visible');
    }

    // O elemento openBtn agora é o <button> com o ID.
    if (openBtn) {
        openBtn.addEventListener('click', abrirSidebar);
        // Suporte para teclado (acessibilidade)
        openBtn.addEventListener('keydown', function(e){
            if (e.key === 'Enter' || e.key === ' ') { 
                e.preventDefault(); 
                abrirSidebar(); 
            }
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', fecharSidebar);
    }

    if (overlay) {
        overlay.addEventListener('click', fecharSidebar);
    }
});


</script>

<script>
    // Adicione este bloco após o código da sidebar, mas dentro do DOMContentLoaded
document.addEventListener('DOMContentLoaded', function() {
    // ... Código da Sidebar ...
    
    // --- Script para Rotação de Frases ---
    const phrasesContainer = document.querySelector('.text-rotator');
    if (phrasesContainer) {
        const phrases = phrasesContainer.querySelectorAll('span');
        let currentIndex = 0;
        const intervalTime = 4000; // 4000 milissegundos = 4 segundos

        function rotatePhrase() {
            // 1. Remove a classe 'active' da frase atual
            phrases[currentIndex].classList.remove('active');

            // 2. Calcula o índice da próxima frase (volta para 0 se for a última)
            currentIndex = (currentIndex + 1) % phrases.length;

            // 3. Adiciona a classe 'active' à próxima frase
            phrases[currentIndex].classList.add('active');
        }

        // Inicia a rotação automática a cada 4 segundos
        setInterval(rotatePhrase, intervalTime);
    }
});
// --- Fim Script Rotação de Frases ---
</script>

<script>
const input = document.getElementById('searchInput');
const box = document.getElementById('suggestions');

input.addEventListener('keyup', async () => {
    const q = input.value.trim();

    if (q.length < 2) {
        box.style.display = 'none';
        box.innerHTML = '';
        return;
    }

    const res = await fetch(`backend/busca_livros.php?q=${encodeURIComponent(q)}`);
    const livros = await res.json();

    if (livros.length === 0) {
        box.style.display = 'none';
        return;
    }

    box.innerHTML = '';
    box.style.display = 'block';

    livros.forEach(livro => {
        const item = document.createElement('div');
        item.classList.add('suggestion-item');

        item.innerHTML = `
            <img src="${livro.capa}">
            <div class="suggestion-info">
                <h4>${livro.titulo}</h4>
                <p>${livro.autor}</p>
            </div>
        `;

        item.onclick = () => {
            window.location.href = `showbook.php?id=${livro.id}`;
        };

        box.appendChild(item);
    });
});

// Fecha sugestões ao clicar fora
document.addEventListener('click', e => {
    if (!e.target.closest('.search-container')) {
        box.style.display = 'none';
    }
});
</script>


</body>
</html>