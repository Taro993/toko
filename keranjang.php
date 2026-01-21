<?php
$page_title = 'Keranjang Belanja';
include 'templates/header.php';

$keranjang = isset($_SESSION['keranjang']) ? $_SESSION['keranjang'] : [];
$total_harga = 0;
?>

<div class="text-center">
    <h2 class="section-title">Keranjang Belanja Anda</h2>
</div>


<?php 
// Menampilkan notifikasi jika ada (misalnya setelah update keranjang)
if(isset($_SESSION['notifikasi'])){
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">' 
            . $_SESSION['notifikasi'] . 
         '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    unset($_SESSION['notifikasi']); // Hapus notifikasi setelah ditampilkan
}
?>

<?php if (empty($keranjang)): ?>
    <div class="alert alert-warning text-center mt-4">
        <i class="bi bi-cart-x fs-1"></i>
        <h4 class="alert-heading mt-2">Keranjang Anda Kosong</h4>
        <hr>
        <a href="index.php" class="btn btn-keren">Mulai Belanja</a>
    </div>
<?php else: ?>
    <form action="keranjang_aksi.php?aksi=update" method="POST">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th scope="col" colspan="2">Produk</th>
                        <th scope="col">Harga Satuan</th>
                        <th scope="col" style="width: 15%;">Jumlah</th>
                        <th scope="col">Subtotal</th>
                        <th scope="col">Hapus</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($keranjang as $id_produk => $item): ?>
                        <?php 
                            $subtotal = $item['harga'] * $item['jumlah'];
                            $total_harga += $subtotal;
                        ?>
                        <tr>
                            <td style="width: 100px;">
                                <img src="uploads/<?= htmlspecialchars($item['gambar']); ?>" alt="<?= htmlspecialchars($item['nama_produk']); ?>" class="img-fluid rounded">
                            </td>
                            <td class="text-start">
                                <?= htmlspecialchars($item['nama_produk']); ?>
                            </td>
                            <td>Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                            <td>
                                <input type="number" name="jumlah[<?= $id_produk ?>]" class="form-control text-center" value="<?= $item['jumlah']; ?>" min="1">
                            </td>
                            <td class="fw-bold">Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                            <td>
                                <a href="keranjang_aksi.php?aksi=hapus&id=<?= $id_produk ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin ingin menghapus item ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap-reverse">
            <div class="mb-2">
                <button type="submit" class="btn btn-secondary">
                    <i class="bi bi-arrow-clockwise"></i> Perbarui Keranjang
                </button>
                <a href="keranjang_aksi.php?aksi=kosongkan" class="btn btn-outline-danger" onclick="return confirm('Anda yakin ingin mengosongkan keranjang?')">Kosongkan Keranjang</a>
            </div>
            <h4 class="mb-2">Total Belanja: <span class="text-success fw-bold">Rp <?= number_format($total_harga, 0, ',', '.'); ?></span></h4>
        </div>
    </form>
    <hr>
    <div class="d-flex justify-content-between mt-4">
        <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Lanjut Belanja</a>
        <a href="checkout.php" class="btn btn-keren btn-lg">
            Lanjutkan ke Pembayaran <i class="bi bi-arrow-right"></i>
        </a>
    </div>

<?php endif; ?>

<?php include 'templates/footer.php'; ?>