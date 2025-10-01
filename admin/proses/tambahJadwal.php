<?php
// import file koneksi
if (!file_exists('../../koneksi.php')) { // Disesuaikan dengan lokasi koneksi.php
    die("File koneksi.php tidak ditemukan.");
}
include '../../koneksi.php'; // Path ke file koneksi

// fungsi ketika tombol Simpan ditekan
if (isset($_POST['simpan'])) {
    // Inisialisasi data POST
    $id = $_POST['id'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $tanggal_kunjungan = $_POST['tanggal_kunjungan'] ?? '';
    $lokasi_kunjungan = $_POST['lokasi_kunjungan'] ?? '';
    $petugas_pendamping = $_POST['petugas_pendamping'] ?? '';
    $keperluan = $_POST['keperluan'] ?? '';
    $status = $_POST['status_kunjungan'] ?? 'Terjadwal'; // Default status "Terjadwal"

    // Query INSERT ke database
    $query = mysqli_query($db, "INSERT INTO jadwal_kunjungan (
        id, nama, tanggal_kunjungan, lokasi_kunjungan, petugas_pendamping, keperluan, status_kunjungan
    ) VALUES (
        '$id', '$nama', '$tanggal_kunjungan', '$lokasi_kunjungan', '$petugas_pendamping', '$keperluan', '$status'
    )");

    // Pengecekan hasil query
    if ($query) {
        // Jika berhasil
        echo "<script>alert('Jadwal kunjungan berhasil disimpan!');</script>";
        echo "<meta http-equiv='refresh' content='0; url=../kunjungan.php'>";
    } else {
        // Jika gagal
        echo "<script>alert('Jadwal kunjungan gagal disimpan! Periksa kembali input Anda.');</script>";
    }
}
?>
