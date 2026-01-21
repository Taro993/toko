<?php
// ===============================
// SETUP HALAMAN
// ===============================
$page_title = 'Edit Produk';
include 'templates/header.php';

// Variabel pesan
$pesan_error = '';
$pesan_sukses = '';


// ===============================
// VALIDASI ID PRODUK
// ===============================
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: produk_data.php');
    exit();
}
$id_produk = $_GET['id'];


// ===============================
// PROSES UPDATE SAAT FORM DISUBMIT
// ===============================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Ambil data dari form
    $id_kategori = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $deskripsi   = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $harga       = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $stok        = mysqli_real_escape_string($koneksi, $_POST['stok']);
    $gambar_lama = $_POST['gambar_lama'];

    // Default: pakai gambar lama
    $nama_file_gambar = $gambar_lama;


    // ===============================
    // CEK JIKA ADA GAMBAR BARU
    // ===============================
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0 && !empty($_FILES['gambar']['name'])) {

        $file       = $_FILES['gambar'];
        $nama_asli  = $file['name'];
        $lokasi_tmp = $file['tmp_name'];

        // Buat nama file unik
        $nama_unik = time() . '-' . preg_replace('/[^A-Za-z0-9.\-]/', '', $nama_asli);
        $lokasi_simpan = '../uploads/' . $nama_unik;

        // Upload gambar baru
        if (move_uploaded_file($lokasi_tmp, $lokasi_simpan)) {

            // Hapus gambar lama (jika bukan default)
            if ($gambar_lama != 'default.jpg' && file_exists('../uploads/' . $gambar_lama)) {
                unlink('../uploads/' . $gambar_lama);
            }

            // Pakai gambar baru
            $nama_file_gambar = $nama_unik;

        } else {
            $pesan_error = "Gagal mengupload gambar baru.";
        }
    }


    // ===============================
    // UPDATE KE DATABASE
    // ===============================
    if (empty($pesan_error)) {

        $query_update = "UPDATE produk SET 
                            id_kategori = '$id_kategori',
                            nama_produk = '$nama_produk',
                            deskripsi   = '$deskripsi',
                            harga       = '$harga',
                            stok        = '$stok',
                            gambar      = '$nama_file_gambar'
                        WHERE id_produk = '$id_produk'";

        if (mysqli_query($koneksi, $query_update)) {
            $pesan_sukses = "Produk berhasil diperbarui! Anda akan diarahkan kembali dalam 3 detik.";
            echo "<meta http-equiv='refresh' content='3;url=produk_data.php'>";
        } else {
            $pesan_error = "Gagal memperbarui produk. Error: " . mysqli_error($koneksi);
        }
    }
}


// ===============================
// AMBIL DATA PRODUK UNTUK FORM
// ===============================
$query_produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = '$id_produk'");
if (mysqli_num_rows($query_produk) == 0) {
    echo "<div class='alert alert-danger'>Produk tidak ditemukan.</div>";
    include 'templates/footer.php';
    exit();
}
$produk = mysqli_fetch_assoc($query_produk);


// ===============================
// AMBIL DATA KATEGORI
// ===============================
$result_kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>

<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">Formulir Edit Produk</h5>
    </div>

    <div class="card-body">

        <!-- Pesan sukses -->
        <?php if ($pesan_sukses): ?>
            <div class="alert alert-success"><?= $pesan_sukses; ?></div>
        <?php endif; ?>

        <!-- Pesan error -->
        <?php if ($pesan_error): ?>
            <div class="alert alert-danger"><?= $pesan_error; ?></div>
        <?php endif; ?>

        <form action="produk_edit.php?id=<?= $id_produk; ?>" method="POST" enctype="multipart/form-data">

            <!-- Simpan nama gambar lama -->
            <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($produk['gambar']); ?>">

            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" class="form-control" name="nama_produk"
                       value="<?= htmlspecialchars($produk['nama_produk']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select class="form-select" name="id_kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php while ($kategori = mysqli_fetch_assoc($result_kategori)): ?>
                        <option value="<?= $kategori['id_kategori']; ?>"
                            <?= ($kategori['id_kategori'] == $produk['id_kategori']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($kategori['nama_kategori']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" class="form-control" name="harga"
                       value="<?= htmlspecialchars($produk['harga']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" class="form-control" name="stok"
                       value="<?= htmlspecialchars($produk['stok']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea class="form-control" name="deskripsi" rows="4"><?= htmlspecialchars($produk['deskripsi']); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Saat Ini</label><br>
                <img src="../uploads/<?= htmlspecialchars($produk['gambar']); ?>" width="150" class="img-thumbnail">
            </div>

            <div class="mb-3">
                <label class="form-label">Ganti Gambar</label>
                <input type="file" class="form-control" name="gambar" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update Produk
            </button>
            <a href="produk_data.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
