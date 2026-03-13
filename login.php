<?php
session_start();
require_once "./backend/config.php";

$erro = null;

if (isset($_SESSION['usuario_id'])) {
    header("Location: inicial.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($email === '' || $senha === '') {
        $erro = "Preencha email e senha.";
    } else {
        $stmt = $pdo->prepare("
            SELECT id, nome, email, senha 
            FROM usuarios 
            WHERE email = :email 
            LIMIT 1
        ");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($senha, $user['senha'])) {
            $_SESSION['usuario_id']   = $user['id'];
            $_SESSION['usuario_nome'] = $user['nome'];
            $_SESSION['usuario_email'] = $user['email'];

            header("Location: inicial.php");
            exit();
        } else {
            $erro = "Email ou senha incorretos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BIBLIO TEC</title>
     <link rel="stylesheet" href="./css/login.css">
    <style>
       
    </style>
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="logo-placeholder">
                <div class="logo"><img src="img/Logo (1) 1.png" alt="" style="width: 70px;"></div>
            </div>

            <?php if ($erro): ?>
                <div class="error-box"><?php echo htmlspecialchars($erro, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form class="login-form" method="post" action="">
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Digite seu email" required value="<?php echo isset($email) ? htmlspecialchars($email, ENT_QUOTES, 'UTF-8') : ''; ?>">
                </div>

                <div class="input-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>
                </div>

                <a href="#" class="forgot-password">Esqueceu a senha?</a>

                <button type="submit" class="btn-entrar">ENTRAR</button>
            </form>

            <a href="cadastrar.php" class="btn-cadastrar">CADASTRAR</a>

        </div>
    </div>
</body>
</html>
