<?php
session_start();
require "./backend/conexao.php";

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Busca livro reservado + data
$sql = $conn->prepare("
    SELECT l.titulo, l.autor, l.capa, u.data_devolucao
    FROM usuarios u
    LEFT JOIN livros l ON l.id = u.livro_reservado_id
    WHERE u.id = ?
");
$sql->bind_param("i", $usuario_id);
$sql->execute();
$livro = $sql->get_result()->fetch_assoc();

// Calcula dias restantes
$dias_restantes = null;
if (!empty($livro['data_devolucao'])) {
    $hoje = new DateTime();
    $devolucao = new DateTime($livro['data_devolucao']);
    $diff = $hoje->diff($devolucao);
    $dias_restantes = (int)$diff->format("%r%a");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Minhas Reservas</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="./css/reservas.css">
    <link rel="stylesheet" href="./css/inicial.css">
    
</head>
<body>

<div class="overlay" id="overlay"></div>

<header>
    <div class="logo">
        <img src="img/Logo (1) 1.png" style="width:70px">
    </div>
    <button id="openSidebar"><i class="fas fa-bars toggle"></i></button>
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

<section class="books-related-section">
    <h2 class="related-title">Meus Reservados</h2>

    <div class="related-content">
        <?php if ($livro && $livro['titulo']): ?>
            <div class="related-book-container">
                <div class="related-book">
                    <img src="<?= htmlspecialchars($livro['capa']) ?>">
                </div>

                <div class="related-book-info">
                    <h4><?= htmlspecialchars($livro['titulo']) ?></h4>
                    <p><?= htmlspecialchars($livro['autor']) ?></p>

                    <?php if ($dias_restantes >= 0): ?>
                        <p style="color:#0a7;">
                           Faltam <b><?= $dias_restantes ?></b> dias para devolver
                        </p>
                    <?php else: ?>
                        <p style="color:#c00;">
                            Prazo expirado!
                        </p>
                    <?php endif; ?>

                    <form action="cancelar_reserva.php" method="POST">
                        <button class="btn-voltar" >
                            Excluir Reserva
                        </button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <p style="color:#777;">Nenhum livro reservado.</p>
        <?php endif; ?>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const openBtn = document.getElementById('openSidebar');
    const closeBtn = document.getElementById('closeSidebar');
    const overlay = document.getElementById('overlay');

    function abrirSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('visible');
        document.body.style.overflow = 'hidden';
    }

    function fecharSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('visible');
        document.body.style.overflow = '';
    }

    openBtn.onclick = abrirSidebar;
    closeBtn.onclick = fecharSidebar;
    overlay.onclick = fecharSidebar;
});
</script>

</body>
</html>
