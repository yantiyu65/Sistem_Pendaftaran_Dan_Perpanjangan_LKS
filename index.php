<?php 
include_once 'header.php';
include_once 'koneksi.php'; // Pastikan file koneksi database

// Proses Pencarian
$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = "SELECT * FROM artikel";
if (!empty($search)) {
    $query = "SELECT * FROM artikel WHERE nama_lks LIKE '%$search%' OR konten LIKE '%$search%'";

}
$result = mysqli_query($db, $query);
?>

<div class="container p-3">
    <!-- Header Section -->
    <div class="row mb-5 align-items-center">
        <div class="col-lg-1">
            <img src="/sistemLKS/images/logo-cianjur-kabupaten.png" alt="Logo" class="img-fluid" width="70">
        </div>
        <div class="col-lg-6">
            <h2 class="text-uppercase mb-0">Sistem Layanan Lembaga Kesejahteraan Sosial</h2>
            <p class="mb-0"><i class='bx bx-user me-2'></i>Contact : +62-899-9902-090</p>
            <p><i class='bx bx-map me-2'></i>Dinas Sosial Kabupaten Cianjur - Bidang Pemberdayaan Sosial</p>
        </div>
        <div class="col-lg-5">
            <!-- Google Map Embed -->
            <div class="card p-2">
                <iframe src="https://www.google.com/maps/embed?pb=!3m1!4b1!4m14!1m7!3m6!1s0x2e68531ea2cf2e7f:0xf3caa31804345e17!2sDinas+Sosial+Kabupaten+Cianjur!8m2!3d-6.8018405!4d107.1755307!16s%2Fg%2F1tfjbz75!3m5!1s0x2e68531ea2cf2e7f:0xf3caa31804345e17!8m2!3d-6.8018405!4d107.1755307!16s%2Fg%2F1tfjbz75!5m2!1sid!2sid" 
                    style="border:0;" allowfullscreen="" width="100%" height="150" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>

    <!-- Search Section -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <form class="d-flex" action="" method="GET">
                <input class="form-control me-2" type="search" placeholder="Cari artikel..." aria-label="Search" name="search" value="<?= htmlspecialchars($search); ?>">
                <button class="btn btn-primary" type="submit">Cari</button>
            </form>
        </div>
    </div>

    <!-- Artikel Section -->
    <div class="row">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="col-lg-12 mb-3">
                <div class="card mb-4 shadow-sm">
                <div class="row g-0">
                <div class="col-md-3">
            <img src="/sistemLKS/uploads/<?= htmlspecialchars($row['gambar'] ?? 'default.jpg'); ?>" 
                 alt="<?= htmlspecialchars($row['nama_lks'] ?? 'Tidak ada nama'); ?>" 
                 class="img-fluid rounded-start" style="max-height: 150px; object-fit: cover;">
        </div>
        <div class="col-md-9">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($row['nama_lks']); ?></h5>
                <p class="card-text"><?= htmlspecialchars(substr($row['konten'], 0, 100)); ?>...</p>
                <p class="card-text"><small class="text-muted"><?= htmlspecialchars($row['tanggal']); ?></small></p>
                <a href="detail_artikel.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Baca selengkapnya &raquo;</a>
            </div>
        </div>
    </div>
</div>

                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-lg-12">
                <div class="alert alert-warning" role="alert">
                    Tidak ada artikel ditemukan.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

