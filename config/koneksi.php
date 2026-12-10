<?php
// Koneksi database. Pengaturan bawaan XAMPP: user "root" tanpa password.
$db_host = 'localhost';
$db_nama = 'arsip_malang';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_nama;charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL di XAMPP sudah menyala dan '
       . 'database "arsip_malang" sudah diimpor lewat phpMyAdmin.');
}

// Mengamankan teks sebelum ditampilkan di HTML (mencegah XSS)
if (!function_exists('e')) {
    function e($teks)
    {
        return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
    }
}

// Alamat file gambar (nama file yang mengandung spasi dikodekan otomatis)
if (!function_exists('url_gambar')) {
    function url_gambar($nama)
    {
        return 'gambar/' . rawurlencode($nama);
    }
}

// Nomor koleksi 2 digit: 1 menjadi "01"
if (!function_exists('nomor2')) {
    function nomor2($id)
    {
        return str_pad((string) $id, 2, '0', STR_PAD_LEFT);
    }
}