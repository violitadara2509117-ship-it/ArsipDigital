<?php
require_once __DIR__ . '/config/koneksi.php';

// Hanya pengguna yang sudah login
if (!adalah_pengguna()) {
    header('Location: login.php');
    exit;
}
$id = (int) $_SESSION['pengguna_id'];

$stmt = $pdo->prepare('SELECT * FROM pengguna WHERE id = ?');
$stmt->execute([$id]);
$u = $stmt->fetch();
if (!$u) {            // akun sudah dihapus
    header('Location: logout.php');
    exit;
}

$pilihan_keperluan = ['Penelitian', 'Pembelajaran', 'Referensi pribadi', 'Lainnya'];
$error = [];
$sukses = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['token'] ?? '')) {
        $error[] = 'Sesi tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif (($_POST['aksi'] ?? '') === 'hapus_akun') {
        // ---------- HAPUS AKUN ----------
        $pdo->prepare('DELETE FROM pengguna WHERE id = ?')->execute([$id]);
        header('Location: logout.php');
        exit;
    } else {
        // ---------- UBAH PROFIL ----------
        $nama      = trim($_POST['nama'] ?? '');
        $telepon   = trim($_POST['telepon'] ?? '');
        $keperluan = trim($_POST['keperluan'] ?? '');
        $pesan     = trim($_POST['pesan'] ?? '');
        $baru      = $_POST['password_baru'] ?? '';
        $konfirmasi = $_POST['konfirmasi'] ?? '';

        if ($nama === '' || mb_strlen($nama) > 100) $error[] = 'Nama lengkap wajib diisi (maksimal 100 karakter).';
        if ($telepon !== '' && !preg_match('/^[0-9+\-\s()]{6,20}$/', $telepon)) $error[] = 'Nomor telepon tidak valid.';
        if (!in_array($keperluan, $pilihan_keperluan, true)) $error[] = 'Keperluan akses wajib dipilih.';
        if (mb_strlen($pesan) > 500) $error[] = 'Keterangan tambahan maksimal 500 karakter.';
        if ($baru !== '') {
            if (strlen($baru) < 6 || strlen($baru) > 72) $error[] = 'Password baru harus 6 sampai 72 karakter.';
            if ($baru !== $konfirmasi) $error[] = 'Ulangi password baru tidak sama.';
        }

        if (count($error) === 0) {
            $pdo->prepare('UPDATE pengguna SET nama = ?, telepon = ?, keperluan = ?, pesan = ? WHERE id = ?')
                ->execute([$nama, $telepon !== '' ? $telepon : null, $keperluan, $pesan !== '' ? $pesan : null, $id]);
            if ($baru !== '') {
                $pdo->prepare('UPDATE pengguna SET password = ? WHERE id = ?')
                    ->execute([password_hash($baru, PASSWORD_DEFAULT), $id]);
            }
            $_SESSION['pengguna_nama'] = $nama;
            $sukses = 'Profil berhasil diperbarui.';
            $stmt->execute([$id]);
            $u = $stmt->fetch();
        } else {
            $u['nama'] = $nama; $u['telepon'] = $telepon; $u['keperluan'] = $keperluan; $u['pesan'] = $pesan;
        }
    }
}

$judul_halaman = 'Profil Saya | Arsip Digital Sejarah Kota Malang';
$menu_aktif    = 'profil';
require_once __DIR__ . '/layout/header.php';
?>

    <main class="halaman-konten">
        <section class="kartu halaman-formulir">
            <p class="label-cokelat">AKUN SAYA</p>
            <h1>Profil</h1>
            <p>Email: <strong><?= e($u['email']) ?></strong> (tidak dapat diubah)</p>

            <?php if ($sukses !== ''): ?>
                <div class="pesan pesan-sukses"><?= e($sukses) ?></div>
            <?php endif; ?>
            <?php if (count($error) > 0): ?>
                <div class="pesan pesan-error">
                    Mohon perbaiki hal berikut:
                    <ul><?php foreach ($error as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>

            <form class="form-arsip" action="profil.php" method="post">
                <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">

                <div class="form-baris">
                    <div class="form-grup">
                        <label for="nama">Nama lengkap <span class="wajib">*</span></label>
                        <input type="text" id="nama" name="nama" maxlength="100" value="<?= e($u['nama']) ?>" required>
                    </div>
                    <div class="form-grup">
                        <label for="telepon">Nomor telepon</label>
                        <input type="tel" id="telepon" name="telepon" maxlength="20" value="<?= e($u['telepon'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-grup">
                    <label for="keperluan">Keperluan akses <span class="wajib">*</span></label>
                    <select id="keperluan" name="keperluan" required>
                        <?php foreach ($pilihan_keperluan as $p): ?>
                            <option<?= $u['keperluan'] === $p ? ' selected' : '' ?>><?= e($p) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-grup">
                    <label for="pesan">Keterangan tambahan</label>
                    <textarea id="pesan" name="pesan" rows="3" maxlength="500"><?= e($u['pesan'] ?? '') ?></textarea>
                </div>

                <div class="form-baris">
                    <div class="form-grup">
                        <label for="password_baru">Password baru (kosongkan jika tidak diganti)</label>
                        <input type="password" id="password_baru" name="password_baru" maxlength="72">
                    </div>
                    <div class="form-grup">
                        <label for="konfirmasi">Ulangi password baru</label>
                        <input type="password" id="konfirmasi" name="konfirmasi" maxlength="72">
                    </div>
                </div>

                <div class="aksi-form">
                    <button type="submit" class="tombol tombol-cokelat">Simpan Perubahan</button>
                    <a href="katalog.php" class="tombol tombol-garis">Ke Katalog</a>
                </div>
            </form>

            <h2>Hapus Akun</h2>
            <p>Akun yang dihapus tidak dapat dikembalikan.</p>
            <form action="profil.php" method="post"
                  onsubmit="return confirm('Yakin hapus akun Anda? Tindakan ini tidak bisa dibatalkan.');">
                <input type="hidden" name="aksi" value="hapus_akun">
                <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">
                <button type="submit" class="tombol tombol-merah">Hapus Akun Saya</button>
            </form>
        </section>
    </main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
