<?php
require '../config/database.php';

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['id_admin'])) {
    header('Location: login.php');
    exit();
}

// Pastikan ada ID yang dikirim
if (!isset($_GET['id'])) {
    header('Location: testimoni_data.php');
    exit();
}

$id = $_GET['id'];

// Ambil nama file foto dari database sebelum menghapus record
$query_select = "SELECT foto_pelanggan FROM testimoni WHERE id_testimoni = $id";
$result_select = mysqli_query($koneksi, $query_select);
if ($testimoni = mysqli_fetch_assoc($result_select)) {
    $foto_untuk_dihapus = $testimoni['foto_pelanggan'];

    // Query untuk menghapus data testimoni dari database
    $query_delete = "DELETE FROM testimoni WHERE id_testimoni = $id";

    if (mysqli_query($koneksi, $query_delete)) {
        // Jika record database berhasil dihapus, hapus juga file fotonya dari server
        if (!empty($foto_untuk_dihapus) && file_exists('../uploads/testimoni/' . $foto_untuk_dihapus)) {
            unlink('../uploads/testimoni/' . $foto_untuk_dihapus);
        }
        echo "<script>alert('Testimoni berhasil dihapus.'); window.location.href='testimoni_data.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus testimoni.'); window.location.href='testimoni_data.php';</script>";
    }
} else {
    echo "<script>alert('Testimoni tidak ditemukan.'); window.location.href='testimoni_data.php';</script>";
}
?>