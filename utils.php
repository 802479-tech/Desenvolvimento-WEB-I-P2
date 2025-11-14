<?php
function iniciarSessao()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function proteger()
{
    iniciarSessao();
    if (!isset($_SESSION['user_id'])) {

        header('Location: /views/login.php?erro=acesso');
        exit;
    }
}


function redirecionar($destino)
{
    header("Location: $destino");
    exit;
}
