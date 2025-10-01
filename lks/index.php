<?php
session_start();
include '../koneksi.php';

if (isset($_SESSION['sesi'])) {
    $id = $_SESSION['id']; // ID user dari sesi login

    // Ambil data tanggal_kunjungan dari tabel jadwal_kunjungan berdasarkan id user
    $query = mysqli_query($db, "SELECT tanggal_kunjungan FROM jadwal_kunjungan WHERE id = '$id'");
    $data = mysqli_fetch_array($query);

    // Header
    $header = "- Home";
    include_once 'header.php';
?>

<!-- Container -->
<div class="container py-3">
    <div class="card">
        <h3 class="card-header text-center">
            Selamat Datang, <?php echo $_SESSION['nama']; ?>
        </h3>
        <div class="card-body text-center">
            <?php 
            // Cek jika tanggal kunjungan ada
            if (!empty($data['tanggal_kunjungan'])) { 
            ?>
                <div class="alert alert-info" role="alert">
                    <h5><strong>Jadwal Kunjungan Anda:</strong></h5>
                    <p><strong><?php echo date("l, d F Y", strtotime($data['tanggal_kunjungan'])); ?></strong></p>
                </div>
            <?php 
            } else { 
            ?>
                <div class="alert alert-warning" role="alert">
                    <p>Belum ada jadwal kunjungan yang tersedia untuk Anda.</p>
                </div>
            <?php 
            } 
            ?>
        </div>
    </div>
</div>

<?php
} else {
    echo "<script>
            alert('Silahkan Login Terlebih Dahulu!');
            window.location = '../login.php';
        </script>";
}
?>
