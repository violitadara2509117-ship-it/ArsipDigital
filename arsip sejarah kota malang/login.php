<?php
require_once __DIR__ . '/config/koneksi.php';

// Sudah login: langsung ke katalog
if (adalah_pengguna() || adalah_admin()) {
    header('Location: katalog.php');
    exit;
}

$error = '';
$email = '';
$info  = ($_GET['pesan'] ?? '') === 'wajib' ? 'Silakan masuk dulu untuk membuka katalog.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $akun     = trim($_POST['akun'] ?? '');     // username admin ATAU email pengguna
    $password = $_POST['password'] ?? '';
    $email    = $akun;

    // 1) Cek sebagai admin (username)
    $stmt = $pdo->prepare('SELECT id, nama, password FROM admin WHERE username = ?');
    $stmt->execute([$akun]);
    $a = $stmt->fetch();

    // 2) Jika bukan admin, cek sebagai pengguna (email)
    $stmt = $pdo->prepare('SELECT id, nama, password FROM pengguna WHERE email = ?');
    $stmt->execute([$akun]);
    $u = $stmt->fetch();

    $tujuan = $_SESSION['tujuan'] ?? '';
    if ($tujuan === '' || $tujuan[0] !== '/' || strpos($tujuan, '//') !== false) {
        $tujuan = '';
    }

    if ($a && password_verify($password, $a['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id']   = $a['id'];
        $_SESSION['admin_nama'] = $a['nama'];
        header('Location: ' . ($tujuan !== '' ? $tujuan : 'katalog.php'));
        exit;
    }
    if ($u && password_verify($password, $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['pengguna_id']   = $u['id'];
        $_SESSION['pengguna_nama'] = $u['nama'];
        header('Location: ' . ($tujuan !== '' ? $tujuan : 'katalog.php'));
        exit;
    }
    $error = 'Username/email atau password salah.';
}

$judul_halaman = 'Masuk | Arsip Digital Sejarah Kota Malang';
$menu_aktif    = 'login';
require_once __DIR__ . '/layout/header.php';
?>

    <main class="halaman-konten">
        <section class="kartu halaman-formulir">
            <p class="label-cokelat">PENGGUNA DAN ADMIN</p>
            <h1>Masuk</h1>

            <?php if ($info !== ''): ?>
                <div class="pesan pesan-error"><?= e($info) ?></div>
            <?php endif; ?>
            <?php if ($error !== ''): ?>
                <div class="pesan pesan-error"><?= e($error) ?></div>
            <?php endif; ?>

            <form class="form-arsip" action="login.php" method="post">
                <div class="form-grup">
                    <label for="akun">Email atau username <span class="wajib">*</span></label>
                    <input type="text" id="akun" name="akun" maxlength="100" value="<?= e($email) ?>" required>
                </div>
                <div class="form-grup">
                    <label for="password">Password <span class="wajib">*</span></label>
                    <input type="password" id="password" name="password" maxlength="72" required>
                </div>
                <div class="aksi-form">
                    <button type="submit" class="tombol tombol-cokelat">Masuk</button>
                    <a href="index.php" class="tombol tombol-garis">Kembali</a>
                </div>
                <p class="tautan-bawah">Belum punya akun? <a href="formulir.php">Daftar di sini</a></p>
            </form>
        </section>
    </main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
