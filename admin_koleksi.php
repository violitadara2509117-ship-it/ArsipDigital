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

function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

$pesan = '';
$error = '';
$old = [
    'judul' => '', 'jenis' => '', 'lokasi' => 'Kota Malang, Jawa Timur',
    'ringkasan' => '', 'deskripsi' => '', 'sumber' => '', 'nomor_inventaris' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';
    if (!hash_equals($csrf, $token)) {
        $error = 'Sesi tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $aksi = $_POST['aksi'] ?? '';

        // ---------- HAPUS ----------
        if ($aksi === 'hapus') {
            $id = (int)($_POST['id'] ?? 0);
            $stmt = $pdo->prepare('SELECT gambar FROM koleksi WHERE id = ?');
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            if ($row) {
                $pdo->prepare('DELETE FROM koleksi WHERE id = ?')->execute([$id]);

                // Hapus file gambar hanya jika tidak dipakai koleksi lain
                $nama = basename((string)$row['gambar']);
                if ($nama !== '') {
                    $cek = $pdo->prepare('SELECT COUNT(*) FROM koleksi WHERE gambar = ?');
                    $cek->execute([$nama]);
                    $path = __DIR__ . '/gambar/' . $nama;
                    if ((int)$cek->fetchColumn() === 0 && is_file($path)) {
                        @unlink($path);
                    }
                }
                $pesan = 'Koleksi berhasil dihapus.';
            } else {
                $error = 'Koleksi tidak ditemukan.';
            }
        }

        // ---------- TAMBAH ----------
        if ($aksi === 'tambah') {
            foreach ($old as $k => $v) {
                $old[$k] = trim($_POST[$k] ?? '');
            }

            if ($old['judul'] === '') {
                $error = 'Judul wajib diisi.';
            }

            $namaGambar = '';
            if ($error === '' && !empty($_FILES['gambar']['name'])) {
                $f = $_FILES['gambar'];
                $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
                $boleh = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

                if ($f['error'] !== UPLOAD_ERR_OK) {
                    $error = 'Upload gambar gagal (kode ' . (int)$f['error'] . ').';
                } elseif (!in_array($ext, $boleh, true)) {
                    $error = 'Format gambar harus JPG, PNG, WEBP, atau GIF.';
                } elseif ($f['size'] > 2 * 1024 * 1024) {
                    $error = 'Ukuran gambar maksimal 2 MB.';
                } elseif (@getimagesize($f['tmp_name']) === false) {
                    $error = 'File yang diunggah bukan gambar yang valid.';
                } else {
                    $dasar = preg_replace('/[^A-Za-z0-9 _-]/', '', pathinfo($f['name'], PATHINFO_FILENAME));
                    $dasar = trim($dasar) !== '' ? trim($dasar) : 'gambar';
                    $namaGambar = $dasar . '.' . $ext;
                    if (file_exists(__DIR__ . '/gambar/' . $namaGambar)) {
                        $namaGambar = $dasar . '-' . time() . '.' . $ext;
                    }
                    if (!is_dir(__DIR__ . '/gambar')) {
                        mkdir(__DIR__ . '/gambar', 0777, true);
                    }
                    if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/gambar/' . $namaGambar)) {
                        $error = 'Gagal menyimpan gambar ke folder gambar.';
                        $namaGambar = '';
                    }
                }
            }

            if ($error === '') {
                $stmt = $pdo->prepare(
                    'INSERT INTO koleksi (judul, jenis, lokasi, ringkasan, deskripsi, gambar, sumber, nomor_inventaris)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $old['judul'], $old['jenis'], $old['lokasi'], $old['ringkasan'],
                    $old['deskripsi'], $namaGambar, $old['sumber'], $old['nomor_inventaris'],
                ]);

                // Nomor inventaris otomatis jika dikosongkan
                if ($old['nomor_inventaris'] === '') {
                    $newId = (int)$pdo->lastInsertId();
                    $pdo->prepare('UPDATE koleksi SET nomor_inventaris = ? WHERE id = ?')
                        ->execute([sprintf('ADM-%03d', $newId), $newId]);
                }

                $pesan = 'Koleksi "' . $old['judul'] . '" berhasil ditambahkan.';
                $old = [
                    'judul' => '', 'jenis' => '', 'lokasi' => 'Kota Malang, Jawa Timur',
                    'ringkasan' => '', 'deskripsi' => '', 'sumber' => '', 'nomor_inventaris' => '',
                ];
            }
        }
    }
}

$daftar = $pdo->query('SELECT id, judul, jenis, gambar, nomor_inventaris FROM koleksi ORDER BY id DESC')->fetchAll();

include __DIR__ . '/layout/header.php';
?>
<style>
    .ak-wrap { max-width: 1000px; margin: 30px auto; padding: 0 16px; }
    .ak-top { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
    .ak-card { background: #fff; border: 1px solid #ddd; border-radius: 10px; padding: 20px; margin: 20px 0; }
    .ak-card label { display: block; font-weight: 600; margin: 12px 0 4px; }
    .ak-card input[type=text], .ak-card textarea { width: 100%; padding: 9px; border: 1px solid #bbb; border-radius: 6px; box-sizing: border-box; font: inherit; }
    .ak-btn { display: inline-block; padding: 9px 16px; border: 0; border-radius: 6px; background: #1f5f8b; color: #fff; cursor: pointer; text-decoration: none; font: inherit; }
    .ak-btn.merah { background: #c0392b; padding: 6px 12px; }
    .ak-btn.kecil { padding: 6px 12px; }
    .ak-ok { background: #e6f6ea; border: 1px solid #8fd19e; padding: 10px 14px; border-radius: 6px; }
    .ak-err { background: #fdeaea; border: 1px solid #e5a0a0; padding: 10px 14px; border-radius: 6px; }
    .ak-table { width: 100%; border-collapse: collapse; background: #fff; }
    .ak-table th, .ak-table td { border: 1px solid #ddd; padding: 8px; text-align: left; vertical-align: middle; }
    .ak-table img { width: 70px; height: 50px; object-fit: cover; border-radius: 4px; }
    .ak-scroll { overflow-x: auto; }
    .ak-aksi { display: flex; gap: 6px; align-items: center; }
</style>

<div class="ak-wrap">
    <div class="ak-top">
        <h1>Kelola Koleksi</h1>
        <div>
            <a class="ak-btn" href="admin.php">&larr; Kembali ke Admin</a>
            <a class="ak-btn" href="admin_logout.php">Keluar</a>
        </div>
    </div>

    <?php if ($pesan): ?><p class="ak-ok"><?= e($pesan) ?></p><?php endif; ?>
    <?php if ($error): ?><p class="ak-err"><?= e($error) ?></p><?php endif; ?>

    <div class="ak-card">
        <h2>Tambah Koleksi</h2>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <input type="hidden" name="aksi" value="tambah">

            <label for="judul">Judul *</label>
            <input type="text" id="judul" name="judul" value="<?= e($old['judul']) ?>" required>

            <label for="jenis">Jenis</label>
            <input type="text" id="jenis" name="jenis" value="<?= e($old['jenis']) ?>" placeholder="Contoh: Arsip foto, Peta">

            <label for="lokasi">Lokasi</label>
            <input type="text" id="lokasi" name="lokasi" value="<?= e($old['lokasi']) ?>">

            <label for="ringkasan">Ringkasan</label>
            <textarea id="ringkasan" name="ringkasan" rows="2"><?= e($old['ringkasan']) ?></textarea>

            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="5"><?= e($old['deskripsi']) ?></textarea>

            <label for="gambar">Gambar (JPG, PNG, WEBP, GIF, maks. 2 MB)</label>
            <input type="file" id="gambar" name="gambar" accept="image/*">

            <label for="sumber">Sumber</label>
            <input type="text" id="sumber" name="sumber" value="<?= e($old['sumber']) ?>">

            <label for="nomor_inventaris">Nomor Inventaris (kosongkan untuk otomatis)</label>
            <input type="text" id="nomor_inventaris" name="nomor_inventaris" value="<?= e($old['nomor_inventaris']) ?>">

            <p><button type="submit" class="ak-btn">Simpan Koleksi</button></p>
        </form>
    </div>

    <h2>Daftar Koleksi (<?= count($daftar) ?>)</h2>
    <div class="ak-scroll">
        <table class="ak-table">
            <tr>
                <th>ID</th><th>Gambar</th><th>Judul</th><th>Jenis</th><th>No. Inventaris</th><th>Aksi</th>
            </tr>
            <?php foreach ($daftar as $k): ?>
            <tr>
                <td><?= (int)$k['id'] ?></td>
                <td>
                    <?php if ($k['gambar'] !== '' && $k['gambar'] !== null): ?>
                        <img src="gambar/<?= e(rawurlencode($k['gambar'])) ?>" alt="">
                    <?php endif; ?>
                </td>
                <td><?= e($k['judul']) ?></td>
                <td><?= e($k['jenis']) ?></td>
                <td><?= e($k['nomor_inventaris']) ?></td>
                <td>
                    <div class="ak-aksi">
                        <a class="ak-btn kecil" href="ubah_koleksi.php?id=<?= (int)$k['id'] ?>">Ubah</a>
                        <form method="post" onsubmit="return confirm('Hapus koleksi ini? Tindakan ini tidak bisa dibatalkan.');">
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="id" value="<?= (int)$k['id'] ?>">
                            <button type="submit" class="ak-btn merah">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>