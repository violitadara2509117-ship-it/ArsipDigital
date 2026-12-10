<?php
require_once __DIR__ . '/config/koneksi.php';

if (adalah_admin()) {
    header('Location: admin.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, nama, password FROM admin WHERE username = ?');
    $stmt->execute([$email]);
    $a = $stmt->fetch();

    if ($a && password_verify($password, $a['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id']   = $a['id'];
        $_SESSION['admin_nama'] = $a['nama'];
        header('Location: admin.php');
        exit;
    }
    $error = 'Username atau password salah.';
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
                    <label for="username">Username <span class="wajib">*</span></label>
                    <input type="text" id="username" name="username" maxlength="50" value="<?= e($email) ?>" required>
                </div>
                <div class="form-grup">
                    <label for="password">Password <span class="wajib">*</span></label>
                    <input type="password" id="password" name="password" maxlength="72" required>
                </div>
                <div class="aksi-form">
                    <button type="submit" class="tombol tombol-cokelat">Masuk</button>
                    <a href="login.php" class="tombol tombol-garis">Login pengguna</a>
                </div>
            </form>
        </section>
    </main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
