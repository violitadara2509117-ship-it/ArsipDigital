<?php
// Koneksi database. Pengaturan bawaan XAMPP: user "root" tanpa password.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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

// Mengamankan teks sebelum ditampilkan di HTML
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Alamat file gambar (nama file dengan spasi dikodekan otomatis)
function url_gambar($nama)
{
    return 'gambar/' . rawurlencode($nama);
}

// Nomor koleksi 2 digit: 1 menjadi "01"
function nomor2($id)
{
    return str_pad((string) $id, 2, '0', STR_PAD_LEFT);
}

// Status login
function adalah_admin()
{
    return !empty($_SESSION['admin_id']);
}

function adalah_pengguna()
{
    return !empty($_SESSION['pengguna_id']);
}

// Token pengaman untuk semua tombol yang mengubah data (hapus, simpan)
function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_valid($token)
{
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

// Hapus file foto hasil unggahan admin (nama berawalan "upload_") jika tidak dipakai koleksi lain.
// Foto bawaan proyek tidak pernah ikut terhapus.
function hapus_foto_jika_perlu(PDO $pdo, $nama)
{
    if (strpos($nama, 'upload_') !== 0) {
        return;
    }
    $cek = $pdo->prepare('SELECT COUNT(*) FROM koleksi WHERE gambar = ?');
    $cek->execute([$nama]);
    $path = dirname(__DIR__) . '/gambar/' . basename($nama);
    if ((int) $cek->fetchColumn() === 0 && is_file($path)) {
        unlink($path);
    }
}

// Simpan foto unggahan. Mengembalikan [nama_file, pesan_error].
function simpan_foto(array $f)
{
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if ($f['error'] !== UPLOAD_ERR_OK) {
        return [null, 'Foto gagal diunggah (kode ' . (int) $f['error'] . ').'];
    }
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        return [null, 'Foto harus berformat JPG, PNG, atau WEBP.'];
    }
    if ($f['size'] > 2 * 1024 * 1024) {
        return [null, 'Ukuran foto maksimal 2 MB.'];
    }
    if (@getimagesize($f['tmp_name']) === false) {
        return [null, 'File yang dipilih bukan gambar yang valid.'];
    }
    $folder = dirname(__DIR__) . '/gambar';
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }
    $nama = 'upload_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], $folder . '/' . $nama)) {
        return [null, 'Foto tidak dapat disimpan ke folder gambar.'];
    }
    return [$nama, null];
}
