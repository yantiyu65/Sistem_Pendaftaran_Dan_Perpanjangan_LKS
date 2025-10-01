<?php
session_start();
if (!file_exists('../../koneksi.php')) { // Disesuaikan dengan lokasi koneksi.php
    die("File koneksi.php tidak ditemukan.");
}
include '../../koneksi.php'; // Path ke file koneksi


// Periksa apakah tombol simpan ditekan
if (isset($_POST['simpan'])) {
    // Ambil data dari form
    $id                 = $_POST['id'];
    $nama = $_POST['nama'];
    $tanggal_kunjungan  = $_POST['tanggal_kunjungan'];
    $lokasi_kunjungan = $_POST['lokasi_kunjungan'];
    $keperluan          = $_POST['keperluan'];
    $petugas_pendamping = $_POST['petugas_pendamping'];
    $status_kunjungan   = $_POST['status_kunjungan'];

    // Query UPDATE untuk menyimpan perubahan ke database
    $query = "UPDATE jadwal_kunjungan SET 
                nama = '$nama', tanggal_kunjungan = '$tanggal_kunjungan', lokasi_kunjungan = '$lokasi_kunjungan',petugas_pendamping = '$petugas_pendamping', 
                keperluan = '$keperluan', 
                status_kunjungan = '$status_kunjungan'
              WHERE id = '$id'";

    // Eksekusi query
    $result = mysqli_query($db, $query);

    if ($result) {
        // Berhasil diupdate, redirect kembali ke halaman kunjungan
        echo "<script>
                alert('Data berhasil diperbarui!');
                window.location = '../kunjungan.php';
              </script>";
    } else {
        // Gagal diupdate, tampilkan pesan error
        echo "<script>
                alert('Terjadi kesalahan saat memperbarui data!');
                window.location = '../kunjungan.php';
              </script>";
    }
} else {
    // Jika akses file langsung tanpa submit
    echo "<script>
            alert('Akses ditolak!');
            window.location = '../kunjungan.php';
          </script>";
}
?>
