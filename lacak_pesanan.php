<?php
$page_title = 'Lacak Pesanan Anda';
include 'templates/header.php';

// Inisialisasi variabel
$daftar_pesanan = null; 
$pesanan_detail = null; 
$detail_item_pesanan = null; 
$pesan_error = '';

// --- LOGIKA UTAMA ---

// Prioritas 1: Cek apakah ada ID pesanan spesifik di URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_pesanan = $_GET['id'];
    $query_pesanan = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE id_pesanan = '$id_pesanan'");
    if (mysqli_num_rows($query_pesanan) > 0) {
        $pesanan_detail = mysqli_fetch_assoc($query_pesanan);
        $query_detail_item = mysqli_query($koneksi, "SELECT * FROM detail_pesanan WHERE id_pesanan = '$id_pesanan'");
        $detail_item_pesanan = mysqli_fetch_all($query_detail_item, MYSQLI_ASSOC);
    } else {
        $pesan_error = "Pesanan dengan ID tersebut tidak ditemukan.";
    }
}
// Prioritas 2: Cek jika form pencarian disubmit
elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['lacak_pesanan'])) {
    $nomor_pesanan_input = mysqli_real_escape_string($koneksi, $_POST['nomor_pesanan']);
    $nomor_hp_input = mysqli_real_escape_string($koneksi, $_POST['nomor_hp']);
    $id_pesanan = preg_replace('/[^0-9]/', '', $nomor_pesanan_input);

    if (!empty($id_pesanan)) {
        header("Location: lacak_pesanan.php?id=" . $id_pesanan);
        exit();
    } elseif (!empty($nomor_hp_input)) {
        $query_hp = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE nomor_hp = '$nomor_hp_input' ORDER BY tanggal_pesanan DESC");
        $jumlah_hasil = mysqli_num_rows($query_hp);

        if ($jumlah_hasil == 0) {
            $pesan_error = "Tidak ada pesanan yang ditemukan untuk Nomor HP tersebut.";
        } elseif ($jumlah_hasil == 1) {
            $pesanan_tunggal = mysqli_fetch_assoc($query_hp);
            header("Location: lacak_pesanan.php?id=" . $pesanan_tunggal['id_pesanan']);
            exit();
        } else {
            $daftar_pesanan = mysqli_fetch_all($query_hp, MYSQLI_ASSOC);
        }
    } else {
        $pesan_error = "Harap isi Nomor Pesanan atau Nomor HP.";
    }
}
?>

<div class="text-center">
    <h2 class="section-title">Lacak Pesanan Anda</h2>
</div>

<?php if (!$pesanan_detail && !$daftar_pesanan): ?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow-sm mb-5">
            <div class="card-body p-4">
                 <p class="text-center text-muted">Masukkan Nomor Pesanan ATAU Nomor HP Anda untuk melihat status pesanan.</p>
                <form action="lacak_pesanan.php" method="POST">
                    <div class="mb-3">
                        <label for="nomor_pesanan" class="form-label">Nomor Pesanan</label>
                        <input type="text" class="form-control" id="nomor_pesanan" name="nomor_pesanan" placeholder="Contoh: TSE-123">
                    </div>
                    <div class="text-center my-2 fw-bold">ATAU</div>
                    <div class="mb-3">
                        <label for="nomor_hp" class="form-label">Nomor HP</label>
                        <input type="tel" class="form-control" id="nomor_hp" name="nomor_hp" placeholder="Nomor HP yang digunakan saat memesan">
                    </div>
                    <div class="d-grid">
                        <button type="submit" name="lacak_pesanan" class="btn btn-keren">
                            <i class="bi bi-search"></i> Lacak Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>


<?php if ($pesan_error): ?>
    <div class="alert alert-danger text-center"><?= $pesan_error; ?></div>
<?php endif; ?>

<?php if ($daftar_pesanan): ?>
<div class="card shadow-sm">
    <div class="card-header"><h5 class="mb-0">Ditemukan Beberapa Pesanan</h5></div>
    <div class="card-body">
        <p>Berikut adalah daftar pesanan yang terkait dengan nomor HP Anda. Silakan pilih pesanan yang ingin Anda lihat detailnya.</p>
        <div class="table-responsive">
            <table class="table table-hover">
                 <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Tanggal</th>
                        <th>Total Belanja</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar_pesanan as $pesanan_item): ?>
                    <tr>
                        <td class="fw-bold">#TSE-<?= $pesanan_item['id_pesanan']; ?></td>
                        <td><?= date('d M Y', strtotime($pesanan_item['tanggal_pesanan'])); ?></td>
                        <td>Rp <?= number_format($pesanan_item['total_belanja']); ?></td>
                        <td><span class="badge bg-primary"><?= $pesanan_item['status_pesanan']; ?></span></td>
                        <td><a href="lacak_pesanan.php?id=<?= $pesanan_item['id_pesanan']; ?>" class="btn btn-info btn-sm">Lihat Detail</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>


<?php if ($pesanan_detail): ?>
    <div class="card shadow-sm">
        <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Detail Pesanan #TSE-<?= $pesanan_detail['id_pesanan']; ?></h4>
            <a href="lacak_pesanan.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i> Lacak Pesanan Lain</a>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5>Status Saat Ini:</h5>
                    <span class="badge fs-6 <?php 
                        if($pesanan_detail['status_pesanan'] == 'Selesai') echo 'bg-success';
                        elseif($pesanan_detail['status_pesanan'] == 'Dibatalkan') echo 'bg-danger';
                        elseif($pesanan_detail['status_pesanan'] == 'Dikirim') echo 'bg-info';
                        elseif($pesanan_detail['status_pesanan'] == 'Diproses') echo 'bg-primary';
                        else echo 'bg-warning text-dark';
                    ?>">
                        <?= htmlspecialchars($pesanan_detail['status_pesanan']); ?>
                    </span>
                    <hr>
                    <h5>Pembayaran:</h5>
                    <p>Metode: <?= htmlspecialchars($pesanan_detail['metode_pembayaran']); ?></p>
                    <?php if ($pesanan_detail['metode_pembayaran'] == 'Transfer Bank' && $pesanan_detail['status_pesanan'] == 'Menunggu Pembayaran'): ?>
                        <div class="alert alert-warning small">
                            Segera lakukan pembayaran dan unggah bukti transfer Anda.
                        </div>
                        <form action="upload_bukti.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id_pesanan" value="<?= $pesanan_detail['id_pesanan']; ?>">
                            <div class="mb-2">
                                <label for="bukti_pembayaran" class="form-label small">Upload Bukti Baru</label>
                                <input class="form-control form-control-sm" type="file" id="bukti_pembayaran" name="bukti_pembayaran" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm w-100">Kirim Konfirmasi</button>
                        </form>
                    <?php elseif (!empty($pesanan_detail['bukti_pembayaran'])): ?>
                        <p>Bukti pembayaran sudah terkirim.</p>
                    <?php endif; ?>
                </div>
                <div class="col-lg-8">
                    <h5>Rincian Produk:</h5>
                    <ul class="list-group">
                        <?php foreach ($detail_item_pesanan as $item): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= htmlspecialchars($item['nama_produk']); ?> (x<?= $item['jumlah']; ?>)
                            <span>Rp <?= number_format($item['harga'] * $item['jumlah']); ?></span>
                        </li>
                        <?php endforeach; ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center fw-bold">
                            Total Belanja
                            <span>Rp <?= number_format($pesanan_detail['total_belanja']); ?></span>
                        </li>
                    </ul>

                    <h5 class="mt-4">Informasi Pengiriman:</h5>
                    <p class="mb-0"><strong>Penerima:</strong> <?= htmlspecialchars($pesanan_detail['nama_penerima']); ?></p>
                    <p class="mb-0"><strong>Alamat:</strong> <?= nl2br(htmlspecialchars($pesanan_detail['alamat_lengkap'])); ?></p>
                </div>
            </div>
            </div>
    </div>

    <?php
        $nomor_pesanan_lengkap = '#TSE-' . $pesanan_detail['id_pesanan'];
        $pesan_wa = "Halo Admin, saya ingin bertanya mengenai pesanan saya dengan nomor " . $nomor_pesanan_lengkap . ".";
        $link_wa_pesanan = "https://wa.me/qr/CBM7NXTAXLQBK1" . htmlspecialchars($info_toko['nomor_wa']) . "&text=" . urlencode($pesan_wa);
    ?>
    <div class="text-center mt-4">
        <p class="text-muted">Punya pertanyaan mengenai pesanan ini?</p>
        <a href="<?= $link_wa_pesanan; ?>" class="btn btn-success btn-lg" target="_blank">
            <i class="bi bi-whatsapp"></i> Chat Admin Terkait Pesanan Ini
        </a>
    </div>

<?php endif; ?>

<?php include 'templates/footer.php'; ?>