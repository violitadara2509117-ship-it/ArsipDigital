<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Diisi oleh halaman yang memanggil (nilai bawaan jika tidak diisi)
$judul_halaman = $judul_halaman ?? 'Arsip Digital Sejarah Kota Malang';
$menu_aktif    = $menu_aktif ?? '';
$kelas_html    = $kelas_html ?? '';

function kelas_menu($nama, $menu_aktif)
{
    return $nama === $menu_aktif ? ' class="aktif"' : '';
}
?>
<!DOCTYPE html>
<html lang="id"<?= $kelas_html !== '' ? ' class="' . e($kelas_html) . '"' : '' ?>>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul_halaman) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navigasi global -->
    <header class="header">
        <a href="index.php" class="brand">ARSIP DIGITAL</a>

        <nav class="navigasi">
            <a href="index.php"<?= kelas_menu('beranda', $menu_aktif) ?>>Beranda</a>
            <a href="index.php#tentang">Tentang</a>
            <a href="katalog.php"<?= kelas_menu('katalog', $menu_aktif) ?>>Katalog</a>
            <a href="formulir.php"<?= kelas_menu('daftar', $menu_aktif) ?>>Daftar</a>
            <a href="pendaftar.php"<?= kelas_menu('pendaftar', $menu_aktif) ?>>Pendaftar</a>
            <?php if (!empty($_SESSION['login'])): ?>
                <a href="logout.php">Keluar</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>