<?php
// tambah_koleksi.php - formulir entri data koleksi (Tugas 13)
require_once __DIR__ . '/config/koneksi.php';   // fungsi e() untuk layout
include __DIR__ . '/service/database.php';      // $koneksi (mysqli)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Hanya admin yang sudah login
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$kolom = [
    'nomor_inventaris' => 'Nomor inventaris',
    'judul'            => 'Judul koleksi',
    'jenis'            => 'Kategori / jenis',
    'lokasi'           => 'Lokasi',
    'ringkasan'        => 'Ringkasan',
    'deskripsi'        => 'Deskripsi',
    'sumber'           => 'Sumber',
    'gambar'           => 'Nama file foto di folder gambar (boleh kosong)',
];
$isi = array_fill_keys(array_keys($kolom), '');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitasi: buang spasi tepi dan tag HTML
    foreach ($isi as $nama => $nilai) {
        $isi[$nama] = trim(strip_tags($_POST[$nama] ?? ''));
    }
    $isi['gambar'] = basename($isi['gambar']);

    foreach ($isi as $nama => $nilai) {
        if ($nilai === '' && $nama !== 'gambar') {
            $error = 'Semua kolom selain foto wajib diisi.';
        }
    }

    if ($error === '') {
        try {
            // INSERT dengan prepared statement (aman dari SQL injection)
            $stmt = mysqli_prepare($koneksi,
                'INSERT INTO koleksi (nomor_inventaris, judul, jenis, lokasi, ringkasan, deskripsi, sumber, gambar)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $data = array_values($isi);
            mysqli_stmt_bind_param($stmt, 'ssssssss', ...$data);

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['flash_katalog'] = 'Koleksi berhasil ditambahkan.';
                header('Location: katalog.php');
                exit;
            }
            $error = 'Data gagal disimpan: ' . mysqli_error($koneksi);
        } catch (mysqli_sql_exception $ex) {
            $error = 'Data gagal disimpan: ' . $ex->getMessage();
        }
    }
}

$judul_halaman = 'Tambah Koleksi | Arsip Digital Sejarah Kota Malang';
$menu_aktif    = 'katalog';
require_once __DIR__ . '/layout/header.php';
?>
<main class="halaman-konten">
    <section class="kartu halaman-formulir">
        <h1>Tambah Koleksi</h1>

        <?php if ($error !== ''): ?>
            <div class="pesan pesan-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="tambah_koleksi.php">
            <?php foreach ($kolom as $nama => $label): ?>
                <p>
                    <label for="<?= $nama ?>"><?= e($label) ?></label><br>
                    <?php if ($nama === 'ringkasan' || $nama === 'deskripsi'): ?>
                        <textarea id="<?= $nama ?>" name="<?= $nama ?>" rows="3" style="width:100%" required><?= e($isi[$nama]) ?></textarea>
                    <?php else: ?>
                        <input type="text" id="<?= $nama ?>" name="<?= $nama ?>" value="<?= e($isi[$nama]) ?>" style="width:100%" <?= $nama === 'gambar' ? '' : 'required' ?>>
                    <?php endif; ?>
                </p>
            <?php endforeach; ?>
            <button type="submit" class="tombol tombol-cokelat">Simpan Koleksi</button>
            <a href="katalog.php" class="tombol tombol-garis">Batal</a>
        </form>
    </section>
</main>
<?php require_once __DIR__ . '/layout/footer.php'; ?>