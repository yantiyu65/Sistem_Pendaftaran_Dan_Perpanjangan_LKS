<?php
session_start();
if (!file_exists('../../koneksi.php')) { // Disesuaikan dengan lokasi koneksi.php
    die("File koneksi.php tidak ditemukan.");
}
include '../../koneksi.php'; // Path ke file koneksi

// Fungsi untuk mengupdate laporan ketika tombol Simpan ditekan
if (isset($_POST['update'])) {
    // Ambil data dari form dan lindungi dari SQL Injection
    $id = mysqli_real_escape_string($db, $_POST['id'] ?? '');
    $nama_lks = mysqli_real_escape_string($db, $_POST['nama_lks'] ?? '');
    $tanggal_kunjungan = mysqli_real_escape_string($db, $_POST['tanggal_kunjungan'] ?? '');
    $status = mysqli_real_escape_string($db, $_POST['status'] ?? 'Terjadwal');

    // Periksa checkbox dokumen
    $checkboxes = [
        'kebLay', 'suPer', 'suDos', 'suOrg', 'bidang', 'fotoP',
        'proker', 'adart', 'laporanKegiatan', 'fotoK', 'fotoBangunan', 'suratMitra', 'akta'
    ];

    $dokumen_lengkap = true;
    foreach ($checkboxes as $checkbox) {
        if (!isset($_POST[$checkbox])) {
            $dokumen_lengkap = false;
            break;
        }
    }

    $kelengkapan_dokumen = $dokumen_lengkap ? 'Dokumen Lengkap' : 'Dokumen Tidak Lengkap';

    // Validasi format tanggal
    $tanggal_format_valid = DateTime::createFromFormat('Y-m-d', $tanggal_kunjungan);
    if (!$tanggal_format_valid) {
        echo "<script>alert('Format tanggal tidak valid!');</script>";
        exit;
    }

    // Query untuk mengupdate data menggunakan prepared statements
    $query = "UPDATE laporan_lks SET 
                nama_lks = ?, 
                tanggal_kunjungan = ?, 
                status = ?, 
                kelengkapan_dokumen = ? 
              WHERE id = ?";

    // Menyiapkan query untuk eksekusi
    if ($stmt = mysqli_prepare($db, $query)) {
        // Bind parameter
        mysqli_stmt_bind_param($stmt, "sssss", $nama_lks, $tanggal_kunjungan, $status, $kelengkapan_dokumen, $id);

        // Eksekusi query
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Data berhasil diperbarui!');</script>";
            echo "<meta http-equiv='refresh' content='0; url=../laporan.php'>";
        } else {
            echo "<script>alert('Terjadi kesalahan saat memperbarui data! Error: " . mysqli_stmt_error($stmt) . "');</script>";
        }

        // Tutup statement
        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Gagal menyiapkan query!');</script>";
    }
} else {
    // Jika akses file langsung tanpa submit
    echo "<script>alert('Akses ditolak!');</script>";
    echo "<meta http-equiv='refresh' content='0; url=../laporan.php'>";
}
?>
