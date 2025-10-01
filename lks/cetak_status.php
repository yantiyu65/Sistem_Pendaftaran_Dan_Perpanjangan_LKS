<?php
session_start();
include '../koneksi.php';

// Periksa sesi login
if (isset($_SESSION['id'])) {
    $id = $_SESSION['id']; // ID user dari sesi login

    // Ambil data pendaftaran
    $queryPendaftaran = mysqli_query($db, "SELECT * FROM pendaftaran WHERE id = '$id'");
    $dataPendaftaran = mysqli_fetch_array($queryPendaftaran);

    // Ambil data perpanjangan
    $queryPerpanjangan = mysqli_query($db, "SELECT * FROM perpanjangan WHERE id = '$id'");
    $dataPerpanjangan = mysqli_fetch_array($queryPerpanjangan);

    // Atur header langsung ke mode cetak
    header("Content-Type: text/html");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Status</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        @media print {
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
            }
            h2, h4 {
                text-align: center;
                margin-bottom: 20px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 20px;
            }
            table, th, td {
                border: 1px solid black;
            }
            th, td {
                padding: 10px;
                text-align: left;
            }
            .no-print {
                display: none; /* Tidak ditampilkan di mode cetak */
            }
        }
    </style>
    <script>
        // Langsung memicu dialog cetak
        window.onload = function() {
            window.print();
        };
    </script>
</head>
<body>
    <div class="container">
        <h2>Status Pendaftaran dan Perpanjangan LKS</h2>

        <!-- Status Pendaftaran -->
        <h4>Status Pendaftaran</h4>
        <table>
            <tr>
                <th>Nama</th>
                <td><?php echo isset($dataPendaftaran['nama']) ? $dataPendaftaran['nama'] : '-'; ?></td>
            </tr>
            <tr>
                <th>Status</th>
                <td><?php echo isset($dataPendaftaran['status']) ? $dataPendaftaran['status'] : '-'; ?></td>
            </tr>
        </table>

        <!-- Status Perpanjangan -->
        <h4>Status Perpanjangan</h4>
        <table>
            <tr>
                <th>Nama</th>
                <td><?php echo isset($dataPerpanjangan['nama']) ? $dataPerpanjangan['nama'] : '-'; ?></td>
            </tr>
            <tr>
                <th>Status</th>
                <td><?php echo isset($dataPerpanjangan['status']) ? $dataPerpanjangan['status'] : '-'; ?></td>
            </tr>
        </table>
    </div>
</body>
</html>

<?php
} else {
    // Jika sesi tidak ada, kembalikan ke halaman login
    echo "<script>
            alert('Silahkan Login Terlebih Dahulu!');
            window.location = '../login.php';
          </script>";
}
?>
