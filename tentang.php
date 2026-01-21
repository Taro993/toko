<?php
$page_title = 'Tentang Kami';
include 'templates/header.php';
?>

<div class="text-center">
    <h2 class="section-title">Musik Ku</h2>
</div>

<div class="row align-items-center g-5 mt-4">
    <div class="col-lg-6">
        <img src="assets/images/gitarr.png" class="img-fluid rounded shadow-sm" alt="Gitar">

    </div>
    <div class="col-lg-6">
        <p class="lead"><?= nl2br(htmlspecialchars($info_toko['tentang_kami'])); ?></p>
        <p class="mt-4">Kami berkomitmen untuk menyediakan gitar dan perlengkapan musik berkualitas tinggi, mulai dari gitar akustik, elektrik, hingga aksesoris pendukung,
            dengan kualitas terbaik dan harga yang kompetitif. Setiap produk kami pilih dengan cermat untuk memastikan kenyamanan bermain dan kepuasan pelanggan.
            Kepercayaan Anda adalah prioritas utama kami dalam menemani perjalanan bermusik Anda.</p>
        <a href="kontak.php" class="btn btn-keren mt-3">Hubungi Kami</a>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
