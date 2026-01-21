<?php
// Judul halaman manajemen kategori
$page_title = 'Manajemen Kategori';

// Memanggil header (session, koneksi database, navbar, dll)
include 'templates/header.php';

// Query untuk mengambil semua kategori dan mengurutkannya berdasarkan nama
$query = "SELECT * FROM kategori ORDER BY nama_kategori ASC";

// Menjalankan query ke database
$result = mysqli_query($koneksi, $query);
?>

<!-- Card utama untuk menampilkan daftar kategori -->
<div class="card shadow-sm">

    <!-- Header card: judul dan tombol tambah kategori -->
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Kategori</h5>
        <a href="kategori_tambah.php" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Kategori Baru
        </a>
    </div>

    <!-- Body card -->
    <div class="card-body">

        <!-- Membuat tabel responsive -->
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">

                <!-- Header tabel -->
                <thead class="table-light">
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama Kategori</th>
                        <th scope="col" style="width: 15%;">Aksi</th>
                    </tr>
                </thead>

                <!-- Isi tabel -->
                <tbody>

                    <!-- Mengecek apakah data kategori tersedia -->
                    <?php if (mysqli_num_rows($result) > 0) : ?>

                        <!-- Nomor urut -->
                        <?php $no = 1; ?>

                        <!-- Loop data kategori -->
                        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                            <tr>
                                <td><?= $no++; ?></td>

                                <!-- Menampilkan nama kategori dengan keamanan XSS -->
                                <td><?= htmlspecialchars($row['nama_kategori']); ?></td>

                                <!-- Tombol aksi edit dan hapus -->
                                <td>
                                    <a href="kategori_edit.php?id=<?= $row['id_kategori']; ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    <a href="kategori_hapus.php?id=<?= $row['id_kategori']; ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Menghapus kategori akan menghapus semua produk di dalamnya. Anda yakin?');">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                    <!-- Jika belum ada data kategori -->
                    <?php else : ?>
                        <tr>
                            <td colspan="3" class="text-center">Belum ada data kategori.</td>
                        </tr>
                    <?php endif; ?>

                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
// Memanggil footer (penutup halaman & script JS)
include 'templates/footer.php';
?>
