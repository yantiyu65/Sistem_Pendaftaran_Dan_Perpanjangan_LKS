<?php
// Membuat session
session_start();

// Import file koneksi
include '../Koneksi.php';

// Pengecekan sesi
if (isset($_SESSION['id'])) {
    $id = $_SESSION['id']; // ID user dari sesi login

    // Ambil data dari tabel pendaftaran
    $query = mysqli_query($db, "SELECT * FROM pendaftaran WHERE id = '$id'");
    $data = mysqli_fetch_array($query);

    // Ambil data dari tabel perpanjangan
    $queryPerpanjangan = mysqli_query($db, "SELECT * FROM perpanjangan WHERE id = '$id'");
    $dataPerpanjangan = mysqli_fetch_array($queryPerpanjangan);

    // Header
    $header = "- Status";
    include 'header.php';
?>
<!-- Container -->
<div class="container py-3">
    <div class="card">

        <!-- Card Header -->
        <h3 class="card-header text-center">
            Status Pendaftaran LKS
        </h3>

        <!-- Card Body -->
        <div class="card-body o-hidden border-0 shadow-lg ">

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-3">
                        <h6 class="mb-0">Nama LKS</h6>
                    </div>
                    <div class="col-sm-9 text-secondary">
                        <?php 
                        echo isset($data['nama']) ? $data['nama'] : '-';
                        ?>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-sm-3">
                        <h6 class="mb-0">Status</h6>
                    </div>
                    <div class="col-sm-9 text-secondary">
                        <?php 
                        echo isset($data['status']) ? $data['status'] : '-';
                        ?>
                    </div>
                </div>
                <hr>
                <div class="row justify-content-center">
                    <?php if ($data) { ?>
                        <a target="_blank" href="cetak_status.php" class="btn btn-primary">Cetak Status Perpanjangan</a>
                    <?php } else { ?>
                        <span class="text-danger">Belum Ada Data untuk Dicetak</span>
                    <?php } ?>
                </div>
            </div>
        </div>
        </div>
    </div>
 

<div class="card">

    <!-- Card Header -->
    <h3 class="card-header text-center">
        Status Perpanjangan LKS
    </h3>

    <!-- Card Body -->
    <div class="card-body o-hidden border-0 shadow-lg">

   
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-3">
                        <h6 class="mb-0">Nama LKS</h6>
                    </div>
                    <div class="col-sm-9 text-secondary">
                        <?php 
                        echo isset($dataPerpanjangan['nama']) ? $dataPerpanjangan['nama'] : '-';
                        ?>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-sm-3">
                        <h6 class="mb-0">Status</h6>
                    </div>
                    <div class="col-sm-9 text-secondary">
                        <?php 
                        echo isset($dataPerpanjangan['status']) ? $dataPerpanjangan['status'] : '-';
                        ?>
                    </div>
                </div>
                <hr>
                <div class="row justify-content-center">
                    <?php if ($dataPerpanjangan) { ?>
                        <a target="_blank" href="cetak_status.php" class="btn btn-primary">Cetak Status Perpanjangan</a>
                    <?php } else { ?>
                        <span class="text-danger">Belum Ada Data untuk Dicetak</span>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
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