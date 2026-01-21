<?php
// Judul halaman manajemen produk
$page_title = 'Manajemen Produk';

// Memanggil header admin (session, koneksi database, navbar)
include 'templates/header.php';


// ====================
// AMBIL DATA PRODUK
// ====================

// Query mengambil data produk dan join ke tabel kategori
$query = "
    SELECT p.*, k.nama_kategori 
    FROM produk p 
    JOIN kategori k ON p.id_kategori = k.id_kategori 
    ORDER BY p.id_produk DESC
";

// Eksekusi query
$result = mysqli_query($koneksi, $query);
?>

<div class="card shadow-sm">

    <!-- Header card -->
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Produk</h5>

        <!-- Tombol tambah produk -->
        <a href="produk_tambah.php" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Produk Baru
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">

            <!-- Tabel daftar produk -->
            <table class="table table-striped table-hover table-bordered">

                <!-- Header tabel -->
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th style="width: 15%;">Aksi</th>
                    </tr>
                </thead>

                <!-- Isi tabel -->
                <tbody>

                    <!-- Jika data produk ada -->
                    <?php if (mysqli_num_rows($result) > 0) : ?>

                        <?php $no = 1; // Nomor urut ?>

                        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                            <tr>

                                <!-- Nomor -->
                                <td><?= $no++; ?></td>

                                <!-- Gambar produk -->
                                <td>
                                    <img src="../uploads/<?= htmlspecialchars($row['gambar']); ?>" 
                                         width="100" 
                                         class="img-thumbnail">
                                </td>

                                <!-- Nama produk -->
                                <td><?= htmlspecialchars($row['nama_produk']); ?></td>

                                <!-- Nama kategori -->
                                <td><?= htmlspecialchars($row['nama_kategori']); ?></td>

                                <!-- Harga -->
                                <td>Rp <?= number_format($row['harga']); ?></td>

                                <!-- Stok -->
                                <td><?= htmlspecialchars($row['stok']); ?></td>

                                <!-- Aksi edit & hapus -->
                                <td>
                                    <a href="produk_edit.php?id=<?= $row['id_produk']; ?>" 
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    <a href="produk_hapus.php?id=<?= $row['id_produk']; ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                    <!-- Jika belum ada produk -->
                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data produk.
                            </td>
                        </tr>
                    <?php endif; ?>

                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
// Memanggil footer admin
include 'templates/footer.php';
?>
