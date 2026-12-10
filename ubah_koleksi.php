<?php
require_once __DIR__ . '/config/koneksi.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Hanya admin yang boleh membuka halaman ini
if (empty($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

if (empty($_SESSION['csrf_koleksi'])) {
    $_SESSION['csrf_koleksi'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf_koleksi'];

if (!function_exists('e')) {
    function e($s)
    {
        return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    }
}

// Ambil koleksi yang akan diubah
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM koleksi WHERE id = ?');
$stmt->execute([$id]);
$koleksi = $stmt->fetch();

if (!$koleksi) {
    http_response_code(404);
    exit('Koleksi tidak ditemukan. <a href="admin_koleksi.php">Kembali</a>');
}

$error = '';
$isi = [
    'judul'            => $koleksi['judul'],
    'jenis'            => $koleksi['jenis'],
    'lokasi'           => $koleksi['lokasi'],
    'ringkasan'        => $koleksi['ringkasan'],
    'deskripsi'        => $koleksi['deskripsi'],
    'sumber'           => $koleksi['sumber'],
    'nomor_inventaris' => $koleksi['nomor_inventaris'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf, $_POST['csrf'] ?? '')) {
        $error = 'Sesi tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        foreach ($isi as $k => $v) {
            $isi[$k] = trim($_POST[$k] ?? '');
        }

        if ($isi['judul'] === '' || mb_strlen($isi['judul']) > 150) {
            $error = 'Judul wajib diisi (maksimal 150 karakter).';
        } elseif ($isi['jenis'] === '' || mb_strlen($isi['jenis']) > 50) {
            $error = 'Jenis wajib diisi (maksimal 50 karakter).';
        } elseif ($isi['lokasi'] === '' || mb_strlen($isi['lokasi']) > 150) {
            $error = 'Lokasi wajib diisi (maksimal 150 karakter).';
        } elseif ($isi['ringkasan'] === '' || mb_strlen($isi['ringkasan']) > 255) {
            $error = 'Ringkasan wajib diisi (maksimal 255 karakter).';
        } elseif ($isi['deskripsi'] === '') {
            $error = 'Deskripsi wajib diisi.';
        } elseif ($isi['sumber'] === '' || mb_strlen($isi['sumber']) > 150) {
            $error = 'Sumber wajib diisi (maksimal 150 karakter).';
        } elseif ($isi['nomor_inventaris'] === '' || mb_strlen($isi['nomor_inventaris']) > 20) {
            $error = 'Nomor inventaris wajib diisi (maksimal 20 karakter).';
        }

        // Cegah nomor inventaris kembar dengan koleksi lain
        if ($error === '') {
            $cek = $pdo->prepare('SELECT COUNT(*) FROM koleksi WHERE nomor_inventaris = ? AND id <> ?');
            $cek->execute([$isi['nomor_inventaris'], $id]);
            if ((int) $cek->fetchColumn() > 0) {
                $error = 'Nomor inventaris sudah dipakai koleksi lain.';
            }
        }

        // Foto baru bersifat opsional. Kalau tidak dipilih, foto lama tetap dipakai.
        $gambar_baru = $koleksi['gambar'];
        if ($error === '' && !empty($_FILES['gambar']['name'])) {
            $f = $_FILES['gambar'];
            $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));

            if ($f['error'] !== UPLOAD_ERR_OK) {
                $error = 'Upload gambar gagal (kode ' . (int) $f['error'] . ').';
            } elseif (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                $error = 'Format gambar harus JPG, PNG, WEBP, atau GIF.';
            } elseif ($f['size'] > 2 * 1024 * 1024) {
                $error = 'Ukuran gambar maksimal 2 MB.';
            } elseif (@getimagesize($f['tmp_name']) === false) {
                $error = 'File yang diunggah bukan gambar yang valid.';
            } else {
                $dasar = preg_replace('/[^A-Za-z0-9 _-]/', '', pathinfo($f['name'], PATHINFO_FILENAME));
                $dasar = trim($dasar) !== '' ? trim($dasar) : 'gambar';
                $nama = $dasar . '.' . $ext;
                if (file_exists(__DIR__ . '/gambar/' . $nama)) {
                    $nama = $dasar . '-' . time() . '.' . $ext;
                }
                if (!is_dir(__DIR__ . '/gambar')) {
                    mkdir(__DIR__ . '/gambar', 0777, true);
                }
                if (move_uploaded_file($f['tmp_name'], __DIR__ . '/gambar/' . $nama)) {
                    $gambar_baru = $nama;
                } else {
                    $error = 'Gagal menyimpan gambar ke folder gambar.';
                }
            }
        }

        if ($error === '') {
            $upd = $pdo->prepare(
                'UPDATE koleksi
                 SET judul = ?, jenis = ?, lokasi = ?, ringkasan = ?, deskripsi = ?,
                     gambar = ?, sumber = ?, nomor_inventaris = ?
                 WHERE id = ?'
            );
            $upd->execute([
                $isi['judul'], $isi['jenis'], $isi['lokasi'], $isi['ringkasan'],
                $isi['deskripsi'], $gambar_baru, $isi['sumber'], $isi['nomor_inventaris'], $id,
            ]);
            header('Location: admin_koleksi.php?diubah=' . $id);
            exit;
        }
    }
}

include __DIR__ . '/layout/header.php';
?>
<style>
    .ak-wrap { max-width: 1000px; margin: 100px auto 30px; padding: 0 16px; }
    .ak-top { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
    .ak-card { background: #fff; border: 1px solid #ddd; border-radius: 10px; padding: 20px; margin: 20px 0; }
    .ak-card label { display: block; font-weight: 600; margin: 12px 0 4px; }
    .ak-card input[type=text], .ak-card textarea { width: 100%; padding: 9px; border: 1px solid #bbb; border-radius: 6px; box-sizing: border-box; font: inherit; }
    .ak-btn { display: inline-block; padding: 9px 16px; border: 0; border-radius: 6px; background: #1f5f8b; color: #fff; cursor: pointer; text-decoration: none; font: inherit; }
    .ak-btn.abu { background: #777; }
    .ak-err { background: #fdeaea; border: 1px solid #e5a0a0; padding: 10px 14px; border-radius: 6px; }
    .ak-foto { width: 160px; height: 110px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd; }
</style>

<div class="ak-wrap">
    <div class="ak-top">
        <h1>Ubah Koleksi</h1>
        <div>
            <a class="ak-btn" href="admin_koleksi.php">&larr; Kembali ke Kelola Koleksi</a>
        </div>
    </div>

    <?php if ($error): ?><p class="ak-err"><?= e($error) ?></p><?php endif; ?>

    <div class="ak-card">
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <input type="hidden" name="id" value="<?= (int) $id ?>">

            <label for="judul">Judul *</label>
            <input type="text" id="judul" name="judul" maxlength="150" value="<?= e($isi['judul']) ?>" required>

            <label for="jenis">Jenis *</label>
            <input type="text" id="jenis" name="jenis" maxlength="50" value="<?= e($isi['jenis']) ?>" required>

            <label for="lokasi">Lokasi *</label>
            <input type="text" id="lokasi" name="lokasi" maxlength="150" value="<?= e($isi['lokasi']) ?>" required>

            <label for="ringkasan">Ringkasan * (maks. 255 karakter)</label>
            <textarea id="ringkasan" name="ringkasan" rows="2" maxlength="255" required><?= e($isi['ringkasan']) ?></textarea>

            <label for="deskripsi">Deskripsi *</label>
            <textarea id="deskripsi" name="deskripsi" rows="5" required><?= e($isi['deskripsi']) ?></textarea>

            <label>Foto saat ini</label>
            <img class="ak-foto" src="gambar/<?= e(rawurlencode($koleksi['gambar'])) ?>" alt="">

            <label for="gambar">Ganti foto (opsional, JPG, PNG, WEBP, GIF, maks. 2 MB)</label>
            <input type="file" id="gambar" name="gambar" accept="image/*">

            <label for="sumber">Sumber *</label>
            <input type="text" id="sumber" name="sumber" maxlength="150" value="<?= e($isi['sumber']) ?>" required>

            <label for="nomor_inventaris">Nomor Inventaris *</label>
            <input type="text" id="nomor_inventaris" name="nomor_inventaris" maxlength="20" value="<?= e($isi['nomor_inventaris']) ?>" required>

            <p>
                <button type="submit" class="ak-btn">Simpan Perubahan</button>
                <a class="ak-btn abu" href="admin_koleksi.php">Batal</a>
            </p>
        </form>
    </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
