<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Hapus hanya data login admin
unset($_SESSION['admin_id'], $_SESSION['admin_nama'], $_SESSION['admin_token']);
header('Location: admin_login.php');
exit;
