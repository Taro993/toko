<?php
// Mulai session
session_start();

// Pengaturan Database
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'musikku';

// Koneksi ke Database
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek Koneksi
if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

// Fungsi dasar untuk mengambil info toko
function get_info_toko() {
    global $koneksi;
    $query = "SELECT * FROM info_toko WHERE id_info = 1";
    $result = mysqli_query($koneksi, $query);
    return mysqli_fetch_assoc($result);
}

// Ambil info toko untuk digunakan di semua halaman
$info_toko = get_info_toko();
?>