<?php
require_once __DIR__ . '/auth.php';   // wajib login (pengguna atau admin)

// Pencarian: ?q=kata
$q = trim($_GET['q'] ?? '');

if ($q !== '') {
    $kunci = '%' . addcslashes($q, '%_\\') . '%';
    $stmt  = $pdo->prepare(
        'SELECT id, judul, jenis, ringkasan, gambar FROM koleksi
         WHERE judul LIKE ? OR ringkasan LIKE ? OR jenis LIKE ?
         ORDER BY id'
    );
    $stmt->execute([$kunci, $kunci, $kunci]);
} else {
    $stmt = $pdo->query('SELECT id, judul, jenis, ringkasan, gambar FROM koleksi ORDER BY id');
}
$daftar = $stmt->fetchAll();

$pesan = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$judul_halaman = 'Katalog Koleksi | Arsip Digital Sejarah Kota Malang';
$menu_aktif    = 'katalog';
require_once __DIR__ . '/layout/header.php';
?>

    <main class="halaman-konten">
        <section class="kartu halaman-katalog">
            <p class="label-cokelat">PUSAT INFORMASI SEJARAH</p>
            <h1>Katalog Koleksi Arsip</h1>
            <p>Pilih salah satu koleksi di bawah ini untuk melihat metadata lengkapnya.</p>

            <?php if ($pesan !== ''): ?>
                <div class="pesan pesan-sukses"><?= e($pesan) ?></div>
            <?php endif; ?>

            <form class="form-cari" method="get" action="katalog.php">
                <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari judul atau jenis koleksi..." maxlength="100">
                <button type="submit" class="tombol tombol-cokelat">Cari</button>
                <?php if ($q !== ''): ?>
                    <a href="katalog.php" class="tombol tombol-garis">Reset</a>
                <?php endif; ?>
            </form>

            <?php if (adalah_admin()): ?>
                <div class="kotak-admin">
                    <strong>Mode admin.</strong> Anda bisa menambah, mengubah, dan menghapus koleksi.
                    <div class="hanya-admin">
                        <a href="admin_tambah.php" class="tombol tombol-cokelat tombol-kecil">+ Tambah Koleksi</a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($q !== ''): ?>
                <p class="hasil-cari">Ditemukan <?= count($daftar) ?> koleksi untuk "<?= e($q) ?>".</p>
            <?php endif; ?>

            <?php if (count($daftar) === 0): ?>
                <div class="pesan pesan-error">Tidak ada koleksi yang cocok dengan pencarian Anda.</div>
            <?php else: ?>
            <div class="katalog-grid">
                <?php foreach ($daftar as $k): ?>
                <article class="item-koleksi katalog-foto">
                    <div class="foto-kartu"><img src="<?= e(url_gambar($k['gambar'])) ?>" alt="<?= e($k['judul']) ?>" onerror="this.style.display='none'; this.parentNode.classList.add('kosong')"></div>
                    <div class="isi-kartu">
                        <span class="nomor-bagian">KOLEKSI <?= nomor2($k['id']) ?></span>
                        <h2><?= e($k['judul']) ?></h2>
                        <p><?= e($k['ringkasan']) ?></p>
                        <span class="tag-koleksi"><?= e($k['jenis']) ?></span>
                        <a href="detail.php?id=<?= (int) $k['id'] ?>" class="tombol tombol-cokelat">Lihat Metadata →</a>

                        <?php if (adalah_admin()): ?>
                        <div class="baris-aksi hanya-admin">
                            <a href="ubah_koleksi.php?id=<?= (int) $k['id'] ?>" class="tombol tombol-garis tombol-kecil">Ubah</a>
                            <form action="admin_koleksi.php" method="post"
                                  onsubmit="return confirm('Hapus koleksi ini? Tindakan tidak bisa dibatalkan.');">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= (int) $k['id'] ?>">
                                <input type="hidden" name="kembali" value="katalog.php">
                                <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">
                                <button type="submit" class="tombol tombol-merah tombol-kecil">Hapus</button>
                            </form>
                        </div>
                        <?php endif; ?>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="navigasi-detail">
                <a href="index.php" class="tombol tombol-garis">← Kembali ke Beranda</a>
            </div>
        </section>
    </main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
