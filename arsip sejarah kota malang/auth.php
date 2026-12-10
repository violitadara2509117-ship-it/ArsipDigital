<?php
// Dipanggil di halaman yang wajib login (katalog dan detail).
// Boleh masuk: pengguna yang sudah login ATAU admin yang sudah login.
require_once __DIR__ . '/config/koneksi.php';

// Akun pengguna yang sudah dihapus tidak boleh lagi memakai sesi lamanya
if (adalah_pengguna()) {
    $cek = $pdo->prepare('SELECT COUNT(*) FROM pengguna WHERE id = ?');
    $cek->execute([(int) $_SESSION['pengguna_id']]);
    if ((int) $cek->fetchColumn() === 0) {
        unset($_SESSION['pengguna_id'], $_SESSION['pengguna_nama']);
    }
}

if (!adalah_pengguna() && !adalah_admin()) {
    $_SESSION['tujuan'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php?pesan=wajib');
    exit;
}
