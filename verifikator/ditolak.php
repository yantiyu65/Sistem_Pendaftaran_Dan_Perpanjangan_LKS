<?php
session_start();

include '../koneksi.php';

if (isset($_SESSION['sesi'])) {

    $header = "- Data LKS Diterima";
    include_once 'header.php';

?>
<!-- container -->
<div class="container">
    <div class="card my-2">
        <h3 class="card-header text-center">Data LKS Ditolak</h3>
        <div class="card-body container o-hidden border-0 shadow-lg">

            <!-- Tabel Data Diterima -->
            <table class="table table-bordered nowrap" id="dataTable">
                <thead class="thead-dark">
                    <tr>
                        <th>NO</th>
                        <th>NAMA LKS</th>
                        <th>FOTO LKS</th>
                        <th>STATUS PENERIMAAN</th>
                        <th>SUMBER</th>
                        <th>DETAIL LKS</th>
                    </tr>
                </thead>
                <tbody>
                    
                <?php  
                    // Query data dari tabel pendaftaran dengan status Diterima
                    $query_pendaftaran = mysqli_query($db, "SELECT *, 'Pendaftaran' AS sumber FROM pendaftaran WHERE status='Tidak Diterima'");
                    
                    // Query data dari tabel perpanjangan dengan status Diterima
                    $query_perpanjangan = mysqli_query($db, "SELECT *, 'Perpanjangan' AS sumber FROM perpanjangan WHERE status='Tidak Diterima'");

                    // Gabungkan hasil query
                    $all_data = array_merge(mysqli_fetch_all($query_pendaftaran, MYSQLI_ASSOC), mysqli_fetch_all($query_perpanjangan, MYSQLI_ASSOC));

                    // Cek apakah ada data
                    if (!empty($all_data)) {
                        $no = 1;
                        
                        // Loop untuk menampilkan semua data
                        foreach ($all_data as $data) {
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $data['nama']; ?></td>
                        <td><img src="<?php echo '/sistemLks/uploads/' . $data['fotoBangunan']; ?>" width="50"></td>
                        <td><?= $data['status']; ?></td>
                        <td><?= $data['sumber']; ?></td>
                        <td>
                            <a role="button" name="submit" href="detailP.php?id=<?= $data['id']; ?>" class="btn btn-sm btn-secondary">Lihat Detail</a>
                        </td>
                    </tr>
                <?php 
                        }
                    } else {
                        // Jika tidak ada data
                        echo "<tr><td colspan='6'><center>Belum ada data!</center></td></tr>";
                    }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
} else {
    echo "<script>
            alert('Silahkan Login Terlebih Dahulu!');
            window.location = 'login.php';
        </script>";
}
?>
