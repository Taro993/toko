<?php
// File ini akan di-include di semua halaman publik
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? htmlspecialchars($info_toko['nama_toko']); ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/custom-style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light sticky-top navbar-custom">
  <div class="container">
    <a class="navbar-brand" href="index.php">
        <strong><?= htmlspecialchars($info_toko['nama_toko']); ?></strong>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"><span></span></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav mx-auto align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link" href="index.php">
            <i class="bi bi-house-heart nav-icon"></i>
            <span>Beranda</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="produk.php">
            <i class="bi bi-grid-1x2 nav-icon"></i>
            <span>Galeri Nada</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="tentang.php">
            <i class="bi bi-people-heart nav-icon"></i>
            <span>Cerita Pengrajin</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="kontak.php">
            <i class="bi bi-chat-dots nav-icon"></i>
            <span>Hubungi Seniman</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="admin/logout.php">
            <span>Login Admin</span>
          </a>
        </li>

      </ul>
      <ul class="navbar-nav align-items-center ms-lg-3 gap-lg-3">
        <li class="nav-item">
            <a href="lacak_pesanan.php" class="btn btn-cta">Cek Status Pesanan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="keranjang.php" aria-label="Lihat keranjang belanja">
            <span class="cart-icon">
                <i class="bi bi-cart"></i>
                <?php 
                  $jumlah_item = isset($_SESSION['keranjang']) ? count($_SESSION['keranjang']) : 0;
                  if ($jumlah_item > 0) {
                    echo '<span class="badge bg-danger rounded-pill cart-badge">' . $jumlah_item . '</span>';
                  }
                ?>
            </span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<main class="container my-5">
