<nav id="sidebar">
    <div class="sidebar-header">
        <h3>Musik Ku</h3>
        <span>Admin Dashboard</span>
    </div>

    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link" href="index.php">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="pesanan_data.php">
                <i class="bi bi-receipt"></i>
                Manajemen Pesanan
            </a>
        </li>
        <li class="nav-item">
            <a href="#manajemenSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="nav-link dropdown-toggle">
                <i class="bi bi-collection-fill"></i>
                Manajemen Konten
            </a>
            <ul class="collapse list-unstyled sidebar-submenu" id="manajemenSubmenu">
                <li class="nav-item">
                    <a class="nav-link" href="produk_data.php">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="kategori_data.php">Kategori</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="testimoni_data.php">Testimoni</a>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a href="#pengaturanSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="nav-link dropdown-toggle">
                <i class="bi bi-gear-fill"></i>
                Pengaturan Akun
            </a>
            <ul class="collapse list-unstyled sidebar-submenu" id="pengaturanSubmenu">
                <li class="nav-item">
                    <a class="nav-link" href="pengaturan_toko.php">Pengaturan Toko</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="profil_edit.php">Edit Profil & Password</a>
                </li>
            </ul>
        </li>

        <hr class="sidebar-divider">
        <li class="nav-item">
            <a class="nav-link text-danger" href="logout.php">
                <i class="bi bi-box-arrow-left"></i>
                Logout
            </a>
        </li>
    </ul>
</nav>
