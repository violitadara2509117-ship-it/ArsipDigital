<?php
require_once __DIR__ . '/auth.php';   // wajib login (pengguna atau admin)

// Ambil id dari alamat (?id=1). Jika bukan angka, dianggap tidak valid.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$k = false;
if ($id !== false && $id !== null) {
    $stmt = $pdo->prepare('SELECT * FROM koleksi WHERE id = ?');
    $stmt->execute([$id]);
    $k = $stmt->fetch();
}

$menu_aktif = 'katalog';

// Koleksi tidak ditemukan -> tampilkan pesan
if (!$k) {
    http_response_code(404);
    $judul_halaman = 'Koleksi Tidak Ditemukan | Arsip Digital Sejarah Kota Malang';
    require_once __DIR__ . '/layout/header.php';
    ?>
    <main class="halaman-konten">
        <article class="kartu">
            <p class="label-cokelat">KOLEKSI TIDAK DITEMUKAN</p>
            <h1>Koleksi tidak tersedia</h1>
            <p>Koleksi yang Anda cari tidak ada di database.</p>
            <div class="navigasi-detail">
                <a href="katalog.php" class="tombol tombol-cokelat">← Kembali ke Katalog</a>
            </div>
        </article>
    </main>
    <?php
    require_once __DIR__ . '/layout/footer.php';
    exit;
}

// Koleksi berikutnya (kembali ke yang pertama jika sudah di akhir)
$stmt = $pdo->prepare('SELECT id FROM koleksi WHERE id > ? ORDER BY id LIMIT 1');
$stmt->execute([$k['id']]);
$berikutnya = $stmt->fetchColumn();
if ($berikutnya === false) {
    $berikutnya = $pdo->query('SELECT MIN(id) FROM koleksi')->fetchColumn();
}

$judul_halaman = $k['judul'] . ' | Arsip Digital Sejarah Kota Malang';
require_once __DIR__ . '/layout/header.php';
?>

    <main class="halaman-konten">
        <article class="kartu detail-arsip">
            <p class="breadcrumb">
                <a href="index.php">Beranda</a> ›
                <a href="katalog.php">Katalog</a> ›
                <span><?= e($k['judul']) ?></span>
            </p>

            <p class="label-cokelat">KOLEKSI <?= nomor2($k['id']) ?></p>
            <h1><?= e($k['judul']) ?></h1>

            <div class="detail-layout">
                <div class="gambar-detail">
                    <img src="<?= e(url_gambar($k['gambar'])) ?>" alt="<?= e($k['judul']) ?>"
                         onerror="this.parentNode.classList.add('gambar-kosong'); this.parentNode.textContent='Gambar belum tersedia';">
                </div>

                <div class="metadata">
                    <h2>Metadata Arsip</h2>
                    <table class="tabel-metadata">
                        <tr><th>Judul koleksi</th><td><?= e($k['judul']) ?></td></tr>
                        <tr><th>Jenis arsip</th><td><?= e($k['jenis']) ?></td></tr>
                        <tr><th>Lokasi</th><td><?= e($k['lokasi']) ?></td></tr>
                        <tr><th>Sumber koleksi</th><td><?= e($k['sumber']) ?></td></tr>
                        <tr><th>Nomor inventaris</th><td><?= e($k['nomor_inventaris']) ?></td></tr>
                    </table>
                </div>
            </div>

            <section class="deskripsi-arsip">
                <h2>Deskripsi Koleksi</h2>
                <p><?= e($k['deskripsi']) ?></p>
            </section>

            <div class="navigasi-detail">
                <a href="katalog.php" class="tombol tombol-garis">← Kembali ke Katalog</a>
                <a href="index.php" class="tombol tombol-garis">⌂ Beranda</a>
                <a href="detail.php?id=<?= (int) $berikutnya ?>" class="tombol tombol-cokelat">Koleksi Berikutnya →</a>
            </div>

            <?php if (adalah_admin()): ?>
            <div class="kotak-admin">
                <strong>Mode admin.</strong>
                <a href="ubah_koleksi.php?id=<?= (int) $k['id'] ?>" class="tombol tombol-garis tombol-kecil">Ubah koleksi ini</a>
            </div>
            <?php endif; ?>
        </article>
    </main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
