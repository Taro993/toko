<?php
// Judul halaman detail pesanan
$page_title = 'Detail Pesanan';

// Memanggil header admin (session, koneksi database, navbar, dll)
include 'templates/header.php';


// ====================
// BAGIAN 1: VALIDASI & PENGAMBILAN ID
// ====================

// Mengecek apakah ID pesanan ada dan valid
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID Pesanan tidak valid.</div>";
    include 'templates/footer.php';
    exit();
}

// Menyimpan ID pesanan dari URL
$id_pesanan = $_GET['id'];


// ====================
// BAGIAN 2: UPDATE STATUS PESANAN
// ====================

// Variabel pesan hasil update status
$pesan_update = '';

// Mengecek apakah form update status disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {

    // Mengamankan status baru dari form
    $status_baru = mysqli_real_escape_string($koneksi, $_POST['status_pesanan']);

    // Query update status pesanan
    $query_update = "UPDATE pesanan 
                     SET status_pesanan = '$status_baru' 
                     WHERE id_pesanan = '$id_pesanan'";

    // Eksekusi query update
    if (mysqli_query($koneksi, $query_update)) {
        $pesan_update = "<div class='alert alert-success'>Status pesanan berhasil diperbarui.</div>";
    } else {
        $pesan_update = "<div class='alert alert-danger'>
                            Gagal memperbarui status: " . mysqli_error($koneksi) . "
                         </div>";
    }
}


// ====================
// BAGIAN 3: AMBIL DATA PESANAN
// ====================

// Query mengambil data utama pesanan
$query_pesanan = mysqli_query(
    $koneksi,
    "SELECT * FROM pesanan WHERE id_pesanan = '$id_pesanan'"
);

// Jika pesanan tidak ditemukan
if (mysqli_num_rows($query_pesanan) == 0) {
    echo "<div class='alert alert-danger'>Pesanan tidak ditemukan.</div>";
    include 'templates/footer.php';
    exit();
}

// Menyimpan data pesanan
$pesanan = mysqli_fetch_assoc($query_pesanan);


// ====================
// BAGIAN 4: AMBIL DETAIL PRODUK PESANAN
// ====================

// Query mengambil detail produk yang dipesan
$query_detail = mysqli_query(
    $koneksi,
    "SELECT * FROM detail_pesanan WHERE id_pesanan = '$id_pesanan'"
);
?>

<!-- Menampilkan pesan update status jika ada -->
<?= $pesan_update; ?>


<div class="row g-4">

    <!-- KOLOM KIRI: DATA PELANGGAN & PRODUK -->
    <div class="col-lg-8">

        <!-- Card detail pelanggan -->
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-person-lines-fill me-2"></i>
                    Detail Pelanggan & Pengiriman
                </h5>
            </div>
            <div class="card-body">

                <!-- Informasi pelanggan -->
                <p><strong>No. Pesanan:</strong> #TSE-<?= $pesanan['id_pesanan']; ?></p>
                <p><strong>Nama Penerima:</strong> <?= htmlspecialchars($pesanan['nama_penerima']); ?></p>
                <p><strong>Nomor HP:</strong> <?= htmlspecialchars($pesanan['nomor_hp']); ?></p>

                <!-- Alamat pengiriman -->
                <p>
                    <strong>Alamat Lengkap:</strong><br>
                    <?= nl2br(htmlspecialchars($pesanan['alamat_lengkap'])); ?>
                </p>

                <!-- Catatan tambahan dari pelanggan -->
                <?php if (!empty($pesanan['catatan'])): ?>
                    <p>
                        <strong>Catatan dari Pelanggan:</strong><br>
                        <?= nl2br(htmlspecialchars($pesanan['catatan'])); ?>
                    </p>
                <?php endif; ?>

            </div>
        </div>

        <!-- Card rincian produk -->
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-cart3 me-2"></i>
                    Rincian Produk Dipesan
                </h5>
            </div>
            <div class="card-body">

                <!-- Tabel rincian produk -->
                <div class="table-responsive">
                    <table class="table">

                        <!-- Header tabel -->
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-end">Jumlah</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>

                        <!-- Isi tabel produk -->
                        <tbody>
                            <?php while ($item = mysqli_fetch_assoc($query_detail)): ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['nama_produk']); ?></td>
                                    <td class="text-end"><?= $item['jumlah']; ?></td>
                                    <td class="text-end">Rp <?= number_format($item['harga']); ?></td>
                                    <td class="text-end">
                                        Rp <?= number_format($item['harga'] * $item['jumlah']); ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>

                        <!-- Total belanja -->
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="3" class="text-end">Total Belanja</td>
                                <td class="text-end fs-5">
                                    Rp <?= number_format($pesanan['total_belanja']); ?>
                                </td>
                            </tr>
                        </tfoot>

                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- KOLOM KANAN: STATUS & AKSI -->
    <div class="col-lg-4">

        <!-- Card status pesanan -->
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-gear-wide-connected me-2"></i>
                    Status & Aksi
                </h5>
            </div>
            <div class="card-body">

                <!-- Status pesanan saat ini -->
                <p>
                    <strong>Status Saat Ini:</strong>
                    <span class="badge fs-6
                        <?php
                            if ($pesanan['status_pesanan'] == 'Selesai') echo 'bg-success';
                            elseif ($pesanan['status_pesanan'] == 'Dibatalkan') echo 'bg-danger';
                            elseif ($pesanan['status_pesanan'] == 'Dikirim') echo 'bg-info';
                            elseif ($pesanan['status_pesanan'] == 'Diproses') echo 'bg-primary';
                            else echo 'bg-warning text-dark';
                        ?>">
                        <?= htmlspecialchars($pesanan['status_pesanan']); ?>
                    </span>
                </p>

                <!-- Metode pembayaran -->
                <p>
                    <strong>Metode Pembayaran:</strong>
                    <?= htmlspecialchars($pesanan['metode_pembayaran']); ?>
                </p>

                <!-- Bukti pembayaran jika transfer -->
                <?php if ($pesanan['metode_pembayaran'] == 'Transfer Bank'): ?>
                    <hr>
                    <h6>Bukti Pembayaran:</h6>

                    <?php if (!empty($pesanan['bukti_pembayaran'])): ?>
                        <a href="../uploads/bukti/<?= htmlspecialchars($pesanan['bukti_pembayaran']); ?>" target="_blank">
                            <img src="../uploads/bukti/<?= htmlspecialchars($pesanan['bukti_pembayaran']); ?>"
                                 class="img-fluid rounded img-thumbnail">
                        </a>
                        <p class="text-muted small mt-1">Klik gambar untuk memperbesar</p>
                    <?php else: ?>
                        <div class="alert alert-secondary">
                            Pelanggan belum mengunggah bukti pembayaran.
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <hr>

                <!-- Form update status pesanan -->
                <form action="pesanan_detail.php?id=<?= $id_pesanan; ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Ubah Status Pesanan</label>
                        <select class="form-select" name="status_pesanan">
                            <option value="Menunggu Pembayaran" <?= ($pesanan['status_pesanan']=='Menunggu Pembayaran')?'selected':''; ?>>Menunggu Pembayaran</option>
                            <option value="Menunggu Verifikasi" <?= ($pesanan['status_pesanan']=='Menunggu Verifikasi')?'selected':''; ?>>Menunggu Verifikasi</option>
                            <option value="Diproses" <?= ($pesanan['status_pesanan']=='Diproses')?'selected':''; ?>>Diproses</option>
                            <option value="Dikirim" <?= ($pesanan['status_pesanan']=='Dikirim')?'selected':''; ?>>Dikirim</option>
                            <option value="Selesai" <?= ($pesanan['status_pesanan']=='Selesai')?'selected':''; ?>>Selesai</option>
                            <option value="Dibatalkan" <?= ($pesanan['status_pesanan']=='Dibatalkan')?'selected':''; ?>>Dibatalkan</option>
                        </select>
                    </div>

                    <div class="d-grid">
                        <button type="submit" name="update_status" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update Status
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tombol kembali -->
        <div class="mt-3">
            <a href="pesanan_data.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Pesanan
            </a>
        </div>
    </div>
</div>

<?php
// Memanggil footer admin
include 'templates/footer.php';
?>
