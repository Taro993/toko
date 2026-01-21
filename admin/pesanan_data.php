<?php
// Judul halaman manajemen pesanan
$page_title = 'Manajemen Pesanan';

// Memanggil header admin (session, koneksi database, navbar, dll)
include 'templates/header.php';

// Query untuk mengambil semua data pesanan
// Diurutkan dari pesanan terbaru
$query = "SELECT * FROM pesanan ORDER BY tanggal_pesanan DESC";

// Menjalankan query ke database
$result = mysqli_query($koneksi, $query);
?>

<!-- Card utama daftar pesanan -->
<div class="card shadow-sm">

    <!-- Header card -->
    <div class="card-header">
        <h5 class="mb-0">Daftar Semua Pesanan</h5>
    </div>

    <!-- Body card -->
    <div class="card-body">

        <!-- Tabel responsif -->
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">

                <!-- Isi tabel -->
                <tbody>

                    <!-- Loop data pesanan -->
                    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                        <tr>

                            <!-- ID pesanan -->
                            <td>#TSE-<?= $row['id_pesanan']; ?></td>

                            <!-- Tanggal pesanan -->
                            <td>
                                <?= date('d M Y, H:i', strtotime($row['tanggal_pesanan'])); ?>
                            </td>

                            <!-- Nama penerima -->
                            <td><?= htmlspecialchars($row['nama_penerima']); ?></td>

                            <!-- Total belanja -->
                            <td>
                                Rp <?= number_format($row['total_belanja'], 0, ',', '.'); ?>
                            </td>

                            <!-- Status pesanan -->
                            <td>
                                <span class="badge
                                    <?php
                                        // Menentukan warna badge berdasarkan status
                                        if ($row['status_pesanan'] == 'Selesai') echo 'bg-success';
                                        elseif ($row['status_pesanan'] == 'Dibatalkan') echo 'bg-danger';
                                        elseif ($row['status_pesanan'] == 'Dikirim') echo 'bg-info';
                                        elseif ($row['status_pesanan'] == 'Diproses') echo 'bg-primary';
                                        else echo 'bg-warning text-dark';
                                    ?>">
                                    <?= htmlspecialchars($row['status_pesanan']); ?>
                                </span>
                            </td>

                            <!-- Tombol detail pesanan -->
                            <td>
                                <a href="pesanan_detail.php?id=<?= $row['id_pesanan']; ?>"
                                   class="btn btn-info btn-sm">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>

                        </tr>
                    <?php endwhile; ?>

                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
// Memanggil footer admin
include 'templates/footer.php';
?>
