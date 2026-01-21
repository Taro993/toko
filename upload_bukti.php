<?php
require 'config/database.php';

// Pastikan request adalah POST dan ada file yang diunggah
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['bukti_pembayaran'])) {
    
    $id_pesanan = (int)$_POST['id_pesanan'];

    // Proses upload file
    $file = $_FILES['bukti_pembayaran'];
    $nama_file = $file['name'];
    $lokasi_tmp = $file['tmp_name'];
    $error = $file['error'];

    // Cek apakah tidak ada error saat upload
    if ($error === 0) {
        $folder_tujuan = 'uploads/bukti/';
        
        // Buat nama file unik untuk menghindari duplikat
        $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
        $nama_file_unik = 'bukti-' . $id_pesanan . '-' . time() . '.' . $ekstensi;
        $lokasi_simpan = $folder_tujuan . $nama_file_unik;

        // Pindahkan file ke folder tujuan
        if (move_uploaded_file($lokasi_tmp, $lokasi_simpan)) {
            // Jika berhasil, update nama file di database dan ubah status
            $query_update = "UPDATE pesanan 
                             SET bukti_pembayaran = '$nama_file_unik', status_pesanan = 'Menunggu Verifikasi' 
                             WHERE id_pesanan = '$id_pesanan'";
            
            if (mysqli_query($koneksi, $query_update)) {
                // Redirect kembali ke halaman sukses dengan pesan
                header('Location: pesanan_sukses.php?id=' . $id_pesanan . '&status=upload_sukses');
                exit();
            } else {
                echo "Gagal memperbarui database.";
            }
        } else {
            echo "Gagal memindahkan file yang diunggah.";
        }
    } else {
        echo "Terjadi error saat mengunggah file. Error code: " . $error;
    }
} else {
    // Jika akses tidak sah, redirect ke halaman utama
    header('Location: index.php');
    exit();
}