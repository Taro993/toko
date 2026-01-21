<?php
$page_title = 'Kontak Kami';
include 'templates/header.php';
?>

<div class="text-center">
    <h2 class="section-title">Hubungi Kami</h2>
</div>

<div class="row justify-content-center mt-5">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body p-5">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <h5><i class="bi bi-geo-alt-fill text-warning me-2"></i>Alamat Toko</h5>
                        <p class="text-muted"><?= nl2br(htmlspecialchars($info_toko['alamat'])); ?></p>
                    </div>
                    <div class="col-md-6 mb-4">
                        <h5><i class="bi bi-whatsapp text-success me-2"></i>Nomor WhatsApp</h5>
                        <p class="text-muted"><a href="https://wa.me/<?= htmlspecialchars($info_toko['nomor_wa']); ?>" target="_blank"><?= htmlspecialchars($info_toko['nomor_wa']); ?></a></p>
                    </div>
                    <div class="col-md-6 mb-4">
                        <h5><i class="bi bi-envelope-fill text-primary me-2"></i>Email</h5>
                        <p class="text-muted"><?= htmlspecialchars($info_toko['email']); ?></p>
                    </div>
                    <div class="col-md-6 mb-4">
                        <h5><i class="bi bi-clock-fill text-info me-2"></i>Jam Operasional</h5>
                        <p class="text-muted"><?= htmlspecialchars($info_toko['jam_operasional']); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="text-center mt-5">
    <h3 class="section-title">Lokasi Kami</h3>
</div>
<div class="ratio ratio-16x9 mt-5 rounded shadow">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.135709!2d110.855108!3d-7.559675!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a15c89b4d8bcd%3A0x5d6d3e2f9f2d5e6!2
        sUniversitas%20Sebelas%20Maret!5e0!3m2!1sid!2sid!4vXXXXXXXXXXXX" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>

<?php include 'templates/footer.php'; ?>