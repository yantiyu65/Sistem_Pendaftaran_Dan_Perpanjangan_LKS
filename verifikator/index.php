<?php

session_start();

include '../koneksi.php';

if(isset($_SESSION['sesi'])) {

    $header = "- Dashboard";
    include_once 'header.php';

   // Menghitung data "Diterima" dari tabel pendaftaran dan perpanjangan
    $query_diterima = mysqli_query($db, "
    SELECT id FROM pendaftaran WHERE status='Diterima'
    UNION ALL
    SELECT id FROM perpanjangan WHERE status='Diterima'
    ");
    $num_diterima = mysqli_num_rows($query_diterima);

    // Menghitung data "Tidak Diterima" dari tabel pendaftaran dan perpanjangan
    $query_ditolak = mysqli_query($db, "
    SELECT id FROM pendaftaran WHERE status='Tidak Diterima'
    UNION ALL
    SELECT id FROM perpanjangan WHERE status='Tidak Diterima'
");
$num_ditolak = mysqli_num_rows($query_ditolak);
    // jadwal kunjungan
    $query_jadwal = mysqli_query($db, "SELECT id FROM jadwal_kunjungan");
    $num_jadwal = mysqli_num_rows($query_jadwal);


?>

<div class="container-fluid px-4">
    <h2 class="mt-4 text-secondary">Dashboard Verifikator</h2>
    <hr>
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4 shadow-lg">
                <div class="card-body font-weight-bolder d-flex align-items-center justify-content-between">
                    <div>LKS Diterima</div>
                    <div><?php echo $num_diterima ?></div>
                    <div><i class="fas fa-user-graduate fa-2x"></i></div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="diterima.php">Lihat Detail Siswa</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white mb-4 shadow-lg">
                <div class="card-body font-weight-bolder d-flex align-items-center justify-content-between">
                    <div>LKS Ditolak</div>
                    <div><?php echo $num_ditolak ?></div>
                    <div><i class="fas fa-user-graduate fa-2x"></i></div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="ditolak.php">Lihat Detail Siswa</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-info text-white mb-4 shadow-lg">
                <div class="card-body font-weight-bolder d-flex align-items-center justify-content-between">
                    <div>Jadwal Kunjungan LKS</div>
                    <div><?php echo $num_jadwal ?></div>
                    <div><i class="fas fa-calendar-alt fa-2x"></i></div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="jadwal_kunjungan.php">Lihat Jadwal Kunjungan</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        
    </div>
</div>

<?php

} else {
    echo "<script>
        alert('Silahkan Login Terlebih Dahulu!');
        window.location = 'login.php';
    </script>";
};

?>
