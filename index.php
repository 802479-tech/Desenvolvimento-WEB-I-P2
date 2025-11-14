<?php
include_once __DIR__ . '/utils.php';

iniciarSessao();

if (isset($_SESSION['user_id'])) {
    header('Location: views/dashboard.php');
} else {
    header('Location: views/login.php');
}
exit;
