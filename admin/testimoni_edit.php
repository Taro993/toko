<?php
include 'templates/header.php';

// Cek apakah ada ID di URL
if (!isset($_GET['id'])) {
    header('Location: testimoni_data.php');
    exit();
}
$id = $_GET['id'];

// Ambil data testimoni yang akan diedit dari database
$query_data = "SELECT * FROM testimoni WHERE id_testimoni = $id";
$result_data = mysqli_query($koneksi, $query_data);
$testimoni = mysqli_fetch_assoc($result_data);

// Jika form disubmit, proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_pelanggan = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $isi_testimoni = mysqli_real_escape_string($koneksi, $_POST['isi_testimoni']);
    $is_tampil = (int)$_POST['is_tampil'];
    $foto_lama = $_POST['foto_lama'];
    
    $nama_file_foto = $foto_lama; // Secara default, gunakan foto lama

    // Jika ada foto baru yang diupload
    if (isset($_FILES['foto_pelanggan']) && $_FILES['foto_pelanggan']['error'] == 0) {
        // Hapus foto lama dari server jika ada
        if (!empty($foto_lama) && file_exists('../uploads/testimoni/' . $foto_lama)) {
            unlink('../uploads/testimoni/' . $foto_lama);
        }
        
        // Proses upload file baru
        $file = $_FILES['foto_pelanggan'];
        $nama_asli = $file['name'];
        $lokasi_tmp = $file['tmp_name'];
        $nama_unik = time() . '-' . preg_replace('/[^A-Za-z0-9.\-]/', '', $nama_asli);
        $lokasi_simpan = '../uploads/testimoni/' . $nama_unik;

        if (move_uploaded_file($lokasi_tmp, $lokasi_simpan)) {
            $nama_file_foto = $nama_unik; // Gunakan nama file baru jika upload berhasil
        }
    }

    // Query untuk update data
    $query_update = "UPDATE testimoni SET 
                        nama_pelanggan = '$nama_pelanggan',
                        keterangan = '$keterangan',
                        isi_testimoni = '$isi_testimoni',
                        is_tampil = '$is_tampil',
                        foto_pelanggan = '$nama_file_foto'
                    WHERE id_testimoni = $id";
    
    if (mysqli_query($koneksi, $query_update)) {
        echo "<script>alert('Testimoni berhasil diperbarui!'); window.location.href='testimoni_data.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($koneksi) . "</div>";
    }
}
?>

<h2>Edit Testimoni</h2>
<form action="testimoni_edit.php?id=<?= $id; ?>" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
        <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" value="<?= htmlspecialchars($testimoni['nama_pelanggan']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="keterangan" class="form-label">Keterangan</label>
        <input type="text" class="form-control" id="keterangan" name="keterangan" value="<?= htmlspecialchars($testimoni['keterangan']); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Foto Saat Ini</label><br>
        <?php if (!empty($testimoni['foto_pelanggan'])): ?>
            <img src="../uploads/testimoni/<?= htmlspecialchars($testimoni['foto_pelanggan']); ?>" width="100" class="img-thumbnail">
        <?php else: ?>
            <p class="text-muted">Tidak ada foto.</p>
        <?php endif; ?>
    </div>
    <div class="mb-3">
        <label for="foto_pelanggan" class="form-label">Ganti Foto (Kosongkan jika tidak ingin ganti)</label>
        <input type="file" class="form-control" id="foto_pelanggan" name="foto_pelanggan" accept="image/jpeg, image/png, image/jpg">
        <input type="hidden" name="foto_lama" value="<?= htmlspecialchars($testimoni['foto_pelanggan']); ?>">
    </div>
    <div class="mb-3">
        <label for="isi_testimoni" class="form-label">Isi Testimoni</label>
        <textarea class="form-control" id="isi_testimoni" name="isi_testimoni" rows="4" required><?= htmlspecialchars($testimoni['isi_testimoni']); ?></textarea>
    </div>
    <div class="mb-3">
        <label for="is_tampil" class="form-label">Status Tampilan</label>
        <select class="form-select" id="is_tampil" name="is_tampil">
            <option value="1" <?= ($testimoni['is_tampil'] == 1) ? 'selected' : ''; ?>>Tampilkan di Halaman Depan</option>
            <option value="0" <?= ($testimoni['is_tampil'] == 0) ? 'selected' : ''; ?>>Sembunyikan</option>
        </select>
    </div>
    
    <button type="submit" class="btn btn-primary">Update Testimoni</button>
    <a href="testimoni_data.php" class="btn btn-secondary">Batal</a>
</form>

<?php include 'templates/footer.php'; ?>