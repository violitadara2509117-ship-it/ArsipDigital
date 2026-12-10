<?php
require_once __DIR__ . '/config/koneksi.php';

$judul_halaman = 'Formulir Pendaftaran | Arsip Digital Sejarah Kota Malang';
$menu_aktif    = 'daftar';
require_once __DIR__ . '/layout/header.php';
?>

    <main class="halaman-konten">
        <section class="kartu halaman-formulir">
            <p class="label-cokelat">AKSES PENGGUNA</p>
            <h1>Formulir Pendaftaran</h1>
            <p>Isi formulir berikut untuk membuat akun dan mencatat permohonan akses informasi arsip.</p>

            <form class="form-arsip" action="proses_daftar.php" method="post">
                <div class="form-baris">
                    <div class="form-grup">
                        <label for="nama">Nama lengkap <span class="wajib">*</span></label>
                        <input type="text" id="nama" name="nama" maxlength="100" required>
                    </div>
                    <div class="form-grup">
                        <label for="email">Email <span class="wajib">*</span></label>
                        <input type="email" id="email" name="email" maxlength="100" required>
                    </div>
                </div>

                <div class="form-baris">
                    <div class="form-grup">
                        <label for="password">Password <span class="wajib">*</span></label>
                        <input type="password" id="password" name="password" minlength="6" maxlength="72" required>
                    </div>
                    <div class="form-grup">
                        <label for="konfirmasi">Ulangi password <span class="wajib">*</span></label>
                        <input type="password" id="konfirmasi" name="konfirmasi" minlength="6" maxlength="72" required>
                    </div>
                </div>

                <div class="form-baris">
                    <div class="form-grup">
                        <label for="telepon">Nomor telepon</label>
                        <input type="tel" id="telepon" name="telepon" maxlength="20">
                    </div>
                    <div class="form-grup">
                        <label for="tanggal">Tanggal pendaftaran <span class="wajib">*</span></label>
                        <input type="date" id="tanggal" name="tanggal" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>

                <div class="form-grup">
                    <label for="keperluan">Keperluan akses <span class="wajib">*</span></label>
                    <select id="keperluan" name="keperluan" required>
                        <option value="">Pilih keperluan</option>
                        <option>Penelitian</option>
                        <option>Pembelajaran</option>
                        <option>Referensi pribadi</option>
                        <option>Lainnya</option>
                    </select>
                </div>

                <div class="form-grup">
                    <label for="pesan">Keterangan tambahan</label>
                    <textarea id="pesan" name="pesan" rows="4" maxlength="500"></textarea>
                </div>

                <div class="aksi-form">
                                    <div class="aksi-form">
                    <button type="submit" class="tombol tombol-cokelat">Kirim Pendaftaran</button>
                    <button type="reset" class="tombol tombol-garis">Reset</button>
                </div>

                <p>Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
            </form>
        </section>
    </main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>