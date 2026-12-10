<?php
require_once __DIR__ . '/config/koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Sudah login? Langsung ke katalog
if (!empty($_SESSION['admin_id']) || !empty($_SESSION['login'])) {
    header('Location: katalog.php');
    exit;
}

function cocok_password(string $input, string $tersimpan): bool
{
    // Password berupa hash (bcrypt)
    if (strlen($tersimpan) >= 59 && str_starts_with($tersimpan, '$2')) {
        return password_verify($input, $tersimpan);
    }
    // Password berupa teks biasa (seperti di tabel pendaftar)
    return hash_equals($tersimpan, $input);
}

$error = '';
$masuk = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $masuk    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($masuk === '' || $password === '') {
        $error = 'Email dan password wajib diisi.';
    } else {
        // 1) Coba sebagai ADMIN (username)
        $stmt = $pdo->prepare('SELECT id, username, password, nama FROM admin WHERE username = ?');
        $stmt->execute([$masuk]);
        $admin = $stmt->fetch();

        if ($admin && cocok_password($password, (string)$admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_nama'] = $admin['nama'];
            header('Location: katalog.php');
            exit;
        }

        // 2) Coba sebagai PENGGUNA (email di tabel pendaftar)
        $stmt = $pdo->prepare('SELECT id, nama, email, password FROM pendaftar WHERE email = ?');
        $stmt->execute([$masuk]);
        $user = $stmt->fetch();

        if ($user && cocok_password($password, (string)$user['password'])) {
            session_regenerate_id(true);
            $_SESSION['login']         = true;
            $_SESSION['pengguna_id']   = $user['id'];
            $_SESSION['pengguna_nama'] = $user['nama'];
            $_SESSION['pengguna_email'] = $user['email'];
            header('Location: katalog.php');
            exit;
        }

        $error = 'Email/username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Arsip Digital Sejarah Kota Malang</title>
    <style>
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
               background: #f3efe7; font-family: Arial, Helvetica, sans-serif; }
        .box { background: #fff; width: 100%; max-width: 380px; padding: 32px; border-radius: 12px;
               box-shadow: 0 8px 30px rgba(0,0,0,.08); box-sizing: border-box; }
        h1 { margin: 0 0 6px; font-size: 24px; color: #2b2b2b; }
        .sub { margin: 0 0 20px; color: #666; }
        label { display: block; font-weight: 700; margin: 14px 0 6px; font-size: 14px; }
        input { width: 100%; padding: 12px; border: 1px solid #bbb; border-radius: 8px;
                font-size: 15px; box-sizing: border-box; }
        button { width: 100%; margin-top: 20px; padding: 12px; border: 0; border-radius: 8px;
                 background: #8b2f2f; color: #fff; font-size: 16px; font-weight: 700; cursor: pointer; }
        .err { background: #fdeaea; color: #8b1f1f; padding: 10px 14px; border-radius: 8px; margin-bottom: 8px; }
        .link { text-align: center; margin-top: 16px; font-size: 14px; }
        .link a { color: #1a0dab; text-decoration: none; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Masuk ke Koleksi</h1>
        <p class="sub">Arsip Digital Sejarah Kota Malang</p>

        <?php if ($error): ?>
            <div class="err"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="post" action="login.php">
            <label for="email">Email atau username</label>
            <input type="text" id="email" name="email" value="<?= htmlspecialchars($masuk, ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Masuk</button>
        </form>

        <p class="link"><a href="formulir.php">Belum punya akun? Daftar</a></p>
        <p class="link"><a href="index.php">← Kembali ke beranda</a></p>
    </div>
</body>
</html>