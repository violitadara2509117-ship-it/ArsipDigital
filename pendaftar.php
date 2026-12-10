<?php
require_once __DIR__ . '/config/koneksi.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Tampilkan semua pendaftar, yang terbaru di atas
$daftar = $pdo->query(
    'SELECT id, nama, email, telepon, tanggal, keperluan, pesan
     FROM pendaftar ORDER BY id DESC'
)->fetchAll();

$judul_halaman = 'Data Pendaftar | Arsip Digital Sejarah Kota Malang';
$menu_aktif    = 'pendaftar';
require_once __DIR__ . '/layout/header.php';
?>

    <main class="halaman-konten">
        <section class="kartu">
            <p class="label-cokelat">DATA PENGGUNA</p>
            <h1>Data Pendaftar</h1>
            <p>Total <?= count($daftar) ?> pendaftar tercatat di database.</p>

            <?php if (count($daftar) === 0): ?>
                <div class="pesan pesan-error">
                    Belum ada pendaftar. Isi dulu lewat halaman <a href="formulir.php">Daftar</a>.
                </div>
            <?php else: ?>
            <div class="tabel-gulir">
                <table class="tabel-hasil">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Tanggal</th>
                        <th>Keperluan</th>
                        <th>Keterangan</th>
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
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
            <?php endif; ?>

            <div class="navigasi-detail">
                <a href="formulir.php" class="tombol tombol-cokelat">Tambah Pendaftar →</a>
            </div>
        </section>
    </main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>