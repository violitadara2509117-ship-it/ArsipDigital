<?php
// katalog.php (Tugas 13: Integrasi Tier, View)
// Koneksi lama (config/koneksi.php) tetap dipanggil karena berisi fungsi bantu dan sesi
// yang dipakai layout (e(), url_gambar(), nomor2()). Kueri data memakai mysqli.
require_once __DIR__ . '/config/koneksi.php';
include "service/database.php";   // modul koneksi terpusat (mysqli) -> variabel $koneksi

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ====== WAJIB LOGIN SETIAP MASUK KATALOG ======
// Kalau datang dari beranda/menu lain (bukan dari halaman katalog sendiri), login dihapus
$ref      = $_SERVER['HTTP_REFERER'] ?? '';
$ref_host = strtolower((string)parse_url($ref, PHP_URL_HOST));
$ref_file = basename((string)parse_url($ref, PHP_URL_PATH));
$host_ini = strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? 'localhost')[0]);
$halaman_dalam = ['login.php', 'katalog.php', 'detail.php', 'admin.php', 'admin_koleksi.php', 'ubah_koleksi.php', 'tambah_koleksi.php'];
$dari_dalam = ($ref_host === $host_ini) && in_array($ref_file, $halaman_dalam, true);

if (!$dari_dalam) {
    unset($_SESSION['admin_id'], $_SESSION['admin_nama'], $_SESSION['login'],
          $_SESSION['pengguna_id'], $_SESSION['user_id'], $_SESSION['id_pengguna']);
}

$is_admin = !empty($_SESSION['admin_id']);
$is_pengguna = !empty($_SESSION['login'])
            || !empty($_SESSION['pengguna_id'])
            || !empty($_SESSION['user_id'])
            || !empty($_SESSION['id_pengguna']);

if (!$is_admin && !$is_pengguna) {
    header('Location: login.php');
    exit;
}
// ================================================

if (empty($_SESSION['csrf_koleksi'])) {
    $_SESSION['csrf_koleksi'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf_koleksi'];

// ====== HAPUS KOLEKSI (khusus admin) ======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
    if ($is_admin && hash_equals($csrf, $_POST['csrf'] ?? '')) {
        $id = (int)($_POST['id'] ?? 0);

        // Ambil nama gambar koleksi yang akan dihapus
        $cek = mysqli_prepare($koneksi, 'SELECT gambar FROM koleksi WHERE id = ?');
        mysqli_stmt_bind_param($cek, 'i', $id);
        mysqli_stmt_execute($cek);
        $hasil_cek = mysqli_stmt_get_result($cek);
        $data_hapus = mysqli_fetch_assoc($hasil_cek);

        if ($data_hapus) {
            // Hapus barisnya
            $hapus = mysqli_prepare($koneksi, 'DELETE FROM koleksi WHERE id = ?');
            mysqli_stmt_bind_param($hapus, 'i', $id);
            mysqli_stmt_execute($hapus);

            // Hapus file gambar hanya jika tidak dipakai koleksi lain
            $nama = basename((string)$data_hapus['gambar']);
            if ($nama !== '') {
                $pakai = mysqli_prepare($koneksi, 'SELECT COUNT(*) AS jumlah FROM koleksi WHERE gambar = ?');
                mysqli_stmt_bind_param($pakai, 's', $nama);
                mysqli_stmt_execute($pakai);
                $baris_pakai = mysqli_fetch_assoc(mysqli_stmt_get_result($pakai));
                $path = __DIR__ . '/gambar/' . $nama;
                if ((int)$baris_pakai['jumlah'] === 0 && is_file($path)) {
                    @unlink($path);
                }
            }
            $_SESSION['flash_katalog'] = 'Koleksi berhasil dihapus.';
        }
    }
    header('Location: katalog.php');
    exit;
}
$flash = $_SESSION['flash_katalog'] ?? '';
unset($_SESSION['flash_katalog']);
// ==========================================

// Pencarian (opsional): ?q=kata
$q = trim($_GET['q'] ?? '');

// ====== EKSTRAKSI DATA (SELECT) ======
if ($q !== '') {
    $kunci = '%' . addcslashes($q, '%_\\') . '%';
    $stmt  = mysqli_prepare(
        $koneksi,
        'SELECT id, judul, jenis, ringkasan, gambar FROM koleksi
         WHERE judul LIKE ? OR ringkasan LIKE ? OR jenis LIKE ?
         ORDER BY id'
    );
    mysqli_stmt_bind_param($stmt, 'sss', $kunci, $kunci, $kunci);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($koneksi, 'SELECT id, judul, jenis, ringkasan, gambar FROM koleksi ORDER BY id');
}
$jumlah = mysqli_num_rows($result);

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

            <?php if ($is_admin): ?>
                <p>
                    <a href="tambah_koleksi.php" class="tombol tombol-cokelat">+ Tambah Koleksi</a>
                </p>
            <?php endif; ?>

            <?php if ($flash): ?>
                <div class="pesan"><?= e($flash) ?></div>
            <?php endif; ?>

            <?php if ($q !== ''): ?>
                <p class="hasil-cari">
                    Ditemukan <?= $jumlah ?> koleksi untuk "<?= e($q) ?>".
                </p>
            <?php endif; ?>

            <?php if ($jumlah === 0): ?>
                <div class="pesan pesan-error">Tidak ada koleksi yang cocok dengan pencarian Anda.</div>
            <?php else: ?>
            <div class="katalog-grid">
                <?php // RENDERING (View): perulangan baris hasil kueri dengan mysqli_fetch_assoc ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <article class="item-koleksi katalog-foto">
                    <div class="foto-kartu"><img src="<?= e(url_gambar($row['gambar'])) ?>" alt="<?= e($row['judul']) ?>" onerror="this.style.display='none'; this.parentNode.classList.add('kosong')"></div>
                    <div class="isi-kartu">
                        <span class="nomor-bagian">KOLEKSI <?= nomor2($row['id']) ?></span>
                        <h2><?= e($row['judul']) ?></h2>
                        <p><?= e($row['ringkasan']) ?></p>
                        <span class="tag-koleksi"><?= e($row['jenis']) ?></span>
                        <a href="detail.php?id=<?= (int) $row['id'] ?>" class="tombol tombol-cokelat">Lihat Metadata →</a>

                        <?php if ($is_admin): ?>
                        <div style="display:flex; gap:8px; margin-top:10px; flex-wrap:wrap;">
                            <a href="ubah_koleksi.php?id=<?= (int) $row['id'] ?>" class="tombol tombol-garis">Ubah</a>
                            <form method="post" action="katalog.php" style="margin:0;"
                                  onsubmit="return confirm('Hapus koleksi ini? Tindakan ini tidak bisa dibatalkan.');">
                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <button type="submit" class="tombol" style="background:#c0392b; color:#fff; border:0; cursor:pointer;">Hapus</button>
                            </form>
                        </div>
                        <?php endif; ?>
                    </div>
                </article>
                <?php endwhile; ?>
            </div>
            <?php endif; ?>

            <h2>Tabel Koleksi</h2>
            <div class="tabel-gulir">
                <table class="tabel-hasil">
                    <tr><th>Nomor Inventaris</th><th>Judul Koleksi</th><th>Kategori</th></tr>
                    <?php $tabel = mysqli_query($koneksi, 'SELECT nomor_inventaris, judul, jenis FROM koleksi ORDER BY id'); ?>
                    <?php while ($row = mysqli_fetch_assoc($tabel)): ?>
                    <tr>
                        <td><?= e($row['nomor_inventaris']) ?></td>
                        <td><?= e($row['judul']) ?></td>
                        <td><?= e($row['jenis']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            </div>

            <div class="navigasi-detail">
                <a href="index.php" class="tombol tombol-garis">← Kembali ke Beranda</a>
                <a href="detail.php?id=1" class="tombol tombol-cokelat">Mulai dari Koleksi 01 →</a>
            </div>
        </section>
    </main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>