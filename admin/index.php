<?php
// Judul halaman dashboard
$page_title = 'Dashboard';

// Memanggil header (koneksi database, session, navbar, dll)
include 'templates/header.php'; 

// Mengambil jumlah total produk dari tabel produk
$jml_produk = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM produk")
)['total'];

// Mengambil jumlah total kategori dari tabel kategori
$jml_kategori = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kategori")
)['total'];

// Mengambil jumlah total testimoni dari tabel testimoni
$jml_testimoni = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM testimoni")
)['total'];
?>

<!-- Alert sambutan untuk admin yang sedang login -->
<div class="alert alert-info">
    <h4 class="alert-heading">
        Selamat Datang, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>!
    </h4>
    <p>
        Anda berada di halaman administrasi Musik Ku.
        Gunakan menu di sebelah kiri untuk mengelola konten website.
    </p>
</div>

<!-- Baris utama untuk kartu statistik -->
<div class="row">

    <!-- Kartu total produk -->
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-primary shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Total Produk</h5>
                        <h3 class="fw-bold"><?= $jml_produk; ?></h3>
                    </div>
                    <i class="bi bi-box-seam fs-1"></i>
                </div>
            </div>
            <!-- Link menuju halaman data produk -->
            <a href="produk_data.php" class="card-footer text-white text-decoration-none">
                Lihat Detail <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

    <!-- Kartu total kategori -->
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-success shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Total Kategori</h5>
                        <h3 class="fw-bold"><?= $jml_kategori; ?></h3>
                    </div>
                    <i class="bi bi-tags fs-1"></i>
                </div>
            </div>
            <!-- Link menuju halaman data kategori -->
            <a href="kategori_data.php" class="card-footer text-white text-decoration-none">
                Lihat Detail <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

    <!-- Kartu total testimoni -->
    <div class="col-md-4 mb-4">
        <div class="card text-white bg-warning shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Total Testimoni</h5>
                        <h3 class="fw-bold"><?= $jml_testimoni; ?></h3>
                    </div>
                    <i class="bi bi-chat-quote fs-1"></i>
                </div>
            </div>
            <!-- Link menuju halaman data testimoni -->
            <a href="testimoni_data.php" class="card-footer text-white text-decoration-none">
                Lihat Detail <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>

</div>

<?php
// Memanggil footer (penutup HTML & script JS)
include 'templates/footer.php';
?>
