<?php
require_once __DIR__ . '/config/koneksi.php';

// Ambil semua koleksi dari database
$daftar   = $pdo->query('SELECT id, judul, jenis, ringkasan, gambar FROM koleksi ORDER BY id')->fetchAll();
$unggulan = $daftar[0] ?? null;

$judul_halaman = 'Arsip Digital Sejarah Kota Malang';
$menu_aktif    = 'beranda';
$kelas_html    = 'halaman-beranda';
$tanpa_footer  = true;   // beranda memakai footer di tiap slide
require_once __DIR__ . '/layout/header.php';
?>

    <!-- Area slide -->
    <main class="slide-container">

        <!-- SLIDE 1: SAMPUL -->
        <section class="slide slide-sampul" id="sampul">

            <div class="isi-sampul">
                <h1>
                    Arsip Digital
                    <span>Sejarah Kota Malang</span>
                </h1>

                <p class="deskripsi-sampul">
                    Menelusuri sejarah Kota Malang lewat foto dan arsip lama.
                </p>

                <a href="katalog.php" class="tombol tombol-terang">
                    Jelajahi Katalog
                    <span aria-hidden="true">→</span>
                </a>

                <p class="identitas">
                    Violita Dara Pramidiaz · NIM 250911725694 · Offering C
                </p>
            </div>

            <p class="footer-slide">
                Arsip Digital Sejarah Kota Malang © 2026
            </p>

        </section>


        <!-- SLIDE 2: TENTANG DAN KOLEKSI -->
        <section class="slide slide-tentang" id="tentang">

            <div class="judul-bagian">
                <p class="label-cokelat">TENTANG LEMBAGA</p>
                <h2>Mengenal Arsip Digital Kota Malang</h2>
                <p>
                    Menyimpan cerita masa lalu untuk dipelajari pada masa kini.
                </p>
            </div>

            <div class="konten-tentang">

                <article class="deskripsi-lembaga">
                    <span class="nomor-bagian">01 / TENTANG KAMI</span>

                    <h3>Jejak Sejarah dalam Arsip Digital</h3>

                    <p>
                        Arsip Digital Sejarah Kota Malang merupakan rancangan
                        situs untuk mengumpulkan, mengelola, melestarikan,
                        dan menyebarluaskan informasi sejarah Kota Malang.
                    </p>

                    <p>
                        Informasi yang disajikan meliputi dokumentasi foto,
                        dokumen lama, serta informasi mengenai perkembangan
                        Kota Malang dari masa ke masa.
                    </p>

                    <div class="catatan">
                        <strong>Fokus utama</strong>
                        <p>
                            Pelestarian informasi sejarah agar lebih mudah
                            ditemukan dan dimanfaatkan oleh masyarakat.
                        </p>
                    </div>
                </article>

                <?php if ($unggulan): ?>
                <article class="kartu-koleksi">
                    <div class="foto-koleksi">
                        <img
                            src="<?= e(url_gambar($unggulan['gambar'])) ?>"
                            alt="<?= e($unggulan['judul']) ?>"
                        >
                    </div>

                    <div class="isi-koleksi">
                        <span class="nomor-bagian">02 / KOLEKSI UNGGULAN</span>

                        <h3><?= e($unggulan['judul']) ?></h3>

                        <p><?= e($unggulan['ringkasan']) ?></p>

                        <div class="aksi-koleksi">
                            <span class="tag-koleksi"><?= e($unggulan['jenis']) ?></span>
                            <a href="detail.php?id=<?= (int) $unggulan['id'] ?>" class="tombol tombol-garis">
                                Lihat Detail →
                            </a>
                        </div>
                    </div>
                </article>
                <?php endif; ?>

            </div>

            <div class="navigasi-slide">
                <a href="#sampul" class="tombol tombol-garis">
                    ← Kembali
                </a>

                <span class="indikator">02 <span>/ 04</span></span>

                <a href="#katalog" class="tombol tombol-cokelat">
                    Lanjut →
                </a>
            </div>

        </section>


        <!-- SLIDE 3: KATALOG (data dari database) -->
        <section class="slide slide-katalog" id="katalog">

            <div class="judul-bagian">
                <p class="label-cokelat">KATALOG KOLEKSI</p>
                <h2><?= count($daftar) ?> Koleksi Arsip Kota Malang</h2>
                <p>
                    Pilih salah satu koleksi untuk melihat informasi lengkapnya.
                </p>
            </div>

            <div class="koleksi-grid">
                <?php foreach ($daftar as $k): ?>
                <a href="detail.php?id=<?= (int) $k['id'] ?>" class="kartu-mini">
                    <span class="nomor-bagian"><?= nomor2($k['id']) ?></span>
                    <h3><?= e($k['judul']) ?></h3>
                    <span class="tag-koleksi"><?= e($k['jenis']) ?></span>
                    <span class="lihat">Lihat detail →</span>
                </a>
                <?php endforeach; ?>
            </div>

            <div class="navigasi-slide">
                <a href="#tentang" class="tombol tombol-garis">
                    ← Kembali
                </a>

                <a href="katalog.php" class="tombol tombol-garis">
                    Buka Halaman Katalog
                </a>

                <span class="indikator">03 <span>/ 04</span></span>

                <a href="#informasi" class="tombol tombol-cokelat">
                    Lanjut →
                </a>
            </div>

        </section>


        <!-- SLIDE 4: INFORMASI -->
        <section class="slide slide-informasi" id="informasi">

            <div class="isi-informasi">

                <p class="label-beige">PELESTARIAN PENGETAHUAN</p>

                <h2>
                    Menjaga Sejarah,
                    <span>Membangun Pengetahuan.</span>
                </h2>

                <p class="pengantar-informasi">
                    Arsip digital diharapkan menjadi sarana untuk menjaga
                    informasi sejarah Kota Malang agar dapat dipelajari,
                    dikenali, dan dimanfaatkan oleh berbagai kalangan.
                </p>

                <div class="manfaat-grid">

                    <article class="manfaat">
                        <span class="ikon">01</span>
                        <h3>Masyarakat</h3>
                        <p>
                            Mengenal sejarah lokal dan perkembangan
                            lingkungan Kota Malang.
                        </p>
                    </article>

                    <article class="manfaat">
                        <span class="ikon">02</span>
                        <h3>Pelajar</h3>
                        <p>
                            Menambah wawasan sejarah sebagai sumber
                            belajar di luar kelas.
                        </p>
                    </article>

                    <article class="manfaat">
                        <span class="ikon">03</span>
                        <h3>Mahasiswa</h3>
                        <p>
                            Mendukung kegiatan pembelajaran dan
                            penyusunan tugas akademik.
                        </p>
                    </article>

                    <article class="manfaat">
                        <span class="ikon">04</span>
                        <h3>Peneliti</h3>
                        <p>
                            Menjadi titik awal penelusuran sumber
                            informasi sejarah lokal.
                        </p>
                    </article>

                </div>

                <div class="tujuan">
                    <strong>Tujuan utama</strong>
                    <p>
                        Melestarikan arsip sejarah dan memperluas akses
                        informasi mengenai Kota Malang.
                    </p>
                </div>

            </div>

            <div class="navigasi-slide">
                <a href="#katalog" class="tombol tombol-terang">
                    ← Kembali
                </a>

                <span class="indikator indikator-terang">
                    04 <span>/ 04</span>
                </span>

                <a href="#sampul" class="tombol tombol-terang">
                    Ke Sampul ↑
                </a>
            </div>

            <p class="footer-slide">
                Violita Dara Pramidiaz | NIM 250911725694 | Offering C
            </p>

        </section>

    </main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
