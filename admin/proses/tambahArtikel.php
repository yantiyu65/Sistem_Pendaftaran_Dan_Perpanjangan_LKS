<?php
// Import file koneksi
if (!file_exists('../../koneksi.php')) {
    die("File koneksi.php tidak ditemukan.");
}
include '../../koneksi.php'; // Path ke file koneksi

// Fungsi ketika tombol Simpan ditekan
if (isset($_POST['simpan'])) {
    // Ambil data dari form
    $id = mysqli_real_escape_string($db, $_POST['id'] ?? '');
    $nama_lks = mysqli_real_escape_string($db, $_POST['nama_lks'] ?? '');
    $konten = mysqli_real_escape_string($db, $_POST['konten'] ?? '');
    $penulis = mysqli_real_escape_string($db, $_POST['penulis'] ?? 'Admin');
    $tanggal = mysqli_real_escape_string($db, $_POST['tanggal'] ?? date('Y-m-d'));

    // Direktori tujuan upload file
    $uploadDir = '../../uploads/';
    $file_name = '';

    // Periksa apakah ada file yang diupload
    if (!empty($_FILES['gambar']['name'])) {
        $file_name = $_FILES['gambar']['name'];
        $target_file = $uploadDir . $file_name;

        // Upload file ke direktori
        if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
            echo "<script>alert('Gagal mengupload gambar.');</script>";
            echo "<meta http-equiv='refresh' content='0; url=../tambahArtikel.php'>";
            exit;
        }
    }

    // Query untuk menyimpan data
    $query = "INSERT INTO artikel (id, nama_lks, konten, penulis, tanggal, gambar) 
              VALUES ('$id', '$nama_lks', '$konten', '$penulis', '$tanggal', '$file_name')";

    // Eksekusi query
    if (mysqli_query($db, $query)) {
        echo "<script>alert('Artikel berhasil disimpan!');</script>";
        echo "<meta http-equiv='refresh' content='0; url=../artikel.php'>";
    } else {
        echo "<script>alert('Artikel gagal disimpan! Error: " . mysqli_error($db) . "');</script>";
    }
}
?>
