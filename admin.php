<?php
require_once __DIR__ . '/config/koneksi.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Hanya admin yang boleh masuk
if (empty($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// Token pengaman untuk tombol hapus
if (empty($_SESSION['admin_token'])) {
    $_SESSION['admin_token'] = bin2hex(random_bytes(16));
}

$pesan = '';

// Hapus pendaftar (hanya lewat POST dengan token yang benar)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
    if (hash_equals($_SESSION['admin_token'], $_POST['token'] ?? '')) {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM pendaftar WHERE id = ?');
        $stmt->execute([$id]);
        $pesan = $stmt->rowCount() > 0 ? 'Data pendaftar berhasil dihapus.' : 'Data tidak ditemukan.';
    } else {
        $pesan = 'Permintaan tidak valid.';
    }
}

$daftar = $pdo->query(
    'SELECT id, nama, email, telepon, tanggal, keperluan, pesan
     FROM pendaftar ORDER BY id DESC'
)->fetchAll();
$jumlah_koleksi = (int) $pdo->query('SELECT COUNT(*) FROM koleksi')->fetchColumn();

$judul_halaman = 'Halaman Admin | Arsip Digital Sejarah Kota Malang';
$menu_aktif    = '';
require_once __DIR__ . '/layout/header.php';
?>

    <main class="halaman-konten">
        <section class="kartu">
            <p class="label-cokelat">PANEL ADMIN</p>
            <h1>Halo, <?= e($_SESSION['admin_nama'] ?? 'Admin') ?></h1>
            <p>Total koleksi: <strong><?= $jumlah_koleksi ?></strong> &nbsp;|&nbsp;
               Total pendaftar: <strong><?= count($daftar) ?></strong></p>

            <?php if ($pesan !== ''): ?>
                <div class="pesan pesan-sukses"><?= e($pesan) ?></div>
            <?php endif; ?>

            <h2>Data Pendaftar</h2>
            <?php if (count($daftar) === 0): ?>
                <div class="pesan pesan-error">Belum ada pendaftar.</div>
            <?php else: ?>
            <div class="tabel-gulir">
                <table class="tabel-hasil">
                    <tr>
                        <th>No</th><th>Nama</th><th>Email</th><th>Telepon</th>
                        <th>Tanggal</th><th>Keperluan</th><th>Keterangan</th><th>Aksi</th>
                    </tr>
                    <?php foreach ($daftar as $no => $p): ?>
                    <tr>
                        <td><?= $no + 1 ?></td>
                        <td><?= e($p['nama']) ?></td>
                        <td><?= e($p['email']) ?></td>
                        <td><?= $p['telepon'] !== null ? e($p['telepon']) : '-' ?></td>
                        <td><?= e(date('d/m/Y', strtotime($p['tanggal']))) ?></td>
                        <td><?= e($p['keperluan']) ?></td>
                        <td><?= $p['pesan'] !== null ? e($p['pesan']) : '-' ?></td>
                        <td>
                            <form action="admin.php" method="post"
                                  onsubmit="return confirm('Hapus data pendaftar ini?');">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                <input type="hidden" name="token" value="<?= e($_SESSION['admin_token']) ?>">
                                <button type="submit" class="tombol tombol-garis">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
            <?php endif; ?>

            <div class="navigasi-detail">
                <a href="index.php" class="tombol tombol-garis">← Ke Beranda</a>
                <a href="admin_logout.php" class="tombol tombol-cokelat">Keluar</a>
            </div>
        </section>
    </main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
