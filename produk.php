<?php
$page_title = 'Katalog Produk';
include 'templates/header.php';

// --- LOGIKA UNTUK FILTER, PENCARIAN, DAN PAGINATION ---

// 1. Pengaturan Pagination
$produk_per_halaman = 12; // Tampilkan 12 produk per halaman
$halaman_saat_ini = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$offset = ($halaman_saat_ini - 1) * $produk_per_halaman;

// 2. Membangun Query SQL Dinamis
$base_query = "FROM produk p JOIN kategori k ON p.id_kategori = k.id_kategori";
$where_conditions = [];
$url_params = []; // Untuk menyimpan parameter URL untuk pagination

// Filter berdasarkan Kategori
if (isset($_GET['kategori']) && !empty($_GET['kategori'])) {
    $id_kategori_filter = (int)$_GET['kategori'];
    $where_conditions[] = "p.id_kategori = $id_kategori_filter";
    $url_params['kategori'] = $id_kategori_filter;
}

// Filter berdasarkan Pencarian (keyword)
if (isset($_GET['q']) && !empty($_GET['q'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['q']);
    $where_conditions[] = "(p.nama_produk LIKE '%$keyword%' OR p.deskripsi LIKE '%$keyword%')";
    $url_params['q'] = $keyword;
}

$where_clause = '';
if (count($where_conditions) > 0) {
    $where_clause = " WHERE " . implode(' AND ', $where_conditions);
}

// 3. Query untuk menghitung total produk (untuk pagination)
$query_total = "SELECT COUNT(*) as total " . $base_query . $where_clause;
$result_total = mysqli_query($koneksi, $query_total);
$total_produk = mysqli_fetch_assoc($result_total)['total'];
$total_halaman = ceil($total_produk / $produk_per_halaman);

// 4. Query utama untuk mengambil produk sesuai halaman, filter, dan pencarian
$query_produk = "SELECT p.*, k.nama_kategori " . $base_query . $where_clause . " ORDER BY p.id_produk DESC LIMIT $offset, $produk_per_halaman";
$result_produk = mysqli_query($koneksi, $query_produk);

// 5. Ambil semua kategori untuk ditampilkan sebagai filter
$query_kategori = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
$result_kategori = mysqli_query($koneksi, $query_kategori);
?>

<div class="text-center">
    <h2 class="section-title">Katalog Produk Kami</h2>
</div>

<div class="row g-5">
    <div class="col-lg-3">
        <div class="card shadow-sm sticky-top" style="top: 100px;">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-funnel-fill me-2"></i>Filter & Pencarian</h5>
            </div>
            <div class="card-body">
                <form action="produk.php" method="GET">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" placeholder="Cari produk..." name="q" value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                </form>

                <h6 class="mt-4">Kategori Produk</h6>
                <div class="list-group">
                    <a href="produk.php" class="list-group-item list-group-item-action <?= !isset($_GET['kategori']) ? 'active' : ''; ?>">
                        Semua Kategori
                    </a>
                    <?php while($kategori = mysqli_fetch_assoc($result_kategori)): ?>
                        <a href="produk.php?kategori=<?= $kategori['id_kategori']; ?>" 
                           class="list-group-item list-group-item-action <?= (isset($_GET['kategori']) && $_GET['kategori'] == $kategori['id_kategori']) ? 'active' : ''; ?>">
                            <?= htmlspecialchars($kategori['nama_kategori']); ?>
                        </a>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-9">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php if (mysqli_num_rows($result_produk) > 0): ?>
                <?php while ($produk = mysqli_fetch_assoc($result_produk)): ?>
                    <div class="col">
                        <div class="card h-100 produk-card">
                            <a href="detail_produk.php?id=<?= $produk['id_produk']; ?>">
                                <img src="uploads/<?= htmlspecialchars($produk['gambar']); ?>" class="card-img-top" alt="<?= htmlspecialchars($produk['nama_produk']); ?>">
                            </a>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= htmlspecialchars($produk['nama_produk']); ?></h5>
                                <p class="card-text text-muted small"><?= htmlspecialchars($produk['nama_kategori']); ?></p>
                                <h6 class="card-subtitle mt-auto mb-2 fw-bold text-success">Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></h6>
                            </div>
                            <div class="card-footer p-3 bg-white border-top-0">
                                <form action="keranjang_aksi.php?aksi=tambah" method="POST">
                                    <input type="hidden" name="id_produk" value="<?= $produk['id_produk']; ?>">
                                    <button type="submit" class="btn btn-keren w-100">
                                        <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-warning text-center">Produk tidak ditemukan. Coba ubah filter atau kata kunci pencarian Anda.</div>
                </div>
            <?php endif; ?>
        </div>

        <nav aria-label="Page navigation" class="mt-5">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
                    <?php
                        $params = $url_params; // Salin parameter filter & pencarian
                        $params['halaman'] = $i; // Tambahkan parameter halaman
                        $link = 'produk.php?' . http_build_query($params);
                    ?>
                    <li class="page-item <?= ($i == $halaman_saat_ini) ? 'active' : ''; ?>">
                        <a class="page-link" href="<?= $link; ?>"><?= $i; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
</div>

<?php include 'templates/footer.php'; ?>