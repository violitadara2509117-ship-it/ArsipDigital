<?php
require_once __DIR__ . '/config/koneksi.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika admin sudah login, langsung ke halaman admin
if (!empty($_SESSION['admin_id'])) {
    header('Location: admin.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, email, password, nama FROM admin WHERE email = ?');
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id']   = $admin['id'];
        $_SESSION['admin_nama'] = $admin['nama'];
        header('Location: admin.php');
        exit;
    }
    $error = 'Email atau password salah.';
}

$judul_halaman = 'Login Admin | Arsip Digital Sejarah Kota Malang';
$menu_aktif    = '';
require_once __DIR__ . '/layout/header.php';
?>

    <main class="halaman-konten">
        <section class="kartu halaman-formulir">
            <p class="label-cokelat">KHUSUS ADMIN</p>
            <h1>Login Admin</h1>

            <?php if ($error !== ''): ?>
                <div class="pesan pesan-error"><?= e($error) ?></div>
            <?php endif; ?>

            <form class="form-arsip" action="admin_login.php" method="post">
                <div class="form-grup">
                    <label for="email">Email <span class="wajib">*</span></label>
                    <input type="email" id="email" name="email" maxlength="100"
                           value="<?= e($email) ?>" required>
                </div>
                <div class="form-grup">
                    <label for="password">Password <span class="wajib">*</span></label>
                    <input type="password" id="password" name="password" maxlength="72" required>
                </div>
                <div class="aksi-form">
                    <button type="submit" class="tombol tombol-cokelat">Masuk</button>
                    <a href="index.php" class="tombol tombol-garis">Kembali</a>
                </div>
            </form>
        </section>
    </main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>