<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config/koneksi.php';

// Pencarian (opsional): ?q=kata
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

$judul_halaman = 'Katalog Koleksi | Arsip Digital Sejarah Kota Malang';
$menu_aktif    = 'katalog';
require_once __DIR__ . '/layout/header.php';
?>

    <main class="halaman-konten">
        <section class="kartu halaman-katalog">
            <p class="label-cokelat">PUSAT INFORMASI SEJARAH</p>
            <h1>Katalog Koleksi Arsip</h1>
            <p>Pilih salah satu koleksi di bawah ini untuk melihat metadata lengkapnya.</p>

            <form class="form-cari" method="get" action="katalog.php">
                <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari judul atau jenis koleksi..." maxlength="100">
                <button type="submit" class="tombol tombol-cokelat">Cari</button>
                <?php if ($q !== ''): ?>
                    <a href="katalog.php" class="tombol tombol-garis">Reset</a>
                <?php endif; ?>
            </form>

            <?php if ($q !== ''): ?>
                <p class="hasil-cari">
                    Ditemukan <?= count($daftar) ?> koleksi untuk "<?= e($q) ?>".
                </p>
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
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="navigasi-detail">
                <a href="index.php" class="tombol tombol-garis">← Kembali ke Beranda</a>
                <a href="detail.php?id=1" class="tombol tombol-cokelat">Mulai dari Koleksi 01 →</a>
            </div>
        </section>
    </main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
