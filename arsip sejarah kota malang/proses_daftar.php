<?php
require_once __DIR__ . '/config/koneksi.php';

// Halaman ini hanya menerima data dari formulir (metode POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formulir.php');
    exit;
}

$nama      = trim($_POST['nama'] ?? '');
$email     = trim($_POST['email'] ?? '');
$password  = $_POST['password'] ?? '';
$konfirmasi = $_POST['konfirmasi'] ?? '';
$telepon   = trim($_POST['telepon'] ?? '');
$tanggal   = trim($_POST['tanggal'] ?? '');
$keperluan = trim($_POST['keperluan'] ?? '');
$pesan     = trim($_POST['pesan'] ?? '');

$pilihan_keperluan = ['Penelitian', 'Pembelajaran', 'Referensi pribadi', 'Lainnya'];
$error = [];

if ($nama === '' || mb_strlen($nama) > 100) {
    $error[] = 'Nama lengkap wajib diisi (maksimal 100 karakter).';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
    $error[] = 'Format email tidak valid.';
}
if (strlen($password) < 6 || strlen($password) > 72) {
    $error[] = 'Password harus 6 sampai 72 karakter.';
}
if ($password !== $konfirmasi) {
    $error[] = 'Ulangi password tidak sama dengan password.';
}
if ($telepon !== '' && !preg_match('/^[0-9+\-\s()]{6,20}$/', $telepon)) {
    $error[] = 'Nomor telepon hanya boleh berisi angka, spasi, +, -, dan tanda kurung (6 sampai 20 karakter).';
}
$tgl = DateTime::createFromFormat('Y-m-d', $tanggal);
if (!$tgl || $tgl->format('Y-m-d') !== $tanggal) {
    $error[] = 'Tanggal pendaftaran tidak valid.';
}
if (!in_array($keperluan, $pilihan_keperluan, true)) {
    $error[] = 'Keperluan akses wajib dipilih dari daftar.';
}
if (mb_strlen($pesan) > 500) {
    $error[] = 'Keterangan tambahan maksimal 500 karakter.';
}

// Email tidak boleh kembar
if (count($error) === 0) {
    $cek = $pdo->prepare('SELECT COUNT(*) FROM pengguna WHERE email = ?');
    $cek->execute([$email]);
    if ((int) $cek->fetchColumn() > 0) {
        $error[] = 'Email sudah terdaftar. Silakan masuk atau pakai email lain.';
    }
}

$berhasil = false;
if (count($error) === 0) {
    $stmt = $pdo->prepare(
        'INSERT INTO pengguna (nama, email, password, telepon, tanggal, keperluan, pesan)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $nama,
        $email,
        password_hash($password, PASSWORD_DEFAULT),
        $telepon !== '' ? $telepon : null,
        $tanggal,
        $keperluan,
        $pesan !== '' ? $pesan : null,
    ]);
    $berhasil = true;
}

$judul_halaman = 'Hasil Pendaftaran | Arsip Digital Sejarah Kota Malang';
$menu_aktif    = 'daftar';
require_once __DIR__ . '/layout/header.php';
?>

    <main class="halaman-konten">
        <section class="kartu halaman-formulir">
            <p class="label-cokelat">HASIL PENDAFTARAN</p>

            <?php if ($berhasil): ?>
                <h1>Pendaftaran berhasil</h1>
                <div class="pesan pesan-sukses">Akun Anda sudah dibuat. Silakan masuk dengan email dan password tadi.</div>
                <div class="navigasi-detail">
                    <a href="index.php" class="tombol tombol-garis">← Beranda</a>
                    <a href="login.php" class="tombol tombol-cokelat">Masuk →</a>
                </div>
            <?php else: ?>
                <h1>Data belum valid</h1>
                <div class="pesan pesan-error">
                    Mohon perbaiki hal berikut:
                    <ul>
                        <?php foreach ($error as $pesan_error): ?>
                            <li><?= e($pesan_error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="navigasi-detail">
                    <a href="formulir.php" class="tombol tombol-cokelat">← Kembali ke Formulir</a>
                </div>
            <?php endif; ?>
        </section>
    </main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
