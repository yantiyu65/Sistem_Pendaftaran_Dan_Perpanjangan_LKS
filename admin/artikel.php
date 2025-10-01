<?php

// Buka sesi
session_start();

// Import koneksi
include '../koneksi.php';

// Fungsi set sesi jika true
if (isset($_SESSION['sesi'])) {
    $header = "- Pengguna";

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
                            <h3 class="card-title">Artikel</h3><br>
                            <a href="tambahArtikel.php">
                                <button class="btn btn-primary mt-2 text-white">Tambah Artikel</button>
                            </a>
                           <div class="card-tools mt-2">
                                <form method="GET" action="" class="d-inline">
                                    <div class="input-group input-group-sm" style="width: 250px;">
                                        <input type="text" name="table_search" class="form-control float-right"
                                               placeholder="Search" value="<?= isset($_GET['table_search']) ? $_GET['table_search'] : ''; ?>">
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-default">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama LKS</th>
                                        <th>Konten</th>
                                        <th>Penulis</th>
                                        <th>Tanggal Terbit</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Ambil input pencarian
                                    $search = isset($_GET['table_search']) ? trim($_GET['table_search']) : '';

                                    // Query SQL untuk pencarian di seluruh kolom
                                    $sql = "SELECT * FROM artikel";
                                    if (!empty($search)) {
                                        $search = mysqli_real_escape_string($db, $search);
                                        $sql .= " WHERE 
                                            nama_lks LIKE '%$search%' OR 
                                            konten LIKE '%$search%' OR 
                                            penulis LIKE '%$search%' OR 
                                            tanggal LIKE '%$search%'";
                                    }

                                    // Eksekusi query
                                    $query = mysqli_query($db, $sql);

                                    // Debugging jika query gagal
                                    if (!$query) {
                                        die("Query gagal: " . mysqli_error($db));
                                    }

                                    // Periksa apakah ada data
                                    if (mysqli_num_rows($query) > 0) {
                                        $no = 1;

                                        // Loop data tabel
                                        while ($data = mysqli_fetch_assoc($query)) { ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= htmlspecialchars($data['nama_lks']); ?></td>
                                                <td><?= htmlspecialchars($data['konten']); ?></td>
                                                <td><?= htmlspecialchars($data['penulis']); ?></td>
                                                <td><?= htmlspecialchars($data['tanggal']); ?></td>
                                                <td>
                                                    <a href="proses/hapusA.php?id=<?= $data['id']; ?>"
                                                       class="btn btn-danger"
                                                       onclick="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?')"><i class="fas fa-trash-alt"></i> </a>
                                                    <a href="editArtikel.php?id=<?= $data['id']; ?>"
                                                       class="btn btn-warning"><i class="fas fa-edit"></i></a>
                                                </td>
                                            </tr>
                                        <?php }
                                    } else {
                                        echo "<tr><td colspan='8'><center>Belum ada data!</center></td></tr>";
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
            alert('Silahkan Login Terlebih Dahulu!');
            window.location = '../login.php';
        </script>";
}

?>
