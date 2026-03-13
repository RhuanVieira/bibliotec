<?php
session_start();

$erro = null;

// Se já estiver logado como admin
if (isset($_SESSION['admin_logado'])) {
    header("Location: admin.php");
    exit;
}

// ===== CREDENCIAIS FIXAS DO ADMIN =====
$admin_email = "admin@bibliotec.com";
$admin_senha = "1234"; // depois pode trocar

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($email === '' || $senha === '') {
        $erro = "Preencha email e senha.";
    } else {
        if ($email === $admin_email && $senha === $admin_senha) {
            $_SESSION['admin_logado'] = true;
            $_SESSION['admin_nome']   = "Administrador";

            header("Location: admin.php");
            exit();
        } else {
            $erro = "Credenciais de administrador inválidas.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - BIBLIO TEC</title>
    <link rel="stylesheet" href="./css/login.css">
</head>
<body>

<div class="container">
    <div class="login-card">
        <div class="logo-placeholder">
            <div class="logo">
                <img src="img/Logo (1) 1.png" style="width:70px">
            </div>
        </div>

        <h3 style="text-align:center;margin-bottom:15px;">Área Administrativa</h3>

        <?php if ($erro): ?>
            <div class="error-box"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form class="login-form" method="post">
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="input-group">
                <label>Senha</label>
                <input type="password" name="senha" required>
            </div>

            <button type="submit" class="btn-entrar">ENTRAR</button>
        </form>

        <a href="login.php" class="btn-cadastrar">Voltar ao Login</a>
    </div>
</div>

</body>
</html>
