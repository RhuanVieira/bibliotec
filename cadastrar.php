<?php
require "./backend/config.php"; // conexão com o banco

$erro = null;
$sucesso = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];
    $confirmSenha = $_POST["confirm_senha"];

    // Validações básicas
    if ($nome === "" || $email === "" || $senha === "" || $confirmSenha === "") {
        $erro = "Preencha todos os campos.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Email inválido.";
    } elseif ($senha !== $confirmSenha) {
        $erro = "As senhas não coincidem.";
    } else {
        // Verifica se email já existe
        $sql = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $sql->execute([$email]);

        if ($sql->rowCount() > 0) {
            $erro = "Este e-mail já está cadastrado.";
        } else {
            // Cadastra
            $hash = password_hash($senha, PASSWORD_DEFAULT);

            $insert = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
            $insert->execute([$nome, $email, $hash]);

            $sucesso = "Cadastro realizado com sucesso! Você será redirecionado...";
            header("refresh:2; url=login.php");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - BIBLIO TEC</title>
    <link rel="stylesheet" href="./css/cadastrar.css">
    <style>
      

    </style>
</head>
<body>
    <div class="container">
        <div class="login-card">

            <div class="logo-placeholder">
                <img src="img/Logo (1) 1.png" alt="Logo da BIBLIO TEC">
            </div>

            <h2 class="form-title">Cadastre-se</h2>

            <!-- Mensagens -->
            <?php if ($erro): ?>
                <div class="error-box"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>

            <?php if ($sucesso): ?>
                <div class="success-box"><?= htmlspecialchars($sucesso) ?></div>
            <?php endif; ?>

            <form class="login-form" method="POST" action="">
                <div class="input-group">
                    <label for="nome">Nome Completo</label>
                    <input type="text" id="nome" name="nome" placeholder="Seu nome e sobrenome" required>
                </div>

                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Digite seu melhor email" required>
                </div>

                <div class="input-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="Crie uma senha forte" required>
                </div>

                <div class="input-group">
                    <label for="confirm-senha">Confirme a Senha</label>
                    <input type="password" id="confirm-senha" name="confirm_senha" placeholder="Repita a senha" required>
                </div>

                <button type="submit" class="btn-entrar">CADASTRAR</button>
            </form>

            <a href="login.php" class="btn-login-link">Já tem conta? FAZER LOGIN</a>

        </div>
    </div>
</body>
</html>
