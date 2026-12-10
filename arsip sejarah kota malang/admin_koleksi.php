<?php
require_once __DIR__ . '/auth_admin.php';

// Hapus koleksi (POST + token). Dipakai juga oleh tombol Hapus di katalog.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
    $kembali = ($_POST['kembali'] ?? '') === 'katalog.php' ? 'katalog.php' : 'admin_koleksi.php';

    if (csrf_valid($_POST['token'] ?? '')) {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('SELECT judul, gambar FROM koleksi WHERE id = ?');
        $stmt->execute([$id]);
        $k = $stmt->fetch();

        if ($k) {
            $pdo->prepare('DELETE FROM koleksi WHERE id = ?')->execute([$id]);
            hapus_foto_jika_perlu($pdo, $k['gambar']);
            $_SESSION['flash'] = 'Koleksi "' . $k['judul'] . '" berhasil dihapus.';
        } else {
            $_SESSION['flash'] = 'Koleksi tidak ditemukan.';
        }
    } else {
        $_SESSION['flash'] = 'Permintaan tidak valid.';
    }
    header('Location: ' . $kembali);
    exit;
}

$pesan = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$daftar = $pdo->query(
    'SELECT id, judul, jenis, gambar, nomor_inventaris FROM koleksi ORDER BY id'
)->fetchAll();

$judul_halaman = 'Kelola Koleksi | Arsip Digital Sejarah Kota Malang';
$menu_aktif    = 'admin';
require_once __DIR__ . '/layout/header.php';
?>

    <main class="halaman-konten">
        <section class="kartu">
            <p class="label-cokelat">PANEL ADMIN</p>
            <h1>Kelola Koleksi</h1>
            <p>Total <strong><?= count($daftar) ?></strong> koleksi.</p>

            <?php if ($pesan !== ''): ?>
                <div class="pesan pesan-sukses"><?= e($pesan) ?></div>
            <?php endif; ?>

            <div class="navigasi-detail">
                <a href="admin_tambah.php" class="tombol tombol-cokelat">+ Tambah Koleksi</a>
            </div>

            <?php if (count($daftar) === 0): ?>
                <div class="pesan pesan-error">Belum ada koleksi.</div>
            <?php else: ?>
            <div class="tabel-gulir">
                <table class="tabel-hasil">
                    <tr><th>No. Inventaris</th><th>Foto</th><th>Judul</th><th>Jenis</th><th>Aksi</th></tr>
                    <?php foreach ($daftar as $k): ?>
                    <tr>
                        <td><?= e($k['nomor_inventaris']) ?></td>
                        <td><img class="foto-mini" src="<?= e(url_gambar($k['gambar'])) ?>" alt=""></td>
                        <td><?= e($k['judul']) ?></td>
                        <td><?= e($k['jenis']) ?></td>
                        <td>
                            <div class="baris-aksi">
                                <a href="detail.php?id=<?= (int) $k['id'] ?>" class="tombol tombol-garis tombol-kecil">Lihat</a>
                                <a href="ubah_koleksi.php?id=<?= (int) $k['id'] ?>" class="tombol tombol-cokelat tombol-kecil">Ubah</a>
                                <form action="admin_koleksi.php" method="post"
                                      onsubmit="return confirm('Hapus koleksi ini? Tindakan tidak bisa dibatalkan.');">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id" value="<?= (int) $k['id'] ?>">
                                    <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">
                                    <button type="submit" class="tombol tombol-merah tombol-kecil">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
            <?php endif; ?>

            <div class="navigasi-detail">
                <a href="admin.php" class="tombol tombol-garis">← Panel Admin</a>
                <a href="logout.php" class="tombol tombol-cokelat">Keluar</a>
            </div>
        </section>
    </main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
