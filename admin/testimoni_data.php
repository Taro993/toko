<?php
$page_title = 'Manajemen Testimoni';
include 'templates/header.php';

// Query untuk mengambil semua data testimoni
$query = "SELECT * FROM testimoni ORDER BY tanggal_dibuat DESC";
$result = mysqli_query($koneksi, $query);
?>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Testimoni</h5>
        <a href="testimoni_tambah.php" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Testimoni Baru
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Foto</th>
                        <th scope="col">Nama Pelanggan</th>
                        <th scope="col">Isi Testimoni</th>
                        <th scope="col">Status</th>
                        <th scope="col" style="width: 15%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0) : ?>
                        <?php $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td>
                                    <?php if (!empty($row['foto_pelanggan'])) : ?>
                                        <img src="../uploads/testimoni/<?= htmlspecialchars($row['foto_pelanggan']); ?>" width="80" class="img-thumbnail">
                                    <?php else : ?>
                                        <span class="text-muted">Tidak Ada</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($row['nama_pelanggan']); ?></td>
                                <td style="min-width: 300px;"><?= htmlspecialchars($row['isi_testimoni']); ?></td>
                                <td>
                                    <?php if ($row['is_tampil'] == 1) : ?>
                                        <span class="badge bg-success">Ditampilkan</span>
                                    <?php else : ?>
                                        <span class="badge bg-secondary">Disembunyikan</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="testimoni_edit.php?id=<?= $row['id_testimoni']; ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="testimoni_hapus.php?id=<?= $row['id_testimoni']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus testimoni ini?');">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada testimoni.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>