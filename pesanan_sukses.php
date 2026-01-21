<?php
$page_title = 'Pesanan Berhasil';
include 'templates/header.php';

// Cek apakah ada ID pesanan di URL
if (!isset($_GET['id'])) {
    // Jika tidak ada ID, redirect ke halaman utama
    echo "<div class='alert alert-danger text-center'>ID Pesanan tidak ditemukan.</div>";
    include 'templates/footer.php';
    exit();
}

$id_pesanan = (int)$_GET['id'];

// Ambil data pesanan dari database
$query = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE id_pesanan = '$id_pesanan'");
if(mysqli_num_rows($query) == 0) {
    echo "<div class='alert alert-danger text-center'>Pesanan tidak ditemukan.</div>";
    include 'templates/footer.php';
    exit();
}

$pesanan = mysqli_fetch_assoc($query);

// Variabel untuk informasi rekening (ganti dengan data Anda)
$nama_bank = "BCA (Bank Central Asia)";
$nomor_rekening = "1234567890";
$atas_nama = "Musik Ku";
?>

<div class="container my-5 text-center">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-body p-4 p-md-5">
            <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
            <h2 class="card-title mt-3">Terima Kasih!</h2>
            <p class="lead">Pesanan Anda dengan nomor <strong class="bg-warning px-2 py-1 rounded">#TSE-<?= $id_pesanan; ?></strong> telah kami terima.</p>
<p class="text-muted">Harap simpan nomor pesanan Anda. Anda dapat menggunakannya untuk melacak status pesanan di halaman <a href="lacak_pesanan.php">Lacak Pesanan</a>.</p>
            <hr>

            <?php if ($pesanan['metode_pembayaran'] == 'COD'): ?>
                <p>Tim kami akan segera memproses pesanan Anda. Mohon siapkan pembayaran tunai sejumlah <strong>Rp <?= number_format($pesanan['total_belanja'], 0, ',', '.'); ?></strong> saat kurir kami tiba.</p>
                <p>Kami akan menghubungi Anda melalui Nomor HP yang terdaftar untuk konfirmasi pengiriman.</p>

            <?php else: // JIKA METODE PEMBAYARAN TRANSFER BANK ?>
                <p>Silakan lakukan pembayaran sejumlah <strong>Rp <?= number_format($pesanan['total_belanja'], 0, ',', '.'); ?></strong> ke rekening berikut:</p>
                <div class="alert alert-info text-start">
                    <strong><?= $nama_bank; ?></strong><br>
                    Nomor Rekening: <strong><?= $nomor_rekening; ?></strong><br>
                    Atas Nama: <strong><?= $atas_nama; ?></strong>
                </div>
                <p class="mt-3">Setelah melakukan transfer, mohon unggah bukti pembayaran Anda melalui formulir di bawah ini agar pesanan dapat segera kami proses.</p>

                <hr>
                <h5 class="mb-3">Konfirmasi Pembayaran</h5>
                
                <?php if (!empty($pesanan['bukti_pembayaran'])): ?>
                    <div class="alert alert-success">
                        <i class="bi bi-patch-check-fill"></i> Anda sudah mengunggah bukti pembayaran. Kami akan segera memverifikasinya.
                        <br><br>
                        <img src="uploads/bukti/<?= htmlspecialchars($pesanan['bukti_pembayaran']); ?>" class="img-fluid rounded" alt="Bukti Pembayaran">
                    </div>
                <?php else: ?>
                    <form action="upload_bukti.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id_pesanan" value="<?= $id_pesanan; ?>">
                        <div class="mb-3">
                            <label for="bukti_pembayaran" class="form-label">Upload File Bukti Pembayaran</label>
                            <input class="form-control" type="file" id="bukti_pembayaran" name="bukti_pembayaran" accept="image/*" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-upload"></i> Kirim Konfirmasi
                            </button>
                        </div>
                    </form>
                <?php endif; ?>

            <?php endif; ?>

            <div class="mt-4">
                <a href="index.php" class="btn btn-outline-secondary">Kembali ke Halaman Utama</a>
            </div>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
