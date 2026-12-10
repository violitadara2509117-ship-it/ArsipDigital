<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['login']) && empty($_SESSION['admin_id'])) {
    $_SESSION['tujuan'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit;
}