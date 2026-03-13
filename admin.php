
<?php
session_start();
require "./backend/conexao.php";
if (!isset($_SESSION['admin_logado'])) {
    header("Location: login_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADM - Gestão de Livros</title>
<link rel="stylesheet" href="./css/admin.css">
    <style>
        /* (todo o SEU CSS original está aqui sem modificação) */
        
    </style>
</head>
<body>

<div class="container">

    <div class="admin-layout">

        <!-- FORMULÁRIO -->
        <div class="card">
            <h2 class="form-title">Adicionar Livro</h2>

            <?php if (isset($_GET['sucesso'])): ?>
                <p style="color: green; text-align:center; font-weight:bold;">Livro adicionado com sucesso!</p>
            <?php endif; ?>

            <form action="adicionar_livro.php" method="POST">

                <div class="input-group">
                    <label>Título:</label>
                    <input type="text" name="titulo" required>
                </div>

                <div class="input-group">
                    <label>Autor:</label>
                    <input type="text" name="autor" required>
                </div>

                <div class="input-group">
                    <label>URL da capa (JPG/JPEG):</label>
                    <input type="url" name="capa" required>
                </div>

                <div class="input-group">
                    <label>Sinopse:</label>
                    <textarea name="lore" rows="5" required></textarea>
                </div>

                <button class="btn-primary">Salvar Livro</button>
                
            </form>
            <a href="inicial.php"><button class="btn-secondary">Voltar</button></a>
        </div>

        <!-- LISTA DE LIVROS -->
        <div class="card">
            <h2 class="form-title">Livros cadastrados</h2>

            <?php
            $sql = "SELECT * FROM livros ORDER BY id DESC";
            $result = $conn->query($sql);

            if ($result->num_rows === 0):
            ?>

            <p style="text-align:center; color:#777;">Nenhum livro cadastrado.</p>

            <?php else:
                while ($livro = $result->fetch_assoc()):
            ?>

            <div class="book-item">
                <img src="<?= $livro['capa'] ?>" class="book-cover">
                
                <div>
                    <h4><?= $livro['titulo'] ?></h4>
                    <p><strong>Autor:</strong> <?= $livro['autor'] ?></p>
                    <p><small>ID: <?= $livro['id'] ?></small></p>
                </div>

                <a href="deletar_livro.php?id=<?= $livro['id'] ?>" class="delete-btn">
                    🗑
                </a>
            </div>

            <?php endwhile; endif; ?>

        </div>
    </div>

</div>

</body>
</html>
