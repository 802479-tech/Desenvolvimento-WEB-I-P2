<?php
include_once __DIR__ . '/../utils.php';
proteger();
include_once __DIR__ . '/partials/header.php';
?>

<h2>Cadastrar novo livro</h2>

<form method="POST" action="../controllers/livrosController.php?action=store">
    <label for="titulo">Título:</label><br>
    <input type="text" id="titulo" name="titulo" required><br><br>

    <label for="autor">Autor:</label><br>
    <input type="text" id="autor" name="autor" required><br><br>

    <label for="ano">Ano:</label><br>
    <input type="number" id="ano" name="ano" required><br><br>

    <label for="categoria">Categoria:</label><br>
    <input type="text" id="categoria" name="categoria" required><br><br>

    <button type="submit">Salvar</button>

    <button type="button" onclick="window.location.href='livros-listar.php';">
        Cancelar
    </button>
</form>

<?php include_once __DIR__ . '/partials/footer.php'; ?>