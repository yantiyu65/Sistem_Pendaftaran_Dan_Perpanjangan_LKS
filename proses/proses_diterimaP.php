<?php

// import file koneksi.php
include '../koneksi.php';

// inisialisasi variabel id dan status
$id = $_GET['id'];
$status = "Diterima"; // Ubah status menjadi 'Diterima'

// pastikan id ada
if (isset($id)) {
    // mengubah data status pendaftaran menjadi Diterima
    $query = mysqli_query ($db, "UPDATE perpanjangan SET status = '$status' WHERE id ='$id'");

    // cek apakah query berhasil
    if ($query) {
        // jika berhasil redirect ke halaman index.php
        echo "<meta http-equiv='refresh' content='0; url=../verifikator/index.php'>";
    } else {
        // jika gagal tampilkan alert
        echo "<script type='text/javascript'>
                alert('Gagal mengupdate status');
                window.location = '../verifikator/index.php'; // kembali ke halaman utama
              </script>";
    }
} else {
    // jika id tidak ditemukan
    echo "<script type='text/javascript'>
            alert('ID tidak ditemukan!');
            window.location = '../verifikator/index.php';
          </script>";
}
?>
