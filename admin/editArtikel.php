<?php
// Mulai sesi
session_start();
include '../koneksi.php';

if (isset($_SESSION['sesi'])) {
    $header = "- Pengguna";
    include 'sidebar.php';

    // Mendapatkan ID Artikel yang akan diedit
    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        // Ambil data artikel berdasarkan ID
        $result = mysqli_query($db, "SELECT * FROM artikel WHERE id = '$id'");
        $data = mysqli_fetch_assoc($result);

        if ($data) {
?>

<!-- container -->
<section class="content" style="margin-left: 250px;">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Edit Artikel</h3>
                    </div>
                    <form class="card m-4 p-4 o-hidden border-0 shadow-lg" method="post" action="proses/editArtikel.php" enctype="multipart/form-data">
                        <!-- Pilih Nama LKS -->
                        <div class="mb-3">
                            <label for="nama_lks" class="form-label">Nama LKS</label>
                            <select class="form-control" name="nama_lks" id="nama_lks" required>
                                <option value="">-- Pilih Nama LKS --</option>
                                <?php
                                $lksResult = mysqli_query($db, "SELECT id, nama FROM pendaftaran");
                                while ($row = mysqli_fetch_assoc($lksResult)) {
                                    $selected = ($data['nama_lks'] == $row['nama']) ? 'selected' : '';
                                    echo "<option value='{$row['nama']}' $selected>{$row['nama']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Input Konten Artikel -->
                        <div class="mb-3">
                            <label for="konten" class="form-label">Konten</label>
                            <textarea class="form-control" name="konten" id="konten" rows="5" required><?php echo $data['konten']; ?></textarea>
                        </div>

                        <!-- Upload Gambar -->
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Upload Gambar</label>
                            <input type="file" class="form-control" name="gambar" id="gambar" />
                            <small>Biarkan kosong jika tidak ingin mengubah gambar</small><br>
                            <!-- Menampilkan gambar lama jika ada -->
                            <?php if ($data['gambar']) { ?>
                                <img src="../uploads/<?= $data['gambar']; ?>" width="100" alt="Gambar Artikel">
                            <?php } ?>
                        </div>

                        <!-- Penulis Artikel -->
                        <div class="mb-3">
                            <label for="penulis" class="form-label">Penulis</label>
                            <input type="text" class="form-control" name="penulis" value="Admin" readonly />
                        </div>

                        <!-- Tanggal Artikel -->
                        <div class="mb-3">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" name="tanggal" value="<?= $data['tanggal']; ?>"  />
                        </div>

                        <!-- Tombol Simpan -->
                        <input type="hidden" name="id" value="<?= $data['id']; ?>" />
                        <button type="submit" name="update" class="btn btn-secondary font-weight-bold">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
        } else {
            echo "<script>alert('Artikel tidak ditemukan'); window.location = 'artikel.php';</script>";
        }
    }
    include 'footer.php';
} else {
    echo "<script>
            alert('Silahkan Login Terlebih Dahulu!');
            window.location = '../login.php';
          </script>";
}
?>
