<?php
session_start();

include '../koneksi.php';

if (isset($_SESSION['sesi'])) {

    $header = "- Jadwal kunjungan LKS";
    include_once 'header.php';

?>
<!-- container -->
<div class="container">
    <div class="card my-2">
        <h3 class="card-header text-center">Jadwal Kunjungan LKS</h3>
        <div class="card-body container o-hidden border-0 shadow-lg">

            <!-- Tabel Data Diterima -->
            <table class="table table-bordered nowrap" id="dataTable">
                <thead class="thead-dark">
                    <tr>
                        <th>NO</th>
                        <th>NAMA LKS</th>
                        <th>Alamat</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                //mengambil data dari tabel jadwal_kunjungan
                $query = mysqli_query($db, "SELECT * FROM jadwal_kunjungan");
                $no = 1;

                if (mysqli_num_rows($query) > 0) {
                    while ($data = mysqli_fetch_array($query)) {
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $data['nama']; ?></td>
                        <td><a href="https://www.google.com/maps?q=<?= urlencode($data['lokasi_kunjungan']); ?>" 
                               target="_blank">
                                <?= $data['lokasi_kunjungan']; ?>
                            </a></td>
                    </tr>
                <?php
                    }
                } else {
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
            window.location = '../login.php';
        </script>";
}
?>
