<?php
require_once __DIR__ . '/config/koneksi.php';

// Halaman ini hanya menerima data dari formulir (metode POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formulir.php');
    exit;
}

// 1. Ambil dan bersihkan data
$nama      = trim($_POST['nama'] ?? '');
$email     = trim($_POST['email'] ?? '');
$password  = $_POST['password'] ?? '';
$konfirmasi = $_POST['konfirmasi'] ?? '';
$telepon   = trim($_POST['telepon'] ?? '');
$tanggal   = trim($_POST['tanggal'] ?? '');
$keperluan = trim($_POST['keperluan'] ?? '');
$pesan     = trim($_POST['pesan'] ?? '');

$pilihan_keperluan = ['Penelitian', 'Pembelajaran', 'Referensi pribadi', 'Lainnya'];

// 2. Validasi di sisi server
$error = [];

if ($nama === '') {
    $error[] = 'Nama lengkap wajib diisi.';
} elseif (mb_strlen($nama) > 100) {
    $error[] = 'Nama lengkap maksimal 100 karakter.';
}

if ($email === '') {
    $error[] = 'Email wajib diisi.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
    $error[] = 'Format email tidak valid.';
}

if ($password === '') {
    $error[] = 'Password wajib diisi.';
} elseif (strlen($password) < 6) {
    $error[] = 'Password minimal 6 karakter.';
} elseif (strlen($password) > 72) {
    $error[] = 'Password maksimal 72 karakter.';
} elseif ($password !== $konfirmasi) {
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

// Email harus unik karena dipakai untuk login
if (count($error) === 0) {
    $cek = $pdo->prepare('SELECT COUNT(*) FROM pendaftar WHERE email = ?');
    $cek->execute([$email]);
    if ($cek->fetchColumn() > 0) {
        $error[] = 'Email ini sudah terdaftar. Silakan masuk atau gunakan email lain.';
    }
}

// 3. Jika valid, simpan ke database (prepared statement)
$berhasil = false;
if (count($error) === 0) {
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        'INSERT INTO pendaftar (nama, email, password, telepon, tanggal, keperluan, pesan)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $nama,
        $email,
        $hash,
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
                <div class="pesan pesan-sukses">Akun Anda sudah dibuat. Silakan masuk untuk membuka koleksi.</div>

                <table class="tabel-hasil">
                    <tr><th>Nama lengkap</th><td><?= e($nama) ?></td></tr>
                    <tr><th>Email</th><td><?= e($email) ?></td></tr>
                    <tr><th>Nomor telepon</th><td><?= $telepon !== '' ? e($telepon) : '-' ?></td></tr>
                    <tr><th>Tanggal pendaftaran</th><td><?= e($tgl->format('d/m/Y')) ?></td></tr>
                    <tr><th>Keperluan akses</th><td><?= e($keperluan) ?></td></tr>
                    <tr><th>Keterangan tambahan</th><td><?= $pesan !== '' ? nl2br(e($pesan)) : '-' ?></td></tr>
                </table>

                <div class="navigasi-detail">
                    <a href="index.php" class="tombol tombol-garis">← Kembali ke Beranda</a>
                    <a href="login.php" class="tombol tombol-cokelat">Masuk ke Koleksi →</a>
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
                    <a href="javascript:history.back()" class="tombol tombol-cokelat">← Kembali ke Formulir</a>
                </div>
            <?php endif; ?>
        </section>
    </main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>