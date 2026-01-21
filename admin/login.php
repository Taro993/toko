<?php
// Memanggil file koneksi database dan session
require '../config/database.php';

// Mengecek apakah admin sudah login
if (isset($_SESSION['id_admin'])) {
    // Jika sudah login, langsung arahkan ke dashboard
    header('Location: index.php');
    exit();
}

// Variabel untuk menyimpan pesan error
$error = '';

// Mengecek apakah form login disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Mengamankan input username
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);

    // Mengambil input password (tidak perlu escape)
    $password = $_POST['password'];

    // Mengecek apakah semua field diisi
    if (!empty($username) && !empty($password)) {

        // Query untuk mencari admin berdasarkan username
        $query = "SELECT * FROM admin WHERE username = '$username'";
        $result = mysqli_query($koneksi, $query);

        // Jika user ditemukan
        if ($user = mysqli_fetch_assoc($result)) {

            // Verifikasi password menggunakan password_hash
            if (password_verify($password, $user['password'])) {

                // Menyimpan data admin ke session
                $_SESSION['id_admin'] = $user['id_admin'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

                // Redirect ke dashboard admin
                header('Location: index.php');
                exit();

            } else {
                // Jika password salah
                $error = 'Username atau Password salah!';
            }

        } else {
            // Jika username tidak ditemukan
            $error = 'Username atau Password salah!';
        }

    } else {
        // Jika ada field yang kosong
        $error = 'Semua field wajib diisi!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Pengaturan karakter & tampilan responsif -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Judul halaman login -->
    <title>Login Admin - <?= htmlspecialchars($info_toko['nama_toko']); ?></title>
    
    <!-- CSS Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- CSS custom tampilan login -->
    <style>
        /* Background halaman */
        body {
            background: linear-gradient(
                160deg,
                rgba(250, 247, 243, 0.95),
                rgba(236, 225, 215, 0.98)
            );
            font-family: 'Poppins', sans-serif;
        }

        /* Container utama login */
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Card login */
        .login-card {
            max-width: 420px;
            width: 100%;
            border: 1px solid rgba(139, 94, 60, 0.25);
            border-radius: 1.6rem;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
            box-shadow: 0 30px 60px rgba(139, 94, 60, 0.22);
            overflow: hidden;
        }

        /* Header card login */
        .login-card .card-header {
            background: linear-gradient(
                120deg,
                rgba(139, 94, 60, 0.95),
                rgba(214, 180, 140, 0.92)
            );
            color: #fff;
            text-align: center;
            padding: 2rem 1.5rem 1.7rem;
            box-shadow: 0 18px 32px rgba(139, 94, 60, 0.35);
        }

        /* Judul login */
        .login-card .card-header h3 {
            font-weight: 700;
            margin-bottom: 0;
        }

        /* Subjudul nama toko */
        .login-card .card-header p {
            opacity: 0.9;
            margin-top: 0.4rem;
        }

        /* Body card */
        .login-card .card-body {
            padding: 2.4rem 2.5rem;
        }

        /* Label input */
        .form-label {
            font-weight: 600;
            color: rgba(62, 39, 35, 0.8);
        }

        /* Icon input */
        .input-group-text {
            border-radius: 14px 0 0 14px;
            background: rgba(139, 94, 60, 0.12);
            color: #8B5E3C;
        }

        /* Input field */
        .form-control {
            border-radius: 0 14px 14px 0;
        }

        /* Fokus input */
        .form-control:focus {
            border-color: rgba(139, 94, 60, 0.65);
            box-shadow: 0 0 0 0.2rem rgba(139, 94, 60, 0.2);
        }

        /* Tombol login */
        .btn-primary {
            border-radius: 14px;
            background: linear-gradient(
                120deg,
                rgba(139, 94, 60, 0.95),
                rgba(94, 60, 43, 0.95)
            );
            font-weight: 700;
        }

        /* Alert error */
        .alert-danger {
            background: rgba(139, 94, 60, 0.12);
            border-radius: 14px;
        }
    </style>
</head>
<body>

    <!-- Container halaman login -->
    <div class="login-container">
        <div class="card login-card">

            <!-- Header login -->
            <div class="card-header">
                <h3>Admin Login</h3>
                <p class="mb-0"><?= htmlspecialchars($info_toko['nama_toko']); ?></p>
            </div>

            <!-- Body login -->
            <div class="card-body">

                <!-- Menampilkan pesan error jika ada -->
                <?php if ($error): ?>
                    <div class="alert alert-danger d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div><?= $error; ?></div>
                    </div>
                <?php endif; ?>

                <!-- Form login -->
                <form action="login.php" method="POST">

                    <!-- Input username -->
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-person-fill"></i>
                            </span>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                    </div>

                    <!-- Input password -->
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                    </div>

                    <!-- Tombol login -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            Login
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

</body>
</html>
