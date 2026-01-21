<?php
// Judul halaman edit kategori
$page_title = 'Edit Kategori';

// Memanggil header (session, koneksi database, navbar, dll)
include 'templates/header.php';

// Mengecek apakah parameter ID kategori ada di URL
if (!isset($_GET['id'])) {
    // Jika tidak ada ID, kembali ke halaman data kategori
    header('Location: kategori_data.php');
    exit();
}

// Mengambil ID kategori dari URL
$id = $_GET['id'];

// Query untuk mengambil data kategori berdasarkan ID
$query_data = "SELECT * FROM kategori WHERE id_kategori = $id";

// Menjalankan query ke database
$result_data = mysqli_query($koneksi, $query_data);

// Mengambil satu baris data kategori
$kategori = mysqli_fetch_assoc($result_data);
?>

<!-- Card utama untuk form edit kategori -->
<div class="card shadow-sm">

    <!-- Header card -->
    <div class="card-header">
        <h5 class="mb-0">Formulir Edit Kategori</h5>
    </div>

    <!-- Body card -->
    <div class="card-body">

        <!-- Form untuk update data kategori -->
        <form action="kategori_edit.php?id=<?= $id; ?>" method="POST">

            <!-- Input nama kategori -->
            <div class="mb-3">
                <label for="nama_kategori" class="form-label">Nama Kategori</label>

                <!-- Value diisi dari data kategori lama -->
                <input type="text"
                       class="form-control"
                       id="nama_kategori"
                       name="nama_kategori"
                       value="<?= htmlspecialchars($kategori['nama_kategori']); ?>"
                       required>
            </div>

            <!-- Tombol submit dan batal -->
            <button type="submit" class="btn btn-primary">Update Kategori</button>
            <a href="kategori_data.php" class="btn btn-secondary">Batal</a>

        </form>
    </div>
</div>

<?php
// Memanggil footer (penutup halaman & script JS)
include 'templates/footer.php';
?>
