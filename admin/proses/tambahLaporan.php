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
    $tanggal_kunjungan = mysqli_real_escape_string($db, $_POST['tanggal_kunjungan'] ?? '');
    $status = mysqli_real_escape_string($db, $_POST['status'] ?? 'Terjadwal');

    // Periksa checkbox dokumen
    $checkboxes = [
        'kebLay', 'suPer', 'suDos', 'suOrg', 'bidang', 'fotoP',
        'proker', 'adart', 'laporanKegiatan', 'fotoK', 'fotoBangunan', 'suratMitra', 'akta'
    ];

    $dokumen_lengkap = true; // Asumsikan dokumen lengkap
    foreach ($checkboxes as $checkbox) {
        if (!isset($_POST[$checkbox])) { // Jika salah satu checkbox tidak dicentang
            $dokumen_lengkap = false;
            break;
        }
    }

    $kelengkapan_dokumen = $dokumen_lengkap ? 'Dokumen Lengkap' : 'Dokumen Tidak Lengkap';

    // Query untuk menyimpan data
    $query = "INSERT INTO laporan_lks (id, nama_lks, tanggal_kunjungan, status, kelengkapan_dokumen) 
              VALUES ('$id', '$nama_lks', '$tanggal_kunjungan', '$status', '$kelengkapan_dokumen')";

    // Eksekusi query
    if (mysqli_query($db, $query)) {
        echo "<script>alert('Laporan kunjungan berhasil disimpan!');</script>";
        echo "<meta http-equiv='refresh' content='0; url=../laporan.php'>";
    } else {
        echo "<script>alert('Laporan kunjungan gagal disimpan! Error: " . mysqli_error($db) . "');</script>";
    }
}
?>
