<?php
require_once __DIR__ . '/auth_admin.php';

$error = [];
$isi = ['judul' => '', 'jenis' => '', 'lokasi' => 'Kota Malang, Jawa Timur',
        'ringkasan' => '', 'deskripsi' => '', 'sumber' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['token'] ?? '')) {
        $error[] = 'Sesi tidak valid. Muat ulang halaman lalu coba lagi.';
    }
    foreach ($isi as $k => $v) {
        $isi[$k] = trim($_POST[$k] ?? '');
    }

    if ($isi['judul'] === '' || mb_strlen($isi['judul']) > 150)       $error[] = 'Judul wajib diisi (maksimal 150 karakter).';
    if ($isi['jenis'] === '' || mb_strlen($isi['jenis']) > 50)        $error[] = 'Jenis wajib dipilih.';
    if ($isi['lokasi'] === '' || mb_strlen($isi['lokasi']) > 150)     $error[] = 'Lokasi wajib diisi (maksimal 150 karakter).';
    if ($isi['ringkasan'] === '' || mb_strlen($isi['ringkasan']) > 255) $error[] = 'Ringkasan wajib diisi (maksimal 255 karakter).';
    if ($isi['deskripsi'] === '')                                     $error[] = 'Deskripsi wajib diisi.';
    if (mb_strlen($isi['sumber']) > 150)                              $error[] = 'Sumber maksimal 150 karakter.';
    $sumber = $isi['sumber'] !== '' ? $isi['sumber'] : 'Dokumentasi sejarah (perlu dilengkapi)';

    $foto = $_FILES['gambar'] ?? null;
    if (!$foto || $foto['error'] === UPLOAD_ERR_NO_FILE) {
        $error[] = 'Foto koleksi wajib dipilih.';
    }

    if (count($error) === 0) {
        [$nama_file, $err_foto] = simpan_foto($foto);
        if ($err_foto) {
            $error[] = $err_foto;
        } else {
            // Nomor inventaris berikutnya: ADM-011, ADM-012, ...
            $maks = 0;
            foreach ($pdo->query('SELECT nomor_inventaris FROM koleksi')->fetchAll() as $r) {
                $maks = max($maks, (int) preg_replace('/\D/', '', $r['nomor_inventaris']));
            }
            $nomor = 'ADM-' . str_pad((string) ($maks + 1), 3, '0', STR_PAD_LEFT);

            $stmt = $pdo->prepare(
                'INSERT INTO koleksi (judul, jenis, lokasi, ringkasan, deskripsi, gambar, sumber, nomor_inventaris)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$isi['judul'], $isi['jenis'], $isi['lokasi'], $isi['ringkasan'],
                            $isi['deskripsi'], $nama_file, $sumber, $nomor]);

            $_SESSION['flash'] = 'Koleksi "' . $isi['judul'] . '" berhasil ditambahkan (' . $nomor . ').';
            header('Location: admin_koleksi.php');
            exit;
        }
    }
}

$url_aksi = 'admin_tambah.php';
$teks_tombol = 'Simpan Koleksi';
$id_koleksi = null;
$foto_lama = null;

$judul_halaman = 'Tambah Koleksi | Arsip Digital Sejarah Kota Malang';
$menu_aktif    = 'admin';
require_once __DIR__ . '/layout/header.php';
?>

    <main class="halaman-konten">
        <section class="kartu halaman-formulir">
            <p class="label-cokelat">PANEL ADMIN</p>
            <h1>Tambah Koleksi</h1>
            <?php require __DIR__ . '/layout/form_koleksi.php'; ?>
        </section>
    </main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
