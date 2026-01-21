<?php
require 'config/database.php';

// Cek apakah ada parameter ID di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id_produk = mysqli_real_escape_string($koneksi, $_GET['id']);

// Ambil data produk berdasarkan ID
$query_detail = "SELECT * FROM produk p JOIN kategori k ON p.id_kategori = k.id_kategori WHERE p.id_produk = '$id_produk'";
$result_detail = mysqli_query($koneksi, $query_detail);

if (mysqli_num_rows($result_detail) == 0) {
    // Jika produk tidak ditemukan, buat halaman error sederhana
    $page_title = 'Produk Tidak Ditemukan';
    include 'templates/header.php';
    echo "<div class='alert alert-danger text-center'>Maaf, produk yang Anda cari tidak ditemukan.</div>";
    echo "<div class='text-center'><a href='index.php' class='btn btn-secondary'>Kembali ke Katalog</a></div>";
    include 'templates/footer.php';
    exit();
}

$produk = mysqli_fetch_assoc($result_detail);
$page_title = htmlspecialchars($produk['nama_produk']); // Set judul halaman
include 'templates/header.php'; // Panggil header setelah punya judul
?>

<div class="row g-5">
    <div class="col-md-6">
        <div class="card border-0">
            <img src="uploads/<?= htmlspecialchars($produk['gambar']); ?>" class="img-fluid rounded shadow-lg" alt="<?= htmlspecialchars($produk['nama_produk']); ?>">
        </div>
    </div>

    <div class="col-md-6">
        <h1 class="fw-bold display-5"><?= htmlspecialchars($produk['nama_produk']); ?></h1>
        <p class="text-muted">
            Kategori: <a href="kategori.php?id=<?= $produk['id_kategori']; ?>" class="text-decoration-none"><?= htmlspecialchars($produk['nama_kategori']); ?></a>
        </p>
        
        <div class="my-4">
            <span class="fs-2 text-success fw-bold">Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></span>
        </div>
        
        <div class="mt-4">
            <h5 class="fw-bold">Deskripsi Produk</h5>
            <p style="text-align: justify;"><?= nl2br(htmlspecialchars($produk['deskripsi'])); ?></p>
        </div>

        <hr class="my-4">

        <form action="keranjang_aksi.php?aksi=tambah" method="POST">
            <input type="hidden" name="id_produk" value="<?= $produk['id_produk']; ?>">
            <div class="row align-items-center g-3">
                <div class="col-md-4">
                    <label for="jumlah" class="form-label">Jumlah:</label>
                    <input type="number" class="form-control" id="jumlah" name="jumlah" value="1" min="1" max="<?= $produk['stok'] > 0 ? $produk['stok'] : '99'; ?>">
                </div>
                <div class="col-md-8">
                    <label class="form-label invisible">Aksi</label> <div class="d-grid">
                        <button type="submit" class="btn btn-keren btn-lg">
                            <i class="bi bi-cart-plus-fill"></i> Tambah ke Keranjang
                        </button>
                    </div>
                </div>
            </div>
        </form>
        </div>
</div>

<div class="mt-5">
    <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Katalog</a>
</div>

<?php include 'templates/footer.php'; ?>