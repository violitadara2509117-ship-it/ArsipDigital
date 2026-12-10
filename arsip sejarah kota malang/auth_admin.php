<?php
// Dipanggil di semua halaman admin. Pengguna biasa tidak bisa masuk.
require_once __DIR__ . '/config/koneksi.php';

if (!adalah_admin()) {
    header('Location: admin_login.php');
    exit;
}
