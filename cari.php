<?php
require 'config/database.php';

if (!isset($_GET['q']) || empty($_GET['q'])) {
    header("Location: index.php");
    exit();
}

$keyword = mysqli_real_escape_string($koneksi, $_GET['q']);
$page_title = 'Hasil Pencarian untuk "' . htmlspecialchars($keyword) . '"';
include 'templates/header.php';

// Query pencarian produk
$query_cari = "SELECT * FROM produk p JOIN kategori k ON p.id_kategori = k.id_kategori 
               WHERE p.nama_produk LIKE '%$keyword%' OR p.deskripsi LIKE '%$keyword%'
               ORDER BY id_produk DESC";
$result_cari = mysqli_query($koneksi, $query_cari);
?>

<h2 class="section-title">Hasil Pencarian untuk: "<?= htmlspecialchars($keyword); ?>"</h2>

<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
    <?php if(mysqli_num_rows($result_cari) > 0): ?>
        <?php while ($produk = mysqli_fetch_assoc($result_cari)): ?>
            <div class="col">
                <div class="card h-100 produk-card">
                    <a href="detail_produk.php?id=<?= $produk['id_produk']; ?>">
                        <img src="uploads/<?= htmlspecialchars($produk['gambar']); ?>" class="card-img-top" alt="<?= htmlspecialchars($produk['nama_produk']); ?>">
                    </a>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($produk['nama_produk']); ?></h5>
                        <p class="card-text text-muted small"><?= htmlspecialchars($produk['nama_kategori']); ?></p>
                        <h6 class="card-subtitle mt-auto mb-2 fw-bold text-success">Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></h6>
                    </div>
                    <div class="card-footer p-3 bg-white border-top-0">
                        <?php
                            $pesan_wa = "Halo, saya tertarik dengan produk " . htmlspecialchars($produk['nama_produk']) . " (Harga: Rp " . number_format($produk['harga'], 0, ',', '.') . "). Apakah stok masih tersedia?";
                            $pesan_wa_encoded = urlencode($pesan_wa);
                            $link_wa = "https://wa.me/qr/CBM7NXTAXLQBK1" . htmlspecialchars($info_toko['nomor_wa']) . "&text=" . $pesan_wa_encoded;
                        ?>
                        <a href="<?= $link_wa; ?>" class="btn btn-whatsapp w-100" target="_blank">
                            <i class="bi bi-whatsapp"></i> Pesan Sekarang
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-warning text-center">
                <h4 class="alert-heading">Produk Tidak Ditemukan</h4>
                <p>Maaf, produk yang Anda cari dengan kata kunci "<?= htmlspecialchars($keyword); ?>" tidak dapat kami temukan. Silakan coba dengan kata kunci lain.</p>
            </div>
        </div>
    <?php endif; ?>
</div>


<?php include 'templates/footer.php'; ?>