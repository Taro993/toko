<?php
// Memanggil header admin (session, koneksi database, navbar, dll)
include 'templates/header.php';

// Mengambil data informasi toko dari database
// Diasumsikan data info toko hanya satu dengan id_info = 1
$query_info = "SELECT * FROM info_toko WHERE id_info = 1";
$result_info = mysqli_query($koneksi, $query_info);
$info = mysqli_fetch_assoc($result_info);

// Mengecek apakah form disubmit menggunakan method POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Mengambil dan mengamankan semua input dari form
    $nama_toko = mysqli_real_escape_string($koneksi, $_POST['nama_toko']);
    $nomor_wa = mysqli_real_escape_string($koneksi, $_POST['nomor_wa']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $jam_operasional = mysqli_real_escape_string($koneksi, $_POST['jam_operasional']);
    $tentang_kami = mysqli_real_escape_string($koneksi, $_POST['tentang_kami']);

    // Query untuk memperbarui data informasi toko
    $query_update = "UPDATE info_toko SET 
                        nama_toko = '$nama_toko',
                        nomor_wa = '$nomor_wa',
                        alamat = '$alamat',
                        email = '$email',
                        jam_operasional = '$jam_operasional',
                        tentang_kami = '$tentang_kami'
                    WHERE id_info = 1";
    
    // Menjalankan query update
    if (mysqli_query($koneksi, $query_update)) {

        // Jika berhasil, tampilkan pesan sukses
        echo "<div class='alert alert-success'>Pengaturan berhasil diperbarui.</div>";

        // Memuat ulang data terbaru untuk ditampilkan kembali di form
        $result_info = mysqli_query($koneksi, $query_info);
        $info = mysqli_fetch_assoc($result_info);

    } else {

        // Jika gagal, tampilkan pesan error dari database
        echo "<div class='alert alert-danger'>
                Terjadi kesalahan: " . mysqli_error($koneksi) . "
              </div>";
    }
}
?>

<!-- Judul halaman pengaturan toko -->
<h2>Pengaturan Informasi Toko</h2>

<!-- Deskripsi halaman -->
<p>
    Gunakan form di bawah ini untuk mengubah informasi kontak, alamat,
    dan deskripsi toko yang ditampilkan di halaman depan website.
</p>

<!-- Form pengaturan informasi toko -->
<form action="pengaturan_toko.php" method="POST" class="mt-4">

    <!-- Input nama toko -->
    <div class="mb-3">
        <label for="nama_toko" class="form-label">Nama Toko</label>
        <input type="text"
               class="form-control"
               id="nama_toko"
               name="nama_toko"
               value="<?= htmlspecialchars($info['nama_toko']); ?>"
               required>
    </div>

    <!-- Input nomor WhatsApp -->
    <div class="mb-3">
        <label for="nomor_wa" class="form-label">Nomor WhatsApp</label>
        <input type="text"
               class="form-control"
               id="nomor_wa"
               name="nomor_wa"
               value="<?= htmlspecialchars($info['nomor_wa']); ?>"
               required>
        <div class="form-text">
            Gunakan format 628... (diawali dengan kode negara 62).
        </div>
    </div>

    <!-- Input email -->
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email"
               class="form-control"
               id="email"
               name="email"
               value="<?= htmlspecialchars($info['email']); ?>">
    </div>

    <!-- Input alamat toko -->
    <div class="mb-3">
        <label for="alamat" class="form-label">Alamat Lengkap Toko</label>
        <textarea class="form-control"
                  id="alamat"
                  name="alamat"
                  rows="3"
                  required><?= htmlspecialchars($info['alamat']); ?></textarea>
    </div>

    <!-- Input jam operasional -->
    <div class="mb-3">
        <label for="jam_operasional" class="form-label">Jam Operasional</label>
        <input type="text"
               class="form-control"
               id="jam_operasional"
               name="jam_operasional"
               value="<?= htmlspecialchars($info['jam_operasional']); ?>"
               required>
        <div class="form-text">
            Contoh: Senin - Sabtu: 08:00 - 20:00
        </div>
    </div>

    <!-- Input teks halaman Tentang Kami -->
    <div class="mb-3">
        <label for="tentang_kami" class="form-label">Teks Halaman "Tentang Kami"</label>
        <textarea class="form-control"
                  id="tentang_kami"
                  name="tentang_kami"
                  rows="5"
                  required><?= htmlspecialchars($info['tentang_kami']); ?></textarea>
    </div>

    <!-- Tombol simpan -->
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
</form>

<?php
// Memanggil footer admin (penutup halaman)
include 'templates/footer.php';
?>
