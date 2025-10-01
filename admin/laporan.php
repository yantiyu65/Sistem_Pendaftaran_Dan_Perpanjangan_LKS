<?php
// Buka sesi
session_start();

// Import koneksi database
include '../koneksi.php';

// Cek sesi login
if (isset($_SESSION['sesi'])) {
    $header = "- Laporan LKS";

    // Import sidebar
    include 'sidebar.php';
?>

<!-- Container -->
<section class="content" style="margin-left: 250px;">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Laporan LKS</h3>
                        <a href="tambahLaporan.php"><br>
                                <button class="btn btn-primary mt-2 text-white">Tambah Laporan</button>
                        </a>
                        <div class="card-tools">
                            <form method="GET" action="">
                                <div class="input-group input-group-sm" style="width: 200px;">
                                    <input type="text" name="search" class="form-control float-right" placeholder="Cari Nama LKS" value="<?= isset($_GET['search']) ? $_GET['search'] : ''; ?>">

                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-default">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- /.card-header -->

                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover text-nowrap">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama LKS</th>
                                    <th>Tanggal Kunjungan</th>
                                    <th>Status</th>
                                    <th>Kelengkapan Dokumen</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Search filter
                                $search = isset($_GET['search']) ? $_GET['search'] : '';

                                // Query database dengan filter pencarian
                                $query = mysqli_query($db, "SELECT * FROM laporan_lks WHERE nama_lks LIKE '%$search%'");
                                
                                if (mysqli_num_rows($query) > 0) {
                                    $no = 1;
                                    while ($data = mysqli_fetch_assoc($query)) {
                                        ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= htmlspecialchars($data['nama_lks']); ?></td>
                                            <td><?= htmlspecialchars($data['tanggal_kunjungan']); ?></td>
                                            <td><?= htmlspecialchars($data['status']); ?></td>
                                            <td><?= htmlspecialchars($data['kelengkapan_dokumen']); ?></td>
                                            <td>
                                                <a href="proses/hapusLaporan.php?id=<?= $data['id']; ?>" class="btn btn-danger btn" onclick="return confirm('Yakin ingin menghapus data ini?')">  <i class="fas fa-trash-alt"></i> </a>
                                                <a href="editLaporan.php?id=<?= $data['id']; ?>"
                                                class="btn btn-warning"> <i class="fas fa-edit"></i></a>
                                                <a href="cetakLaporan.php?id=<?= $data['id']; ?>" class="btn btn-success" target="_blank"><i class="fas fa-print"></i></a>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='6' class='text-center'>Belum ada data atau data tidak ditemukan!</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>
    </div>
</section>

<?php
    include 'footer.php';
} else {
    echo "<script>
            alert('Silakan Login Terlebih Dahulu!');
            window.location = 'login.php';
          </script>";
}
?>
