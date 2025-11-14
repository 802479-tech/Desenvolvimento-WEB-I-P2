<?php
include_once __DIR__ . '/../utils.php';
proteger();
include_once __DIR__ . '/partials/header.php';
?>

<h2>Bem-vindo(a), <?= htmlspecialchars($_SESSION['user_nome']) ?>!</h2>

<p>Use o menu abaixo para gerenciar sua biblioteca pessoal.</p>

<a class="botao botao-dashboard" href="livros-listar.php">Visualizar todos os livros</a>
<a class="botao botao-dashboard" href="livros-cadastrar.php">Cadastrar novo livro</a>


<?php include_once __DIR__ . '/partials/footer.php'; ?>