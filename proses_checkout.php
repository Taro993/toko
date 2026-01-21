<?php
require 'config/database.php';

// Pastikan keranjang tidak kosong
$keranjang = isset($_SESSION['keranjang']) ? $_SESSION['keranjang'] : [];
if (empty($keranjang) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: index.php');
    exit();
}

// Ambil data dari form
$nama_penerima = mysqli_real_escape_string($koneksi, $_POST['nama_penerima']);
$nomor_hp = mysqli_real_escape_string($koneksi, $_POST['nomor_hp']);
$alamat_lengkap = mysqli_real_escape_string($koneksi, $_POST['alamat_lengkap']);
$catatan = mysqli_real_escape_string($koneksi, $_POST['catatan']);
$metode_pembayaran = mysqli_real_escape_string($koneksi, $_POST['metode_pembayaran']);

// Hitung total belanja dari session
$total_belanja = 0;
foreach ($keranjang as $item) {
    $total_belanja += $item['harga'] * $item['jumlah'];
}

// Tentukan status pesanan awal
$status_pesanan = ($metode_pembayaran == 'COD') ? 'Diproses' : 'Menunggu Pembayaran';

// 1. Simpan data ke tabel 'pesanan'
$query_pesanan = "INSERT INTO pesanan (nama_penerima, nomor_hp, alamat_lengkap, catatan, metode_pembayaran, total_belanja, status_pesanan)
                  VALUES ('$nama_penerima', '$nomor_hp', '$alamat_lengkap', '$catatan', '$metode_pembayaran', '$total_belanja', '$status_pesanan')";

if (mysqli_query($koneksi, $query_pesanan)) {
    // Ambil ID pesanan yang baru saja dibuat
    $id_pesanan_baru = mysqli_insert_id($koneksi);

    // 2. Simpan setiap item di keranjang ke tabel 'detail_pesanan'
    foreach ($keranjang as $id_produk => $item) {
        $nama_produk = mysqli_real_escape_string($koneksi, $item['nama_produk']);
        $harga = $item['harga'];
        $jumlah = $item['jumlah'];
        $query_detail = "INSERT INTO detail_pesanan (id_pesanan, id_produk, nama_produk, harga, jumlah)
                         VALUES ('$id_pesanan_baru', '$id_produk', '$nama_produk', '$harga', '$jumlah')";
        mysqli_query($koneksi, $query_detail);
    }

    // 3. Kosongkan keranjang belanja
    unset($_SESSION['keranjang']);

    // 4. Redirect ke halaman sukses
    header('Location: pesanan_sukses.php?id=' . $id_pesanan_baru);
    exit();

} else {
    echo "Error: " . mysqli_error($koneksi);
}