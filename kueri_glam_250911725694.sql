-- kueri_glam_250911725694.sql
-- Arsip Digital Sejarah Kota Malang | Violita Dara Pramidiaz | 250911725694 | Offering C

-- ===== A. SETUP BASIS DATA =====
CREATE DATABASE IF NOT EXISTS glam_malang CHARACTER SET utf8mb4;
USE glam_malang;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS minat_anggota, topik_minat, detail_akses, akses,
                     koleksi, jenis_koleksi, anggota, kategori_anggota;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE kategori_anggota (
    id_kategori   INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(40) NOT NULL
);

CREATE TABLE anggota (
    id_anggota     INT PRIMARY KEY AUTO_INCREMENT,
    nama           VARCHAR(60) NOT NULL,
    email          VARCHAR(80) NOT NULL,
    tgl_lahir      DATE        NOT NULL,
    telepon        VARCHAR(15) NOT NULL,
    id_kategori_fk INT         NOT NULL,
    FOREIGN KEY (id_kategori_fk) REFERENCES kategori_anggota(id_kategori)
);

CREATE TABLE jenis_koleksi (
    id_jenis   INT PRIMARY KEY AUTO_INCREMENT,
    nama_jenis VARCHAR(30) NOT NULL
);

CREATE TABLE koleksi (
    kode_koleksi INT PRIMARY KEY,
    judul        VARCHAR(80) NOT NULL,
    deskripsi    VARCHAR(200),
    nama_file    VARCHAR(50),
    id_jenis_fk  INT NOT NULL,
    FOREIGN KEY (id_jenis_fk) REFERENCES jenis_koleksi(id_jenis)
);

CREATE TABLE akses (
    no_akses      INT PRIMARY KEY AUTO_INCREMENT,
    tgl_akses     DATE NOT NULL,
    keperluan     VARCHAR(300),
    id_anggota_fk INT  NOT NULL,
    FOREIGN KEY (id_anggota_fk) REFERENCES anggota(id_anggota)
);

CREATE TABLE detail_akses (
    no_akses_fk     INT NOT NULL,
    kode_koleksi_fk INT NOT NULL,
    PRIMARY KEY (no_akses_fk, kode_koleksi_fk),
    FOREIGN KEY (no_akses_fk)     REFERENCES akses(no_akses),
    FOREIGN KEY (kode_koleksi_fk) REFERENCES koleksi(kode_koleksi)
);

CREATE TABLE topik_minat (
    id_minat   INT PRIMARY KEY AUTO_INCREMENT,
    nama_minat VARCHAR(40) NOT NULL
);

CREATE TABLE minat_anggota (
    id_anggota_fk INT NOT NULL,
    id_minat_fk   INT NOT NULL,
    PRIMARY KEY (id_anggota_fk, id_minat_fk),
    FOREIGN KEY (id_anggota_fk) REFERENCES anggota(id_anggota),
    FOREIGN KEY (id_minat_fk)   REFERENCES topik_minat(id_minat)
);

-- ===== DATA SAMPEL =====
INSERT INTO kategori_anggota (nama_kategori) VALUES
('Mahasiswa / Pelajar'), ('Peneliti / Dosen'), ('Masyarakat Umum');

INSERT INTO jenis_koleksi (nama_jenis) VALUES ('Arsip foto'), ('Peta');

INSERT INTO topik_minat (nama_minat) VALUES
('Foto Sejarah'), ('Peta dan Denah Kota'), ('Bangunan dan Kawasan Bersejarah'),
('Budaya dan Tradisi'), ('Candi dan Situs Sejarah');

INSERT INTO koleksi (kode_koleksi, judul, deskripsi, nama_file, id_jenis_fk) VALUES
(1,  'Foto Sejarah Kota Malang', 'Foto sejarah dan perkembangan Kota Malang.', 'foto-malang.jpg', 1),
(2,  'Tugu Malang', 'Ikon pusat kota di Alun-alun Bundar.', 'tugu-malang.jpg', 1),
(3,  'Peta dan Denah Kota', 'Peta lama tata ruang kota.', 'peta-malang.jpg', 2),
(4,  'Bangunan Bersejarah', 'Bangunan lama bernilai sejarah.', 'bangunan-malang.jpg', 1),
(5,  'Museum Brawijaya', 'Museum perjuangan dan kemiliteran.', 'museum-brawijaya.jpg', 1),
(6,  'Budaya dan Tradisi', 'Kesenian, adat, dan tradisi Malang.', 'budaya-malang.jpg', 1),
(7,  'Kawasan Alun-alun dan Pusat Kota', 'Perubahan wajah pusat kota.', 'alun-alun-malang.jpg', 1),
(8,  'Transportasi dan Stasiun', 'Sarana transportasi di Malang.', 'stasiun-malang.jpg', 1),
(9,  'Candi Singosari', 'Peninggalan masa kerajaan.', 'candi-singosari.jpg', 1),
(10, 'Kayutangan Heritage', 'Kawasan kota lama tempo dulu.', 'kayutangan-malang.jpg', 1);

INSERT INTO anggota (nama, email, tgl_lahir, telepon, id_kategori_fk) VALUES
('Violita Dara Pramidiaz', 'violita@example.com', '2005-03-14', '081234567890', 1),
('Rina Aprilia',           'rina@example.com',    '2004-08-02', '081298765432', 1),
('Dr. Bambang Santoso',    'bambang@example.com', '1978-11-21', '081355511122', 2),
('Siti Nurhaliza',         'siti@example.com',    '1990-05-09', '082144433322', 3),
('Andi Wijaya',            'andi@example.com',    '2002-01-30', '085233344455', 1);

INSERT INTO minat_anggota (id_anggota_fk, id_minat_fk) VALUES
(1,1),(1,3),(2,4),(3,2),(3,5),(4,4),(5,1);

INSERT INTO akses (tgl_akses, keperluan, id_anggota_fk) VALUES
('2026-11-02', 'Tugas kuliah sejarah Alun-alun', 1),
('2026-11-05', 'Referensi penelitian tata kota',  3),
('2026-11-10', 'Wisata edukasi',                  4),
('2026-11-15', 'Tugas kuliah budaya Malang',      2),
('2026-11-20', 'Bahan presentasi',                5);

INSERT INTO detail_akses (no_akses_fk, kode_koleksi_fk) VALUES
(1,7),(1,2),(2,3),(2,4),(3,9),(3,5),(4,6),(5,10);

-- ===== OPTIMASI: indeks pada kolom yang sering difilter/diurutkan (Crummitt, 2022) =====
CREATE INDEX idx_akses_tgl ON akses (tgl_akses);
CREATE INDEX idx_koleksi_judul ON koleksi (judul);

-- ===== B. KUERI =====

-- Kueri 1: PROJECT dan JOIN (katalog koleksi beserta jenisnya)
SELECT k.kode_koleksi, k.judul, j.nama_jenis
FROM koleksi k
JOIN jenis_koleksi j ON k.id_jenis_fk = j.id_jenis
ORDER BY k.kode_koleksi ASC;

-- Kueri 2: WHERE, ORDER BY, LIMIT (5 koleksi arsip foto, urut judul)
SELECT k.kode_koleksi, k.judul, k.nama_file
FROM koleksi k
JOIN jenis_koleksi j ON k.id_jenis_fk = j.id_jenis
WHERE j.nama_jenis = 'Arsip foto'
ORDER BY k.judul ASC
LIMIT 5;

-- Kueri 3: JOIN dan WHERE (anggota berkategori mahasiswa)
SELECT a.id_anggota, a.nama, a.email, kt.nama_kategori
FROM anggota a
JOIN kategori_anggota kt ON a.id_kategori_fk = kt.id_kategori
WHERE kt.nama_kategori = 'Mahasiswa / Pelajar'
ORDER BY a.nama ASC;

-- Kueri 4: JOIN 4 tabel (5 riwayat akses terbaru)
SELECT ak.tgl_akses, a.nama, k.judul
FROM akses ak
JOIN anggota a      ON ak.id_anggota_fk  = a.id_anggota
JOIN detail_akses d ON d.no_akses_fk     = ak.no_akses
JOIN koleksi k      ON d.kode_koleksi_fk = k.kode_koleksi
WHERE ak.tgl_akses >= '2026-11-01'
ORDER BY ak.tgl_akses DESC
LIMIT 5;