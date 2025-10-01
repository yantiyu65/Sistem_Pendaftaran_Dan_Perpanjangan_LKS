<?php 
include_once 'header.php';
include_once 'koneksi.php'; // Pastikan file koneksi database

// Ambil ID dari parameter URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Query untuk mengambil data artikel berdasarkan ID
$query = "SELECT * FROM artikel WHERE id = $id LIMIT 1";
$result = mysqli_query($db, $query);

// Validasi jika artikel ditemukan
if ($result && mysqli_num_rows($result) > 0) {
    $artikel = mysqli_fetch_assoc($result);
} else {
    echo "<div class='container p-5'><div class='alert alert-danger'>Artikel tidak ditemukan.</div></div>";
    
    exit;
}
?>

<div class="container p-5">
    <div class="row">
        <!-- Bagian Gambar -->
        <div class="col-md-4">
            <img src="/sistemLKS/uploads/<?= htmlspecialchars($artikel['gambar'] ?? 'default.jpg'); ?>" 
                 alt="<?= htmlspecialchars($artikel['nama_lks'] ?? 'Tidak ada nama'); ?>" 
                 class="img-fluid rounded shadow-sm">
        </div>
        <!-- Bagian Konten -->
        <div class="col-md-8">
            <h2><?= htmlspecialchars($artikel['nama_lks']); ?></h2>
            <p><small class="text-muted">Diterbitkan pada: <?= htmlspecialchars($artikel['tanggal']); ?></small></p>
            <p><?= nl2br(htmlspecialchars($artikel['konten'])); ?></p>
            <a href="index.php" class="btn btn-primary mt-3">&laquo; Kembali ke Beranda</a>
        </div>
    </div>
</div>

