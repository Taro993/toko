<?php
// Judul halaman tambah kategori
$page_title = 'Tambah Kategori';

// Memanggil header (session, koneksi database, navbar, dll)
include 'templates/header.php';

// Mengecek apakah form disubmit menggunakan method POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Mengamankan input nama kategori dari karakter berbahaya
    $nama_kategori = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);

    // Mengecek apakah nama kategori tidak kosong
    if (!empty($nama_kategori)) {

        // Query untuk menambahkan data kategori ke database
        $query = "INSERT INTO kategori (nama_kategori) VALUES ('$nama_kategori')";

        // Menjalankan query insert
        if (mysqli_query($koneksi, $query)) {

            // Jika berhasil, tampilkan alert sukses dan redirect
            echo "<script>
                    alert('Kategori berhasil ditambahkan!');
                    window.location.href='kategori_data.php';
                  </script>";

        } else {

            // Jika gagal, tampilkan pesan error database
            echo "<div class='alert alert-danger'>
                    Error: " . mysqli_error($koneksi) . "
                  </div>";
        }

    } else {

        // Jika input kosong, tampilkan peringatan
        echo "<script>alert('Nama kategori tidak boleh kosong!');</script>";
    }
}
?>

<!-- Card utama untuk form tambah kategori -->
<div class="card shadow-sm">

    <!-- Header card -->
    <div class="card-header">
        <h5 class="mb-0">Formulir Tambah Kategori</h5>
    </div>

    <!-- Body card -->
    <div class="card-body">

        <!-- Form input kategori -->
        <form action="kategori_tambah.php" method="POST">

            <!-- Input nama kategori -->
            <div class="mb-3">
                <label for="nama_kategori" class="form-label">Nama Kategori</label>
                <input type="text"
                       class="form-control"
                       id="nama_kategori"
                       name="nama_kategori"
                       required>
            </div>

            <!-- Tombol simpan dan batal -->
            <button type="submit" class="btn btn-primary">Simpan Kategori</button>
            <a href="kategori_data.php" class="btn btn-secondary">Batal</a>

        </form>
    </div>
</div>

<?php
// Memanggil footer (penutup halaman & script JS)
include 'templates/footer.php';
?>
