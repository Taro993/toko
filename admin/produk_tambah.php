<?php
// ===============================
// SETUP HALAMAN
// ===============================
$page_title = 'Tambah Produk Baru';
include 'templates/header.php';


// ===============================
// AMBIL DATA KATEGORI (UNTUK DROPDOWN)
// ===============================
$query_kategori  = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
$result_kategori = mysqli_query($koneksi, $query_kategori);


// ===============================
// PROSES FORM SAAT DISUBMIT
// ===============================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Ambil & sanitasi input
    $id_kategori = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $deskripsi   = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $harga       = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $stok        = mysqli_real_escape_string($koneksi, $_POST['stok']);

    // ===============================
    // UPLOAD GAMBAR (OPSIONAL)
    // ===============================
    $gambar_nama_unik = 'default.jpg'; // Default jika tidak upload gambar

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {

        $gambar_nama = $_FILES['gambar']['name'];
        $gambar_tmp  = $_FILES['gambar']['tmp_name'];

        // Buat nama file unik & aman
        $nama_file_unik_temp = time() . '-' . preg_replace('/[^A-Za-z0-9.\-]/', '', $gambar_nama);
        $tujuan_upload = '../uploads/' . $nama_file_unik_temp;

        // Upload file
        if (move_uploaded_file($gambar_tmp, $tujuan_upload)) {
            $gambar_nama_unik = $nama_file_unik_temp;
        }
    }


    // ===============================
    // INSERT DATA KE DATABASE
    // ===============================
    $query_insert = "INSERT INTO produk 
                        (id_kategori, nama_produk, deskripsi, harga, stok, gambar) 
                     VALUES 
                        ('$id_kategori', '$nama_produk', '$deskripsi', '$harga', '$stok', '$gambar_nama_unik')";

    if (mysqli_query($koneksi, $query_insert)) {
        echo "<script>
                alert('Produk berhasil ditambahkan!');
                window.location.href='produk_data.php';
              </script>";
    } else {
        echo "<script>alert('Gagal menambahkan produk.');</script>";
    }
}
?>

<!-- ===============================
     FORM TAMBAH PRODUK
     =============================== -->
<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">Formulir Tambah Produk</h5>
    </div>

    <div class="card-body">
        <form action="produk_tambah.php" method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" class="form-control" name="nama_produk" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select class="form-select" name="id_kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php while ($kategori = mysqli_fetch_assoc($result_kategori)): ?>
                        <option value="<?= $kategori['id_kategori']; ?>">
                            <?= htmlspecialchars($kategori['nama_kategori']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" class="form-control" name="harga" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" class="form-control" name="stok" value="0" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea class="form-control" name="deskripsi" rows="4"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Produk</label>
                <input type="file" class="form-control" name="gambar" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Produk
            </button>
            <a href="produk_data.php" class="btn btn-secondary">Batal</a>

        </form>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
