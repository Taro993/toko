<?php
include 'templates/header.php';

// Logika untuk memproses form saat disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_pelanggan = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $isi_testimoni = mysqli_real_escape_string($koneksi, $_POST['isi_testimoni']);
    $is_tampil = (int)$_POST['is_tampil'];

    // Proses upload foto
    $nama_file_foto = ''; // Default kosong
    if (isset($_FILES['foto_pelanggan']) && $_FILES['foto_pelanggan']['error'] == 0) {
        $file = $_FILES['foto_pelanggan'];
        $nama_asli = $file['name'];
        $lokasi_tmp = $file['tmp_name'];
        
        // Buat nama file unik untuk menghindari duplikat dan bersihkan nama file
        $nama_unik = time() . '-' . preg_replace('/[^A-Za-z0-9.\-]/', '', $nama_asli);
        $lokasi_simpan = '../uploads/testimoni/' . $nama_unik;
        
        // Pindahkan file dari lokasi sementara ke folder tujuan
        if (move_uploaded_file($lokasi_tmp, $lokasi_simpan)) {
            $nama_file_foto = $nama_unik;
        } else {
            // Beri pesan error jika gagal upload, tapi jangan hentikan proses
            echo "<div class='alert alert-danger'>Peringatan: Gagal mengupload foto. Testimoni akan disimpan tanpa foto.</div>";
        }
    }

    // Query untuk insert data termasuk nama file foto
    $query = "INSERT INTO testimoni (nama_pelanggan, keterangan, isi_testimoni, is_tampil, foto_pelanggan) 
            VALUES ('$nama_pelanggan', '$keterangan', '$isi_testimoni', '$is_tampil', '$nama_file_foto')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Testimoni berhasil ditambahkan!'); window.location.href='testimoni_data.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($koneksi) . "</div>";
    }
}
?>

<h2>Tambah Testimoni Baru</h2>

<form action="testimoni_tambah.php" method="POST" enctype="multipart/form-data">
    
    <div class="mb-3">
        <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
        <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" required>
    </div>
    
    <div class="mb-3">
        <label for="keterangan" class="form-label">Keterangan (Contoh: Pelanggan Setia, Warga Sekitar)</label>
        <input type="text" class="form-control" id="keterangan" name="keterangan">
    </div>
    
    <div class="mb-3">
        <label for="foto_pelanggan" class="form-label">Foto Pelanggan (Opsional)</label>
        <input type="file" class="form-control" id="foto_pelanggan" name="foto_pelanggan" accept="image/jpeg, image/png, image/jpg">
    </div>
    <div class="mb-3">
        <label for="isi_testimoni" class="form-label">Isi Testimoni</label>
        <textarea class="form-control" id="isi_testimoni" name="isi_testimoni" rows="4" required></textarea>
    </div>
    
    <div class="mb-3">
        <label for="is_tampil" class="form-label">Status Tampilan</label>
        <select class="form-select" id="is_tampil" name="is_tampil">
            <option value="1">Tampilkan di Halaman Depan</option>
            <option value="0" selected>Sembunyikan</option>
        </select>
    </div>
    
    <button type="submit" class="btn btn-primary">Simpan Testimoni</button>
    <a href="testimoni_data.php" class="btn btn-secondary">Batal</a>
</form>

<?php include 'templates/footer.php'; ?>