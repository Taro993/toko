<?php
$page_title = 'Checkout';
include 'templates/header.php';

// Pastikan keranjang tidak kosong
$keranjang = isset($_SESSION['keranjang']) ? $_SESSION['keranjang'] : [];
if (empty($keranjang)) {
    header('Location: keranjang.php');
    exit();
}

// Hitung total belanja
$total_belanja = 0;
foreach ($keranjang as $item) {
    $total_belanja += $item['harga'] * $item['jumlah'];
}
?>

<h2 class="section-title">Checkout</h2>
<div class="row g-5">
    <div class="col-md-5 col-lg-4 order-md-last">
        <h4 class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-primary">Ringkasan Belanja</span>
            <span class="badge bg-primary rounded-pill"><?= count($keranjang); ?></span>
        </h4>
        <ul class="list-group mb-3">
            <?php foreach ($keranjang as $item): ?>
            <li class="list-group-item d-flex justify-content-between lh-sm">
                <div>
                    <h6 class="my-0"><?= htmlspecialchars($item['nama_produk']); ?></h6>
                    <small class="text-muted">Jumlah: <?= $item['jumlah']; ?></small>
                </div>
                <span class="text-muted">Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.'); ?></span>
            </li>
            <?php endforeach; ?>
            <li class="list-group-item d-flex justify-content-between">
                <span>Total (IDR)</span>
                <strong>Rp <?= number_format($total_belanja, 0, ',', '.'); ?></strong>
            </li>
        </ul>
    </div>

    <div class="col-md-7 col-lg-8">
        <h4 class="mb-3">Alamat Pengiriman</h4>
        <form action="proses_checkout.php" method="POST">
            <div class="row g-3">
                <div class="col-12">
                    <label for="nama_penerima" class="form-label">Nama Lengkap Penerima</label>
                    <input type="text" class="form-control" id="nama_penerima" name="nama_penerima" required>
                </div>
                <div class="col-12">
                    <label for="nomor_hp" class="form-label">Nomor HP (WhatsApp Aktif)</label>
                    <input type="tel" class="form-control" id="nomor_hp" name="nomor_hp" required>
                </div>
                <div class="col-12">
                    <label for="alamat_lengkap" class="form-label">Alamat Lengkap</label>
                    <textarea class="form-control" id="alamat_lengkap" name="alamat_lengkap" rows="3" required></textarea>
                </div>
                <div class="col-12">
                    <label for="catatan" class="form-label">Catatan untuk Penjual (Opsional)</label>
                    <textarea class="form-control" id="catatan" name="catatan" rows="2"></textarea>
                </div>
            </div>

            <hr class="my-4">

            <h4 class="mb-3">Metode Pembayaran</h4>
            <div class="my-3">
                <div class="form-check">
                    <input id="cod" name="metode_pembayaran" type="radio" class="form-check-input" value="COD" required>
                    <label class="form-check-label" for="cod">Bayar di Tempat (COD)</label>
                </div>
                <div class="form-check">
                    <input id="transfer" name="metode_pembayaran" type="radio" class="form-check-input" value="Transfer Bank" required>
                    <label class="form-check-label" for="transfer">Transfer Bank (Verifikasi Manual)</label>
                </div>
            </div>

            <hr class="my-4">

            <button class="w-100 btn btn-keren btn-lg" type="submit">
                <i class="bi bi-bag-check-fill"></i> Buat Pesanan
            </button>
        </form>
    </div>
</div>


<?php include 'templates/footer.php'; ?>