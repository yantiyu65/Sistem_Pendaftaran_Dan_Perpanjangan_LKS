<?php

// inisialisasi variabel 
$server = 'localhost';
$user = 'root';
$password = '';
$nama_database = 'sistem';

// fungsi menghubungkan ke database
$db = mysqli_connect($server, $user, $password, $nama_database);

// fungsi pengkondisian database
if (!$db) {

    // jika tidak terhubung 
    die('Gagal terhubung dengan database: ' . mysqli_connect_error());
}


function hapus($id){
    global $db;

    mysqli_query($db, "DELETE FROM user WHERE id = $id");

    return mysqli_affected_rows($db);
}
function hapusP($id){
    global $db;

    mysqli_query($db, "DELETE FROM pendaftaran WHERE id = $id");

    return mysqli_affected_rows($db);
}
function hapusPP($id){
    global $db;

    mysqli_query($db, "DELETE FROM perpanjangan WHERE id = $id");

    return mysqli_affected_rows($db);
}
function hapusJ($id){
    global $db;

    mysqli_query($db, "DELETE FROM jadwal_kunjungan WHERE id = $id");

    return mysqli_affected_rows($db);
}
function hapusL($id){
    global $db;

    mysqli_query($db, "DELETE FROM laporan_lks WHERE id = $id");

    return mysqli_affected_rows($db);
}
function hapusA($id){
    global $db;

    mysqli_query($db, "DELETE FROM artikel WHERE id = $id");

    return mysqli_affected_rows($db);
}
?>


