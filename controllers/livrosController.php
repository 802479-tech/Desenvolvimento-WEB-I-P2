<?php
include_once __DIR__ . '/../config/database.php';
include_once __DIR__ . '/../utils.php';

proteger();

$acao = $_GET['action'] ?? '';

$db = new Database();
$conn = $db->getConnection();
$user_id = $_SESSION['user_id'];


if ($acao === 'store' && $_SERVER['REQUEST_METHOD'] === 'POST') { //bloco de logica do create

    $titulo = trim($_POST['titulo'] ?? '');
    $autor = trim($_POST['autor'] ?? '');
    $ano = $_POST['ano'] !== '' ? (int) $_POST['ano'] : null;
    $categoria = trim($_POST['categoria'] ?? '');

    $sql = "INSERT INTO livros (titulo, autor, ano, categoria, user_id)
            VALUES (:titulo, :autor, :ano, :categoria, :user_id)";

    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':titulo', $titulo);
    $stmt->bindValue(':autor', $autor);
    $stmt->bindValue(':ano', $ano, PDO::PARAM_INT);
    $stmt->bindValue(':categoria', $categoria);
    $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();

    redirecionar('../views/livros-listar.php');


} elseif ($acao === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') { //bloco de logica do update

    $id = (int) ($_GET['id'] ?? 0);


    $sqlCheck = "SELECT id FROM livros WHERE id = :id AND user_id = :user_id";
    $check = $conn->prepare($sqlCheck);
    $check->bindValue(':id', $id, PDO::PARAM_INT);
    $check->bindValue(':user_id', $user_id, PDO::PARAM_INT);
    $check->execute();

    if (!$check->fetch()) {
        redirecionar('../views/livros-listar.php?erro=acesso_negado');
    }

    $titulo = trim($_POST['titulo'] ?? '');
    $autor = trim($_POST['autor'] ?? '');
    $ano = $_POST['ano'] !== '' ? (int) $_POST['ano'] : null;
    $categoria = trim($_POST['categoria'] ?? '');

    $sql = "UPDATE livros
               SET titulo = :titulo,
                   autor = :autor,
                   ano = :ano,
                   categoria = :categoria
             WHERE id = :id AND user_id = :user_id";

    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':titulo', $titulo);
    $stmt->bindValue(':autor', $autor);
    $stmt->bindValue(':ano', $ano, PDO::PARAM_INT);
    $stmt->bindValue(':categoria', $categoria);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();

    redirecionar('../views/livros-listar.php');

} elseif ($acao === 'delete') { //bloco de logica do delete

    $id = (int) ($_GET['id'] ?? 0);

    $sqlCheck = "SELECT id FROM livros WHERE id = :id AND user_id = :user_id";
    $check = $conn->prepare($sqlCheck);
    $check->bindValue(':id', $id, PDO::PARAM_INT);
    $check->bindValue(':user_id', $user_id, PDO::PARAM_INT);
    $check->execute();

    if ($check->fetch()) {
        $sql = "DELETE FROM livros WHERE id = :id AND user_id = :user_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
    }

    redirecionar('../views/livros-listar.php');

} else {
    redirecionar('../views/livros-listar.php');
}
