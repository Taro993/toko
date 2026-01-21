<?php
// Pastikan kita selalu memulai session di setiap halaman yang berhubungan dengan keranjang
require 'config/database.php'; // Session sudah dimulai di dalam file ini

// Pastikan ada parameter 'aksi' yang dikirim
if (isset($_GET['aksi'])) {

    switch ($_GET['aksi']) {
        
        // KASUS 1: MENAMBAH PRODUK KE KERANJANG
        case 'tambah':
            if (isset($_POST['id_produk'])) {
                $id_produk = $_POST['id_produk'];
                $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 1;

                // Ambil data produk dari DB untuk memastikan harga dan nama valid
                $query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = '$id_produk'");
                if (mysqli_num_rows($query) > 0) {
                    $produk = mysqli_fetch_assoc($query);

                    // Jika keranjang belum ada, buat keranjang
                    if (!isset($_SESSION['keranjang'])) {
                        $_SESSION['keranjang'] = [];
                    }

                    // Cek apakah produk sudah ada di keranjang
                    if (isset($_SESSION['keranjang'][$id_produk])) {
                        // Jika sudah ada, tambahkan jumlahnya
                        $_SESSION['keranjang'][$id_produk]['jumlah'] += $jumlah;
                    } else {
                        // Jika belum ada, tambahkan sebagai item baru
                        $_SESSION['keranjang'][$id_produk] = [
                            'id_produk'     => $produk['id_produk'],
                            'nama_produk'   => $produk['nama_produk'],
                            'harga'         => $produk['harga'],
                            'gambar'        => $produk['gambar'],
                            'jumlah'        => $jumlah
                        ];
                    }
                    // Beri notifikasi (opsional)
                    $_SESSION['notifikasi'] = "Produk berhasil ditambahkan ke keranjang!";
                }
            }
            // Redirect kembali ke halaman sebelumnya atau halaman keranjang
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit();

        // KASUS 2: MENGUPDATE JUMLAH PRODUK DI KERANJANG
        case 'update':
            if (isset($_POST['jumlah'])) {
                foreach ($_POST['jumlah'] as $id_produk => $jumlah) {
                    if (isset($_SESSION['keranjang'][$id_produk]) && $jumlah > 0) {
                        $_SESSION['keranjang'][$id_produk]['jumlah'] = (int)$jumlah;
                    } elseif ($jumlah <= 0) {
                        // Jika jumlah 0 atau kurang, hapus item
                        unset($_SESSION['keranjang'][$id_produk]);
                    }
                }
                 $_SESSION['notifikasi'] = "Keranjang berhasil diperbarui!";
            }
            header('Location: keranjang.php');
            exit();

        // KASUS 3: MENGHAPUS SATU ITEM DARI KERANJANG
        case 'hapus':
            if (isset($_GET['id'])) {
                $id_produk = $_GET['id'];
                if (isset($_SESSION['keranjang'][$id_produk])) {
                    unset($_SESSION['keranjang'][$id_produk]);
                    $_SESSION['notifikasi'] = "Produk berhasil dihapus dari keranjang!";
                }
            }
            header('Location: keranjang.php');
            exit();

        // KASUS 4: MENGOSONGKAN SELURUH KERANJANG
        case 'kosongkan':
            unset($_SESSION['keranjang']);
            $_SESSION['notifikasi'] = "Keranjang berhasil dikosongkan!";
            header('Location: keranjang.php');
            exit();
    }
} else {
    // Jika tidak ada aksi, redirect ke halaman utama
    header('Location: index.php');
    exit();
}