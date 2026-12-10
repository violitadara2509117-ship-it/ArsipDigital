-- =====================================================
-- Database: arsip_malang (versi lengkap: koleksi, pengguna, admin)
-- Cara pakai: phpMyAdmin > tab Import > pilih file ini > Import
-- PERHATIAN: semua tabel lama dihapus lalu dibuat ulang.
-- =====================================================

CREATE DATABASE IF NOT EXISTS arsip_malang
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE arsip_malang;

DROP TABLE IF EXISTS pendaftar;
DROP TABLE IF EXISTS pengguna;
DROP TABLE IF EXISTS admin;
DROP TABLE IF EXISTS koleksi;

-- Tabel koleksi
CREATE TABLE koleksi (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    judul            VARCHAR(150) NOT NULL,
    jenis            VARCHAR(50)  NOT NULL,
    lokasi           VARCHAR(150) NOT NULL DEFAULT 'Kota Malang, Jawa Timur',
    ringkasan        VARCHAR(255) NOT NULL,
    deskripsi        TEXT         NOT NULL,
    gambar           VARCHAR(150) NOT NULL,
    sumber           VARCHAR(150) NOT NULL DEFAULT 'Dokumentasi sejarah (perlu dilengkapi)',
    nomor_inventaris VARCHAR(20)  NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel pengguna (akun yang mendaftar lewat formulir)
CREATE TABLE pengguna (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama        VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL,
    password    VARCHAR(255) NOT NULL,
    telepon     VARCHAR(20)  NULL,
    tanggal     DATE         NOT NULL,
    keperluan   VARCHAR(30)  NOT NULL,
    pesan       TEXT         NULL,
    dibuat_pada TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uk_pengguna_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel admin
CREATE TABLE admin (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username    VARCHAR(50)  NOT NULL,
    password    VARCHAR(255) NOT NULL,
    nama        VARCHAR(100) NOT NULL,
    dibuat_pada TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uk_admin_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun admin: username admin / password admin123
INSERT INTO admin (username, password, nama) VALUES
('admin', '$2y$10$ONsLBfTk/HqFYW94CtMdY..FoVQyiVSNaNkwFXFh4IyMmFNy52wJe', 'Administrator');

-- Akun pengguna contoh untuk demo: demo@gmail.com / demo123
INSERT INTO pengguna (nama, email, password, telepon, tanggal, keperluan, pesan) VALUES
('Pengguna Demo', 'demo@gmail.com', '$2y$10$Z5eChDa2EViMF5/IH6rcwutqopW/RPKSc85IimOwJfUetFpimZ2cW', NULL, CURDATE(), 'Pembelajaran', NULL);

-- Data awal koleksi
INSERT INTO koleksi (judul, jenis, lokasi, ringkasan, deskripsi, gambar, nomor_inventaris) VALUES
('Foto Sejarah Kota Malang', 'Arsip foto', 'Kota Malang, Jawa Timur',
 'Koleksi foto yang menggambarkan sejarah dan perkembangan Kota Malang.',
 'Koleksi ini dirancang untuk menyimpan dan memperkenalkan dokumentasi visual yang berkaitan dengan sejarah Kota Malang. Informasi lebih lanjut dapat dilengkapi berdasarkan sumber arsip yang benar-benar tersedia.',
 'sampul arsip.jpg', 'ADM-001'),

('Tugu Malang', 'Arsip foto', 'Kota Malang, Jawa Timur',
 'Ikon pusat Kota Malang yang berada di kawasan Alun-alun Bundar.',
 'Koleksi ini dirancang untuk memperkenalkan Tugu Malang sebagai ikon pusat Kota Malang yang berada di kawasan Alun-alun Bundar. Keterangan rinci dilengkapi sesuai sumber yang tersedia.',
 'tugu malang.jpg', 'ADM-002'),

('Peta dan Denah Kota', 'Peta', 'Kota Malang, Jawa Timur',
 'Peta dan denah lama yang memperlihatkan perkembangan tata ruang kota.',
 'Koleksi ini dirancang untuk memperlihatkan perkembangan tata ruang dan wilayah Kota Malang melalui peta dan denah lama. Keterangan rinci dilengkapi sesuai sumber yang tersedia.',
 'peta.jpg', 'ADM-003'),

('Bangunan Bersejarah', 'Arsip foto', 'Kota Malang, Jawa Timur',
 'Dokumentasi bangunan lama yang bernilai sejarah dan arsitektur.',
 'Koleksi ini dirancang untuk mendokumentasikan bangunan lama di Kota Malang yang memiliki nilai sejarah dan arsitektur. Nama bangunan dan keterangannya dilengkapi sesuai sumber yang tersedia.',
 'bangunan bersejarah.jpg', 'ADM-004'),

('Museum Brawijaya', 'Arsip foto', 'Kota Malang, Jawa Timur',
 'Museum sejarah perjuangan dan kemiliteran di Kota Malang.',
 'Koleksi ini dirancang untuk memperkenalkan Museum Brawijaya sebagai museum sejarah perjuangan dan kemiliteran yang berada di Kota Malang. Keterangan rinci dilengkapi sesuai sumber yang tersedia.',
 'museum brawijaya.jpg', 'ADM-005'),

('Budaya dan Tradisi', 'Arsip foto', 'Kota Malang, Jawa Timur',
 'Dokumentasi kesenian, adat, dan tradisi masyarakat Malang.',
 'Koleksi ini dirancang untuk mendokumentasikan kesenian, adat, dan tradisi masyarakat Malang. Keterangan rinci dilengkapi sesuai sumber yang tersedia.',
 'tari topeng.jpg', 'ADM-006'),

('Kawasan Alun-alun dan Pusat Kota', 'Arsip foto', 'Kota Malang, Jawa Timur',
 'Perubahan wajah kawasan pusat Kota Malang dari masa ke masa.',
 'Koleksi ini dirancang untuk memperlihatkan perubahan wajah kawasan pusat Kota Malang dari masa lampau. Keterangan rinci dilengkapi sesuai sumber yang tersedia.',
 'alun alun kota malang.jpg', 'ADM-007'),

('Transportasi dan Stasiun', 'Arsip foto', 'Kota Malang, Jawa Timur',
 'Arsip sarana transportasi dan perkembangannya di Kota Malang.',
 'Koleksi ini dirancang untuk memuat arsip tentang sarana transportasi dan perkembangannya di Kota Malang. Keterangan rinci dilengkapi sesuai sumber yang tersedia.',
 'transportasi.jpg', 'ADM-008'),

('Candi Singosari', 'Arsip foto', 'Singosari, Kabupaten Malang, Jawa Timur',
 'Peninggalan sejarah di wilayah Malang dari masa kerajaan.',
 'Koleksi ini dirancang untuk mendokumentasikan Candi Singosari sebagai peninggalan sejarah di wilayah Malang. Keterangan rinci dilengkapi sesuai sumber yang tersedia.',
 'candi singosari.jpg', 'ADM-009'),

('Kayutangan Heritage', 'Arsip foto', 'Kota Malang, Jawa Timur',
 'Kawasan kota lama dengan suasana tempo dulu.',
 'Koleksi ini dirancang untuk menggambarkan kawasan Kayutangan sebagai kawasan kota lama yang masih mempertahankan suasana tempo dulu. Keterangan rinci dilengkapi sesuai sumber yang tersedia.',
 'kayutangan.jpg', 'ADM-010');
