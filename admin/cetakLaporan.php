<?php
// Include koneksi
include '../koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'] ?? '';

// Query untuk mengambil data laporan berdasarkan ID
$query = "SELECT * FROM laporan_lks WHERE id = '$id'";
$result = mysqli_query($db, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Laporan tidak ditemukan!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan</title>
    <style>
        /* CSS untuk mencetak agar hasilnya rapi */
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            margin: 0 auto;
            width: 80%;
        }
        h1 {
            text-align: center;
        }
        .content {
            margin-top: 20px;
        }
        .content table {
            width: 100%;
            border-collapse: collapse;
        }
        .content table, .content th, .content td {
            border: 1px solid black;
        }
        .content th, .content td {
            padding: 8px;
            text-align: left;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Laporan LKS</h1>
        <div class="content">
            <table>
                <tr>
                    <th>Nama LKS</th>
                    <td><?= htmlspecialchars($data['nama_lks']); ?></td>
                </tr>
                <tr>
                    <th>Tanggal Kunjungan</th>
                    <td><?= htmlspecialchars($data['tanggal_kunjungan']); ?></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td><?= htmlspecialchars($data['status']); ?></td>
                </tr>
                <tr>
                    <th>Kelengkapan Dokumen</th>
                    <td><?= htmlspecialchars($data['kelengkapan_dokumen']); ?></td>
                </tr>
                <!-- Tambahkan data lainnya sesuai kebutuhan -->
            </table>
        </div>

        <!-- Tombol untuk mencetak halaman -->
        <div class="no-print" style="text-align: center; margin-top: 20px;">
            <button onclick="window.print();">Cetak</button>
        </div>
    </div>

    <script>
        // Fungsi untuk langsung mencetak ketika halaman dibuka
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
