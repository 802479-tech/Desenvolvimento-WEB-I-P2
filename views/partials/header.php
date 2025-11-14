<?php
include_once __DIR__ . '/../../utils.php';
iniciarSessao();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Biblioteca Pessoal</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>
    <header>
        <h1>Biblioteca Pessoal</h1>
        <?php if (isset($_SESSION['user_id'])): ?>
            <nav>
                <a href="dashboard.php">Início</a>
                <a href="livros-listar.php">Meus livros</a>
                <a href="../controllers/authController.php?action=logout">Sair</a>
            </nav>
            <p class="usuario-logado">Logado como: <strong><?= htmlspecialchars($_SESSION['user_nome']) ?></strong></p>
        <?php endif; ?>
        <hr>
    </header>
    <main>