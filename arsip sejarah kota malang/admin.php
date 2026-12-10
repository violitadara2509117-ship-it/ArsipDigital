<?php
require_once __DIR__ . '/auth_admin.php';

// Hapus pengguna (POST + token)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus_pengguna') {
    if (csrf_valid($_POST['token'] ?? '')) {
        $stmt = $pdo->prepare('DELETE FROM pengguna WHERE id = ?');
        $stmt->execute([(int) ($_POST['id'] ?? 0)]);
        $_SESSION['flash'] = $stmt->rowCount() > 0 ? 'Pengguna berhasil dihapus.' : 'Pengguna tidak ditemukan.';
    } else {
        $_SESSION['flash'] = 'Permintaan tidak valid.';
    }
    header('Location: admin.php');
    exit;
}

$pesan = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$daftar = $pdo->query(
    'SELECT id, nama, email, telepon, tanggal, keperluan, pesan FROM pengguna ORDER BY id DESC'
)->fetchAll();
$jumlah_koleksi = (int) $pdo->query('SELECT COUNT(*) FROM koleksi')->fetchColumn();

$judul_halaman = 'Panel Admin | Arsip Digital Sejarah Kota Malang';
$menu_aktif    = 'admin';
require_once __DIR__ . '/layout/header.php';
?>

    <main class="halaman-konten">
        <section class="kartu">
            <p class="label-cokelat">PANEL ADMIN</p>
            <h1>Halo, <?= e($_SESSION['admin_nama'] ?? 'Admin') ?></h1>
            <p>Total koleksi: <strong><?= $jumlah_koleksi ?></strong> &nbsp;|&nbsp;
               Total pengguna: <strong><?= count($daftar) ?></strong></p>

            <div class="navigasi-detail">
                <a href="admin_koleksi.php" class="tombol tombol-cokelat">Kelola Koleksi</a>
                <a href="admin_tambah.php" class="tombol tombol-garis">+ Tambah Koleksi</a>
                <a href="katalog.php" class="tombol tombol-garis">Lihat Katalog</a>
            </div>

            <?php if ($pesan !== ''): ?>
                <div class="pesan pesan-sukses"><?= e($pesan) ?></div>
            <?php endif; ?>

            <h2>Data Pengguna</h2>
            <?php if (count($daftar) === 0): ?>
                <div class="pesan pesan-error">Belum ada pengguna terdaftar.</div>
            <?php else: ?>
            <div class="tabel-gulir">
                <table class="tabel-hasil">
                    <tr>
                        <th>No</th><th>Nama</th><th>Email</th><th>Telepon</th>
                        <th>Tanggal</th><th>Keperluan</th><th>Aksi</th>
                    </tr>
                    <?php foreach ($daftar as $no => $p): ?>
                    <tr>
                        <td><?= $no + 1 ?></td>
                        <td><?= e($p['nama']) ?></td>
                        <td><?= e($p['email']) ?></td>
                        <td><?= $p['telepon'] !== null ? e($p['telepon']) : '-' ?></td>
                        <td><?= e(date('d/m/Y', strtotime($p['tanggal']))) ?></td>
                        <td><?= e($p['keperluan']) ?></td>
                        <td>
                            <form action="admin.php" method="post"
                                  onsubmit="return confirm('Hapus pengguna ini?');">
                                <input type="hidden" name="aksi" value="hapus_pengguna">
                                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">
                                <button type="submit" class="tombol tombol-merah tombol-kecil">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
            <?php endif; ?>

            <div class="navigasi-detail">
                <a href="index.php" class="tombol tombol-garis">← Beranda</a>
                <a href="logout.php" class="tombol tombol-cokelat">Keluar</a>
            </div>
        </section>
    </main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
