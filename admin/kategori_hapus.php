<?php
// Memanggil file koneksi database
require '../config/database.php';

// Mengecek apakah admin sudah login
if (!isset($_SESSION['id_admin'])) {
    // Jika belum login, arahkan ke halaman login
    header('Location: login.php');
    exit();
}

// Mengecek apakah parameter ID kategori ada di URL
if (!isset($_GET['id'])) {
    // Jika tidak ada ID, kembali ke halaman data kategori
    header('Location: kategori_data.php');
    exit();
}

// Mengambil ID kategori dari URL
$id = $_GET['id'];

// Query untuk menghapus kategori berdasarkan ID
// ON DELETE CASCADE akan menghapus semua produk terkait secara otomatis
$query = "DELETE FROM kategori WHERE id_kategori = $id";

// Menjalankan query hapus
if (mysqli_query($koneksi, $query)) {

    // Jika berhasil, tampilkan alert sukses dan redirect
    echo "<script>
            alert('Kategori dan semua produk terkait berhasil dihapus.');
            window.location.href='kategori_data.php';
          </script>";

} else {

    // Jika gagal, tampilkan alert error dan redirect
    echo "<script>
            alert('Gagal menghapus kategori.');
            window.location.href='kategori_data.php';
          </script>";
}
?>
