<?php
include_once __DIR__ . "/../config/database.php";
include_once __DIR__ . "/../utils.php";

proteger();

$db = new Database();
$conn = $db->getConnection();
$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM livros
        WHERE user_id = :user_id
        ORDER BY titulo";

$stmt = $conn->prepare($sql);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();

$livros = $stmt->fetchAll(PDO::FETCH_ASSOC);

include_once __DIR__ . "/partials/header.php";
?>

<main>
    <h2>Meus Livros</h2>

    <a class="botao" href="livros-cadastrar.php">Cadastrar novo livro</a>
    <br><br>

    <?php if (empty($livros)): ?>
        <p>Nenhum livro cadastrado ainda.</p>
    <?php else: ?>

        <table>
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Ano</th>
                    <th>Categoria</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livros as $livro): ?>
                    <tr>
                        <td><?= htmlspecialchars($livro['titulo']) ?></td>
                        <td><?= htmlspecialchars($livro['autor']) ?></td>
                        <td><?= htmlspecialchars($livro['ano']) ?></td>
                        <td><?= htmlspecialchars($livro['categoria']) ?></td>
                        <td>
                            <a href="livros-editar.php?id=<?= $livro['id'] ?>">Editar</a> |
                            <a href="../controllers/livrosController.php?action=delete&id=<?= $livro['id'] ?>"
                                onclick="return confirm('Deseja realmente excluir este livro?')">
                                Excluir
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>
</main>

<?php

include_once __DIR__ . "/partials/footer.php";
?>