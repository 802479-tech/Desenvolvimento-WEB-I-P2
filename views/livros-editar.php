<?php
include_once __DIR__ . '/../utils.php';
proteger();
include_once __DIR__ . '/../config/database.php';
include_once __DIR__ . '/partials/header.php';

$id = (int) ($_GET['id'] ?? 0);

$db = new Database();
$conn = $db->getConnection();

$sql = "SELECT * FROM livros WHERE id = :id"; //bloco de checagem
$stmt = $conn->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$livro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$livro) {
    echo "<p>Livro não encontrado.</p>";
    require_once __DIR__ . '/partials/footer.php';
    exit;
}
?>

<h2>Editar livro</h2>

<form method="POST" action="../controllers/livrosController.php?action=update&id=<?= $livro['id'] ?>">
    <label for="titulo">Título:</label><br>
    <input type="text" id="titulo" name="titulo" required value="<?= htmlspecialchars($livro['titulo']) ?>"><br><br>

    <label for="autor">Autor:</label><br>
    <input type="text" id="autor" name="autor" required value="<?= htmlspecialchars($livro['autor']) ?>"><br><br>

    <label for="ano">Ano:</label><br>
    <input type="number" id="ano" name="ano" value="<?= htmlspecialchars($livro['ano']) ?>"><br><br>

    <label for="categoria">Categoria:</label><br>
    <input type="text" id="categoria" name="categoria" value="<?= htmlspecialchars($livro['categoria']) ?>"><br><br>

    <button type="submit">Atualizar</button>
    <button type="button" onclick="window.location.href='livros-listar.php';">
        Cancelar
    </button>
</form>

<?php include_once __DIR__ . '/partials/footer.php'; ?>