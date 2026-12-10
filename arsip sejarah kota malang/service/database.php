<?php
// service/database.php - koneksi basis data terpusat (mysqli)
$koneksi = mysqli_connect('localhost', 'root', '', 'arsip_malang');

if (!$koneksi) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($koneksi, 'utf8mb4');