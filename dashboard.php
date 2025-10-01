<?php 
include_once 'sidebarAdmin.php';

// Koneksi ke database
include_once 'koneksi.php';

// Hitung jumlah data untuk setiap tabel
$totalUsers = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) AS total FROM user"))['total'];
$totalPendaftaran = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) AS total FROM pendaftaran"))['total'];
$totalPerpanjangan = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) AS total FROM perpanjangan"))['total'];
$totalJadwalKunjungan = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) AS total FROM jadwal_kunjungan"))['total'];
$totalLaporanLks = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) AS total FROM laporan_lks"))['total'];
?>
<!-- Content Wrapper -->
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row d-flex justify-content-between">
        <!-- Total Users -->
        <div class="info-box mx-2">
          <span class="info-box-icon bg-info elevation-1"><i class="fas fa-user"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Total Users</span>
            <span class="info-box-number"><?php echo $totalUsers; ?></span>
          </div>
        </div>

        <!-- Pendaftaran -->
        <div class="info-box mx-2">
          <span class="info-box-icon bg-success elevation-1"><i class="fas fa-file-signature"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Pendaftaran</span>
            <span class="info-box-number"><?php echo $totalPendaftaran; ?></span>
          </div>
        </div>

        <!-- Perpanjangan -->
        <div class="info-box mx-2">
          <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-sync-alt"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Perpanjangan</span>
            <span class="info-box-number"><?php echo $totalPerpanjangan; ?></span>
          </div>
        </div>

        <!-- Jadwal Kunjungan -->
        <div class="info-box mx-2">
          <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-calendar-check"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Jadwal Kunjungan</span>
            <span class="info-box-number"><?php echo $totalJadwalKunjungan; ?></span>
          </div>
        </div>

        <!-- Laporan LKS -->
        <div class="info-box mx-2">
          <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-chart-line"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Laporan LKS</span>
            <span class="info-box-number"><?php echo $totalLaporanLks; ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- /.content-wrapper -->
