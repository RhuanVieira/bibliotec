<?php
session_start();
require "./backend/conexao.php";

// Se o usuário não estiver logado, redireciona
$nomeUsuario = $_SESSION['usuario_nome'];

$stmt = $conn->prepare("SELECT email FROM usuarios WHERE nome = ?");
$stmt->bind_param("s", $nomeUsuario);
$stmt->execute();
$result = $stmt->get_result();
$dadosUsuario = $result->fetch_assoc();

$email = $dadosUsuario['email'] ?? 'Não informado';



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
       /* CONTAINER CENTRAL */
.account-container {
    min-height: calc(100vh - 80px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

/* CARD */
.account-card {
    background: #ffffff;
    width: 100%;
    max-width: 420px;
    padding: 32px;
    border-radius: 16px;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
    text-align: center;
    font-family: 'Inter', sans-serif;
}

/* AVATAR */
.account-avatar {
    width: 90px;
    height: 90px;
    background: linear-gradient(45deg, #4a7efc, #00d6c9);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.account-avatar i {
    color: #fff;
    font-size: 36px;
}

/* TÍTULO */
.account-card h2 {
    margin-bottom: 20px;
    font-size: 24px;
    color: #111827;
}

/* INFORMAÇÕES */
.account-info {
    text-align: left;
    margin-bottom: 25px;
}

.account-info p {
    font-size: 15px;
    color: #374151;
    margin: 10px 0;
}

/* BOTÕES */
.account-actions {
    display: flex;
    gap: 12px;
    justify-content: center;
}

.btn-account {
    flex: 1;
    padding: 12px;
    border-radius: 10px;
    background: #4a7efc;
    color: #fff;
    text-decoration: none;
    font-weight: 500;
    transition: background 0.3s ease;
}

.btn-account:hover {
    background: #4a7efc;
}

.btn-account.logout {
    background: #fff;
    border: 1px solid #4a7efc;
    color:#4a7efc;
}

.btn-account.logout:hover {
   
}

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
    <a href=""> <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></a>
    <a href="admin.php">Admin</a>
    <a href="logout.php">Logout</a>
    
   
    
</div>


<div class="account-container">
    <div class="account-card">
        <div class="account-avatar">
            <i class="fas fa-user"></i>
        </div>

        <h2>Minha Conta</h2>

        <div class="account-info">
            <p><strong>Nome:</strong> <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></p>
           <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>

            <p><strong>Tipo de Conta:</strong> Usuário</p>
        </div>

        <div class="account-actions">
            <a href="reservas.php" class="btn-account">Minhas Reservas</a>
            <a href="logout.php" class="btn-account logout">Sair</a>
        </div>
    </div>
</div>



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





</body>
</html>