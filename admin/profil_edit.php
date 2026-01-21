<?php
// ===============================
// SETUP HALAMAN
// ===============================
$page_title = 'Edit Profil & Password';
include 'templates/header.php';

// Ambil ID admin yang sedang login dari session
$id_admin = $_SESSION['id_admin'];

// Variabel pesan
$pesan_error  = '';
$pesan_sukses = '';


// ===============================
// PROSES FORM SAAT DISUBMIT
// ===============================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Ambil data dari form
    $nama_lengkap        = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username            = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password_lama       = $_POST['password_lama'];
    $password_baru       = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    // Ambil data admin saat ini untuk validasi password lama
    $query_admin = mysqli_query(
        $koneksi,
        "SELECT * FROM admin WHERE id_admin = '$id_admin'"
    );
    $data_admin = mysqli_fetch_assoc($query_admin);

    // Query dasar update (tanpa password dulu)
    $query_update = "UPDATE admin 
                     SET nama_lengkap = '$nama_lengkap',
                         username = '$username'";


    // ===============================
    // LOGIKA PERUBAHAN PASSWORD (OPSIONAL)
    // ===============================
    // Password hanya diubah jika salah satu field password diisi
    if (!empty($password_lama) || !empty($password_baru) || !empty($konfirmasi_password)) {

        // 1. Verifikasi password lama
        if (password_verify($password_lama, $data_admin['password'])) {

            // 2. Password baru tidak boleh kosong
            if (!empty($password_baru)) {

                // 3. Password baru & konfirmasi harus sama
                if ($password_baru === $konfirmasi_password) {

                    // 4. Hash password baru
                    $hash_password_baru = password_hash($password_baru, PASSWORD_DEFAULT);

                    // Tambahkan ke query update
                    $query_update .= ", password = '$hash_password_baru'";

                } else {
                    $pesan_error = "Konfirmasi password baru tidak cocok!";
                }

            } else {
                $pesan_error = "Password baru tidak boleh kosong!";
            }

        } else {
            $pesan_error = "Password lama yang Anda masukkan salah!";
        }
    }


    // ===============================
    // EKSEKUSI UPDATE KE DATABASE
    // ===============================
    if (empty($pesan_error)) {

        $query_update .= " WHERE id_admin = '$id_admin'";

        if (mysqli_query($koneksi, $query_update)) {

            $pesan_sukses = "Profil berhasil diperbarui!";

            // Update session agar langsung berubah di UI
            $_SESSION['nama_lengkap'] = $nama_lengkap;

        } else {
            $pesan_error = "Gagal memperbarui profil. Error: " . mysqli_error($koneksi);
        }
    }
}


// ===============================
// AMBIL DATA TERBARU ADMIN (UNTUK FORM)
// ===============================
$query_admin_terbaru = mysqli_query(
    $koneksi,
    "SELECT * FROM admin WHERE id_admin = '$id_admin'"
);
$admin = mysqli_fetch_assoc($query_admin_terbaru);
?>

<!-- ===============================
     TAMPILAN FORM EDIT PROFIL
     =============================== -->
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Formulir Edit Profil</h5>
            </div>

            <div class="card-body">

                <?php if ($pesan_sukses): ?>
                    <div class="alert alert-success">
                        <?= $pesan_sukses; ?>
                    </div>
                <?php endif; ?>

                <?php if ($pesan_error): ?>
                    <div class="alert alert-danger">
                        <?= $pesan_error; ?>
                    </div>
                <?php endif; ?>

                <form action="profil_edit.php" method="POST">

                    <!-- DATA DIRI -->
                    <h6 class="text-muted">Data Diri</h6>
                    <hr>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control"
                               name="nama_lengkap"
                               value="<?= htmlspecialchars($admin['nama_lengkap']); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control"
                               name="username"
                               value="<?= htmlspecialchars($admin['username']); ?>"
                               required>
                    </div>

                    <!-- PASSWORD -->
                    <h6 class="text-muted mt-5">Ubah Password</h6>
                    <p class="text-secondary small">
                        Kosongkan bagian ini jika tidak ingin mengubah password.
                    </p>
                    <hr>

                    <div class="mb-3">
                        <label class="form-label">Password Lama</label>
                        <input type="password" class="form-control"
                               name="password_lama"
                               placeholder="Masukkan password saat ini">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" class="form-control"
                               name="password_baru"
                               placeholder="Masukkan password baru">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control"
                               name="konfirmasi_password"
                               placeholder="Ketik ulang password baru">
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>

                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
