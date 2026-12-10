<?php
require_once __DIR__ . '/auth_admin.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM koleksi WHERE id = ?');
$stmt->execute([$id]);
$koleksi = $stmt->fetch();

if (!$koleksi) {
    http_response_code(404);
    exit('Koleksi tidak ditemukan. <a href="admin_koleksi.php">Kembali</a>');
}

$error = [];
$isi = [
    'judul'     => $koleksi['judul'],
    'jenis'     => $koleksi['jenis'],
    'lokasi'    => $koleksi['lokasi'],
    'ringkasan' => $koleksi['ringkasan'],
    'deskripsi' => $koleksi['deskripsi'],
    'sumber'    => $koleksi['sumber'],
];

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
    if ($isi['sumber'] === '' || mb_strlen($isi['sumber']) > 150)     $error[] = 'Sumber wajib diisi (maksimal 150 karakter).';

    // Foto baru bersifat opsional
    $gambar_baru = $koleksi['gambar'];
    $foto = $_FILES['gambar'] ?? null;
    if (count($error) === 0 && $foto && $foto['error'] !== UPLOAD_ERR_NO_FILE) {
        [$nama_file, $err_foto] = simpan_foto($foto);
        if ($err_foto) {
            $error[] = $err_foto;
        } else {
            $gambar_baru = $nama_file;
        }
    }

    if (count($error) === 0) {
        $upd = $pdo->prepare(
            'UPDATE koleksi SET judul = ?, jenis = ?, lokasi = ?, ringkasan = ?,
                    deskripsi = ?, gambar = ?, sumber = ? WHERE id = ?'
        );
        $upd->execute([$isi['judul'], $isi['jenis'], $isi['lokasi'], $isi['ringkasan'],
                       $isi['deskripsi'], $gambar_baru, $isi['sumber'], $id]);

        if ($gambar_baru !== $koleksi['gambar']) {
            hapus_foto_jika_perlu($pdo, $koleksi['gambar']);   // hanya foto unggahan admin
        }
        $_SESSION['flash'] = 'Koleksi "' . $isi['judul'] . '" berhasil diubah.';
        header('Location: admin_koleksi.php');
        exit;
    }
}

$url_aksi = 'ubah_koleksi.php';
$teks_tombol = 'Simpan Perubahan';
$id_koleksi = $id;
$foto_lama = $koleksi['gambar'];

$judul_halaman = 'Ubah Koleksi | Arsip Digital Sejarah Kota Malang';
$menu_aktif    = 'admin';
require_once __DIR__ . '/layout/header.php';
?>

    <main class="halaman-konten">
        <section class="kartu halaman-formulir">
            <p class="label-cokelat">PANEL ADMIN</p>
            <h1>Ubah Koleksi</h1>
            <p>Nomor inventaris: <strong><?= e($koleksi['nomor_inventaris']) ?></strong></p>
            <?php require __DIR__ . '/layout/form_koleksi.php'; ?>
        </section>
    </main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
