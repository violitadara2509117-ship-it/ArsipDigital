<?php
// Formulir koleksi yang dipakai bersama oleh admin_tambah.php dan ubah_koleksi.php.
// Variabel yang dibutuhkan: $isi, $error, $url_aksi, $teks_tombol, $id_koleksi (boleh null), $foto_lama (boleh null)
$jenis_pilihan = ['Arsip foto', 'Peta', 'Dokumen', 'Lainnya'];
if ($isi['jenis'] !== '' && !in_array($isi['jenis'], $jenis_pilihan, true)) {
    $jenis_pilihan[] = $isi['jenis'];
}
?>
            <?php if (count($error) > 0): ?>
                <div class="pesan pesan-error">
                    Mohon perbaiki hal berikut:
                    <ul>
                        <?php foreach ($error as $pesan_error): ?>
                            <li><?= e($pesan_error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form class="form-arsip" action="<?= e($url_aksi) ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="token" value="<?= e(csrf_token()) ?>">
                <?php if ($id_koleksi): ?>
                    <input type="hidden" name="id" value="<?= (int) $id_koleksi ?>">
                <?php endif; ?>

                <div class="form-grup">
                    <label for="judul">Judul koleksi <span class="wajib">*</span></label>
                    <input type="text" id="judul" name="judul" maxlength="150" value="<?= e($isi['judul']) ?>" required>
                </div>

                <div class="form-baris">
                    <div class="form-grup">
                        <label for="jenis">Jenis <span class="wajib">*</span></label>
                        <select id="jenis" name="jenis" required>
                            <option value="">Pilih jenis</option>
                            <?php foreach ($jenis_pilihan as $j): ?>
                                <option<?= $isi['jenis'] === $j ? ' selected' : '' ?>><?= e($j) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-grup">
                        <label for="lokasi">Lokasi <span class="wajib">*</span></label>
                        <input type="text" id="lokasi" name="lokasi" maxlength="150" value="<?= e($isi['lokasi']) ?>" required>
                    </div>
                </div>

                <div class="form-grup">
                    <label for="ringkasan">Ringkasan (maks. 255 karakter) <span class="wajib">*</span></label>
                    <input type="text" id="ringkasan" name="ringkasan" maxlength="255" value="<?= e($isi['ringkasan']) ?>" required>
                </div>

                <div class="form-grup">
                    <label for="deskripsi">Deskripsi <span class="wajib">*</span></label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" required><?= e($isi['deskripsi']) ?></textarea>
                </div>

                <div class="form-grup">
                    <label for="sumber">Sumber arsip</label>
                    <input type="text" id="sumber" name="sumber" maxlength="150" value="<?= e($isi['sumber']) ?>">
                </div>

                <?php if ($foto_lama): ?>
                <div class="form-grup">
                    <label>Foto saat ini</label>
                    <img class="foto-sedang" src="<?= e(url_gambar($foto_lama)) ?>" alt="">
                </div>
                <?php endif; ?>

                <div class="form-grup">
                    <label for="gambar">
                        <?= $foto_lama ? 'Ganti foto (opsional' : 'Foto koleksi (wajib' ?>, JPG/PNG/WEBP, maks. 2 MB)
                        <?php if (!$foto_lama): ?><span class="wajib">*</span><?php endif; ?>
                    </label>
                    <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp"<?= $foto_lama ? '' : ' required' ?>>
                </div>

                <div class="aksi-form">
                    <button type="submit" class="tombol tombol-cokelat"><?= e($teks_tombol) ?></button>
                    <a href="admin_koleksi.php" class="tombol tombol-garis">Batal</a>
                </div>
            </form>
