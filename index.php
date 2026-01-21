<?php
$page_title = 'Musikku';
include 'templates/header.php';

// Ambil 8 produk terbaru dari database
$query_produk = "SELECT * FROM produk p JOIN kategori k ON p.id_kategori = k.id_kategori ORDER BY p.id_produk DESC LIMIT 8";
$result_produk = mysqli_query($koneksi, $query_produk);

// Data statistik singkat untuk menambah kesan modern
$total_produk = 0;
if ($result_total_produk = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM produk")) {
    $row_total_produk = mysqli_fetch_assoc($result_total_produk);
    $total_produk = (int) ($row_total_produk['total'] ?? 0);
}

$total_testimoni = 0;
if ($result_total_testi = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM testimoni WHERE is_tampil = 1")) {
    $row_total_testi = mysqli_fetch_assoc($result_total_testi);
    $total_testimoni = (int) ($row_total_testi['total'] ?? 0);
}
?>

<!-- SECTION HERO: bagian utama di atas halaman -->
<section class="hero-section position-relative overflow-hidden rounded-4">

    <!-- Background visual untuk hero section -->
    <div class="hero-background"></div>

    <!-- Container baris untuk menyusun konten kiri dan kanan -->
    <div class="row align-items-center g-5">

        <!-- ===============================
             BAGIAN KIRI: TEKS & AKSI
             =============================== -->
        <div class="col-lg-6">

            <!-- Badge kecil sebagai penarik perhatian -->
            <span class="hero-badge">
                <i class="bi bi-stars me-2"></i> Lengkapi Gaya Bermusik Anda
            </span>

            <!-- Judul utama halaman beranda -->
            <h1 class="hero-title">
                Belanja gitar jadi lebih santai, nyaman, dan berkelas
                <span class="text-gradient">untuk menemani perjalanan musikmu</span>
            </h1>

            <!-- Deskripsi singkat tentang layanan toko -->
            <p class="hero-subtitle">
                Pilih kebutuhan musik favoritmu, nikmati kualitas terbaik, dan serahkan layanan cepat kepada tim Musik Ku.
            </p>

            <!-- Form pencarian produk -->
            <form action="cari.php" method="GET" class="hero-search shadow-sm">
                <!-- Ikon pencarian -->
                <i class="bi bi-search"></i>

                <!-- Input kata kunci pencarian -->
                <input type="text" name="q" class="form-control"
                       placeholder="Cari gitar akustik, gitar elektrik, senar gitar, amplifier, atau perlengkapan musik lainnya..."
                       required>

                <!-- Tombol untuk mengirim pencarian -->
                <button type="submit" class="btn btn-hero">Cari Sekarang</button>
            </form>

            <!-- Statistik singkat untuk menambah kepercayaan pengguna -->
            <div class="hero-stats mt-4 d-flex flex-wrap gap-4">

                <!-- Statistik jumlah produk -->
                <div class="hero-stat">
                    <span class="hero-stat-value">
                        <?= number_format($total_produk, 0, ',', '.'); ?>+
                    </span>
                    <span class="hero-stat-label">Produk siap kirim hari ini</span>
                </div>

                <!-- Statistik testimoni -->
                <div class="hero-stat">
                    <span class="hero-stat-value">
                        <?= number_format($total_testimoni, 0, ',', '.'); ?>+
                    </span>
                    <span class="hero-stat-label">bahan yang berkualitas</span>
                </div>

                <!-- Informasi jam layanan -->
                <div class="hero-stat">
                    <span class="hero-stat-value">24/4</span>
                    <span class="hero-stat-label">Tim siap bantu kapan saja</span>
                </div>
            </div>

            <!-- Tombol navigasi utama -->
            <div class="hero-actions d-flex flex-wrap gap-3 mt-4">

                <!-- Tombol menuju halaman produk -->
                <a href="produk.php" class="btn btn-hero-primary">
                    <i class="bi bi-bag-check me-2"></i>Mulai Belanja
                </a>

                <!-- Tombol menuju halaman kontak -->
                <a href="kontak.php" class="btn btn-hero-secondary">
                    <i class="bi bi-telephone-outbound me-2"></i>Butuh Bantuan?
                </a>
            </div>
        </div>

        <!-- ===============================
             BAGIAN KANAN: VISUAL PROMOSI
             =============================== -->
        <!-- Hanya tampil di layar besar -->
        <div class="col-lg-6 d-none d-lg-block">
            <div class="hero-visual">

                <!-- Kartu informasi pengiriman -->
                <div class="floating-card primary">
                    <i class="bi bi-truck"></i>
                    <div>
                        <small>Pengiriman Cepat</small>
                        <h5 class="mb-0">Gratis ongkir area kota</h5>
                    </div>
                </div>

                <!-- Kartu informasi stok -->
                <div class="floating-card secondary">
                    <i class="bi bi-box-seam"></i>
                    <div>
                        <small>Stok Terjaga</small>
                        <h5 class="mb-0">Restock setiap hari</h5>
                    </div>
                </div>

                <!-- Kartu informasi metode pembayaran -->
                <div class="floating-card tertiary">
                    <div class="d-flex align-items-center justify-content-between w-100">
                        <div>
                            <small>Metode Pembayaran</small>
                            <h5 class="mb-0">Transfer & COD</h5>
                        </div>
                        <!-- Badge penanda fitur baru -->
                        <span class="badge rounded-pill text-bg-success">Baru</span>
                    </div>

                    <!-- Deskripsi tambahan -->
                    <p class="mb-0 mt-3 text-muted">
                        Nikmati kemudahan checkout yang aman dan fleksibel.
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>
<!-- ===============================
     FEATURE RIBBON
     Menampilkan keunggulan utama toko
     =============================== -->
<section class="feature-ribbon mt-5">
    <div class="row g-4">

        <!-- Keunggulan 1: Produk Asli -->
        <div class="col-md-4">
            <div class="feature-item glass-card">
                <i class="bi bi-bag-heart"></i>
                <div>
                    <h5>Dijamin Produk Asli</h5>
                    <p>Semua stok kami cek ulang sebelum dikirim supaya terjaga kualitasnya.</p>
                </div>
            </div>
        </div>

        <!-- Keunggulan 2: Pengiriman Cepat -->
        <div class="col-md-4">
            <div class="feature-item glass-card">
                <i class="bi bi-clock-history"></i>
                <div>
                    <h5>Diantar Sehari Ini</h5>
                    <p>Order sebelum jam 15.00 langsung kami proses dan kirim di hari yang sama.</p>
                </div>
            </div>
        </div>

        <!-- Keunggulan 3: Metode Pembayaran -->
        <div class="col-md-4">
            <div class="feature-item glass-card">
                <i class="bi bi-shield-check"></i>
                <div>
                    <h5>Pembayaran Bebas Ribet</h5>
                    <p>Transfer, COD, atau e-wallet—pilih cara yang paling nyaman buat Anda.</p>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ===============================
     PRODUCT SHOWCASE
     Menampilkan produk favorit
     =============================== -->
<section class="product-showcase mt-5">

    <!-- Judul section produk -->
    <div class="section-heading d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <span class="section-eyebrow">Rekomendasi Terkini</span>
            <h2 class="section-title">Produk yang Lagi Jadi Favorit</h2>
        </div>
        <a href="produk.php" class="btn btn-view-all">
            <i class="bi bi-grid me-2"></i>Jelajahi Semua Produk
        </a>
    </div>

    <!-- Grid daftar produk -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">

        <!-- Cek apakah produk tersedia -->
        <?php if (mysqli_num_rows($result_produk) > 0): ?>
            <?php while ($produk = mysqli_fetch_assoc($result_produk)): ?>

                <!-- Card produk -->
                <div class="col">
                    <div class="card produk-card-modern h-100 border-0">

                        <!-- Gambar produk -->
                        <div class="produk-card-media position-relative">
                            <a href="detail_produk.php?id=<?= $produk['id_produk']; ?>" class="stretched-link">
                                <img src="uploads/<?= htmlspecialchars($produk['gambar']); ?>"
                                     class="card-img-top"
                                     alt="<?= htmlspecialchars($produk['nama_produk']); ?>">
                            </a>

                            <!-- Badge produk -->
                            <span class="produk-card-badge">Lagi Populer</span>

                            <!-- Overlay tombol preview -->
                            <div class="produk-card-overlay">
                                <button type="button" class="btn btn-light btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#produkPreview<?= $produk['id_produk']; ?>">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Body card -->
                        <div class="card-body d-flex flex-column">
                            <?php
                                // Membuat deskripsi singkat produk
                                $deskripsi_produk = $produk['deskripsi'] ?? '';
                                $deskripsi_singkat = '';
                                if ($deskripsi_produk !== '') {
                                    if (function_exists('mb_strimwidth')) {
                                        $deskripsi_singkat = mb_strimwidth($deskripsi_produk, 0, 80, '...');
                                    } else {
                                        $deskripsi_singkat = substr($deskripsi_produk, 0, 77);
                                        if (strlen($deskripsi_produk) > 77) {
                                            $deskripsi_singkat .= '...';
                                        }
                                    }
                                }
                            ?>

                            <!-- Kategori produk -->
                            <span class="produk-card-category">
                                <?= htmlspecialchars($produk['nama_kategori']); ?>
                            </span>

                            <!-- Nama produk -->
                            <h5 class="card-title">
                                <?= htmlspecialchars($produk['nama_produk']); ?>
                            </h5>

                            <!-- Deskripsi singkat -->
                            <p class="produk-card-description flex-grow-1">
                                <?= htmlspecialchars($deskripsi_singkat); ?>
                            </p>

                            <!-- Harga dan tombol keranjang -->
                            <div class="produk-card-bottom d-flex align-items-center justify-content-between">
                                <span class="produk-card-price">
                                    Rp <?= number_format($produk['harga'], 0, ',', '.'); ?>
                                </span>
                                <form action="keranjang_aksi.php?aksi=tambah" method="POST">
                                    <input type="hidden" name="id_produk" value="<?= $produk['id_produk']; ?>">
                                    <button type="submit" class="btn btn-add-to-cart"
                                            title="Tambah ke Keranjang">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===============================
                     MODAL PREVIEW PRODUK
                     =============================== -->
                <div class="modal fade produk-preview-modal"
                     id="produkPreview<?= $produk['id_produk']; ?>"
                     tabindex="-1"
                     aria-labelledby="produkPreviewLabel<?= $produk['id_produk']; ?>"
                     aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-body p-4">
                                <div class="row g-4">

                                    <!-- Gambar produk -->
                                    <div class="col-md-5">
                                        <img src="uploads/<?= htmlspecialchars($produk['gambar']); ?>"
                                             class="img-fluid rounded-4"
                                             alt="<?= htmlspecialchars($produk['nama_produk']); ?>">
                                    </div>

                                    <!-- Detail produk -->
                                    <div class="col-md-7">
                                        <h4 class="mb-2"><?= htmlspecialchars($produk['nama_produk']); ?></h4>
                                        <span class="badge rounded-pill text-bg-light text-secondary mb-3">
                                            <?= htmlspecialchars($produk['nama_kategori']); ?>
                                        </span>
                                        <p class="text-muted">
                                            <?= nl2br(htmlspecialchars($produk['deskripsi'] ?? '')); ?>
                                        </p>
                                        <h5 class="text-gradient fw-semibold mb-4">
                                            Rp <?= number_format($produk['harga'], 0, ',', '.'); ?>
                                        </h5>

                                        <!-- Tombol aksi -->
                                        <div class="d-flex flex-wrap gap-3">
                                            <form action="keranjang_aksi.php?aksi=tambah" method="POST" class="d-flex">
                                                <input type="hidden" name="id_produk" value="<?= $produk['id_produk']; ?>">
                                                <button type="submit" class="btn btn-hero-primary flex-grow-1">
                                                    <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                                                </button>
                                            </form>

                                            <?php
                                                // Pesan WhatsApp otomatis
                                                $pesan_wa = "Halo, saya tertarik dengan produk " .
                                                    htmlspecialchars($produk['nama_produk']) .
                                                    " (Harga: Rp " .
                                                    number_format($produk['harga'], 0, ',', '.') .
                                                    "). Apakah stok masih tersedia?";
                                                $pesan_wa_encoded = urlencode($pesan_wa);
                                                $link_wa = "https://wa.me/qr/CBM7NXTAXLQBK1" .
                                                    htmlspecialchars($info_toko['nomor_wa']) .
                                                    "&text=" . $pesan_wa_encoded;
                                            ?>

                                            <a href="<?= $link_wa; ?>"
                                               class="btn btn-whatsapp flex-grow-1"
                                               target="_blank"
                                               rel="noopener">
                                                <i class="bi bi-whatsapp me-2"></i>Chat via WhatsApp
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <?php endwhile; ?>

        <!-- Jika tidak ada produk -->
        <?php else: ?>
            <div class="col">
                <div class="empty-state glass-card text-center p-5">
                    <i class="bi bi-box-seam mb-3"></i>
                    <h4>Belum ada produk baru hari ini</h4>
                    <p class="text-muted mb-0">
                        Tim kami sedang menambah stok terbaik. Coba cek lagi beberapa saat, ya!
                    </p>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php
// Mengambil testimoni yang ditampilkan
$query_testimoni = "SELECT * FROM testimoni WHERE is_tampil = 1 ORDER BY tanggal_dibuat DESC LIMIT 3";
$result_testimoni = mysqli_query($koneksi, $query_testimoni);
?>

<?php if (mysqli_num_rows($result_testimoni) > 0): ?>
<!-- ===============================
     SECTION TESTIMONI
     =============================== -->
<section class="testimoni-section mt-5">
    <div class="section-heading text-center mb-5">
        <span class="section-eyebrow">Cerita Dari Pelanggan</span>
        <h2 class="section-title">Ini pendapat mereka setelah belanja di Musik Ku</h2>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php while ($testi = mysqli_fetch_assoc($result_testimoni)): ?>
            <div class="col">
                <div class="card testi-card-modern h-100 border-0">
                    <?php
                        // Menentukan foto pelanggan
                        $foto_path = !empty($testi['foto_pelanggan'])
                            ? 'uploads/testimoni/' . htmlspecialchars($testi['foto_pelanggan'])
                            : 'assets/images/default-user.png';
                    ?>
                    <div class="testi-avatar">
                        <img src="<?= $foto_path; ?>" alt="Foto <?= htmlspecialchars($testi['nama_pelanggan']); ?>">
                        <span class="testi-quote"><i class="bi bi-quote"></i></span>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <p class="testi-text flex-grow-1">
                            &ldquo;<?= htmlspecialchars($testi['isi_testimoni']); ?>&rdquo;
                        </p>
                        <div class="testi-meta">
                            <h6 class="mb-0"><?= htmlspecialchars($testi['nama_pelanggan']); ?></h6>
                            <small class="text-muted"><?= htmlspecialchars($testi['keterangan']); ?></small>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>
<?php endif; ?>

<!-- =============================== CTA SECTION =============================== -->
<section class="cta-section glass-card mt-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <h3 class="mb-2">
                Butuh perlengkapan musik rutin untuk studio, komunitas, atau usaha Anda?
            </h3>
            <p class="mb-0 text-muted">
                Ngobrol langsung dengan tim kami untuk daftar harga khusus, ketersediaan produk musik,
                dan solusi perlengkapan yang sesuai kebutuhan Anda.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="https://wa.me/qr/CBM7NXTAXLQBK1<?= htmlspecialchars($info_toko['nomor_wa']); ?>"
               target="_blank"
               rel="noopener"
               class="btn btn-whatsapp px-4 py-2">
                <i class="bi bi-chat-dots me-2"></i>Chat Tim Sales
            </a>
        </div>
    </div>
</section>

<?php include 'templates/footer.php'; ?>
