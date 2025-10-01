<?php

// import file koneksi
include '../koneksi.php';

// fungsi ketika tombol register ditekan
if(isset($_POST['submit'])){
    extract($_POST);

    // Validasi password minimal 8 karakter
    if(strlen($pass) < 8) {
        echo "<script>alert('Password harus minimal 8 karakter!');</script>";
        echo "<meta http-equiv='refresh' content='0; url=../register.php'>";
        exit; // Hentikan eksekusi jika password tidak valid
    }

    // menginisialisasi variabel dengan data yang diinputkan
    $nama = mysqli_real_escape_string($db, $_POST['name']);
    $pass = mysqli_real_escape_string($db, $_POST['pass']);
    $posisi = "lks";

    // memasukkan data inputan ke tabel user
    $query = mysqli_query($db, "INSERT INTO user(name, pass, type) VALUES ('$nama','$pass', '$posisi')");

    // fungsi pengecekan $query
    if($query) {
        // jika berhasil tampilkan alert berhasil dan load ke halaman login.php
        echo "<script>alert('Berhasil Register')</script>";
        echo "<meta http-equiv='refresh' content='0; url=../login.php'>";
    } else {
        // jika gagal tampilkan alert gagal 
        echo "<script>alert('Maaf, anda gagal. Pastikan data valid!')</script>";
    }
}

?>
