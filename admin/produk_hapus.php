<?php
require '../config/database.php';

// Cek sesi login
if (!isset($_SESSION['id_admin'])) {
    header('Location: login.php');
    exit();
}

// Cek ID
if (!isset($_GET['id'])) {
    header('Location: produk_data.php');
    exit();
}

$id = $_GET['id'];

// Ambil nama file gambar untuk dihapus dari folder
$query_select = "SELECT gambar FROM produk WHERE id_produk = $id";
$result = mysqli_query($koneksi, $query_select);
if ($row = mysqli_fetch_assoc($result)) {
    $gambar_untuk_dihapus = $row['gambar'];

    // Hapus record dari database
    $query_delete = "DELETE FROM produk WHERE id_produk = $id";
    if (mysqli_query($koneksi, $query_delete)) {
        // Jika record berhasil dihapus, hapus juga file gambarnya
        if ($gambar_untuk_dihapus != 'default.jpg' && file_exists('../uploads/' . $gambar_untuk_dihapus)) {
            unlink('../uploads/' . $gambar_untuk_dihapus);
        }
        echo "<script>alert('Produk berhasil dihapus.'); window.location.href='produk_data.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus produk.'); window.location.href='produk_data.php';</script>";
    }
} else {
    echo "<script>alert('Produk tidak ditemukan.'); window.location.href='produk_data.php';</script>";
}
?>