<?php
include_once __DIR__ . '/../config/database.php';
include_once __DIR__ . '/../utils.php';

iniciarSessao();

$acao = $_GET['action'] ?? '';

$db = new Database();
$conn = $db->getConnection();

if ($acao === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') { //checa se houve login e o se metodo usado foi post

    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $sql = "SELECT * FROM users WHERE email = :email LIMIT 1"; //bloco de busca pelo usuario quando ele logar,aqui tratamos o email
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':email', $email);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario['senha'])) { //e aqui tratamos a senha, visto que ela esta em formato hash no banco
        $_SESSION['user_id'] = $usuario['id'];
        $_SESSION['user_nome'] = $usuario['nome'];
        redirecionar('../views/dashboard.php'); //caminho caso de tudo certo
    } else {
        redirecionar('../views/login.php?erro=1'); //erro caso algo esteja errado (senha ou email)
    }


} elseif ($acao === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') { //bloco de tratamento de registro

    $nome = trim($_POST['nome'] ?? ''); //guarda as infos passadas
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $sqlEmail = "SELECT id FROM users WHERE email = :email";
    $stmt = $conn->prepare($sqlEmail);
    $stmt->bindValue(':email', $email);
    $stmt->execute();

    if ($stmt->fetch()) {
        redirecionar('../views/register.php?erro=E-mail já cadastrado!'); //disparo de erro em caso de email ja registrado
    }

    $hash = password_hash($senha, PASSWORD_DEFAULT); //transforma a senha inserida em hash

    $sql = "INSERT INTO users (nome, email, senha)
            VALUES (:nome, :email, :senha)";

    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':email', $email);
    $stmt->bindValue(':senha', $hash);
    $stmt->execute();

    $_SESSION['user_id'] = $conn->lastInsertId();
    $_SESSION['user_nome'] = $nome;

    redirecionar('../views/dashboard.php');


} elseif ($acao === 'logout') { //bloco de logout, so destroy a sessao e envia para a pagina de login

    session_destroy();
    redirecionar('../views/login.php');

} else {
    redirecionar('../views/login.php');
}
