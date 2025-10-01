<?php
// Mulai sesi
session_start();
include '../koneksi.php';

if (isset($_SESSION['sesi'])) {
    $header = "- Pengguna";
    include 'sidebar.php';
?>

<!-- container -->
<section class="content" style="margin-left: 250px;">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Tambah Artikel</h3>
                    </div>
                    <form class="card m-4 p-4 o-hidden border-0 shadow-lg" method="post" action="proses/tambahArtikel.php">
                        <!-- Pilih Nama LKS -->
                        <div class="mb-3">
                            <label for="nama_lks" class="form-label">Nama LKS</label>
                            <select class="form-control" name="nama_lks" id="nama_lks" required>
                            <option value="">-- Pilih Nama LKS --</option>
                                <?php
                                $query = "
                                    SELECT id, nama, fotoBangunan FROM pendaftaran
                                    UNION
                                    SELECT id, nama, fotoBangunan FROM perpanjangan
                                ";
                                $result = mysqli_query($db, $query);

                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<option value='{$row['nama']}' data-foto='{$row['fotoBangunan']}'>{$row['nama']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Input Konten Artikel -->
                        <div class="mb-3">
                            <label for="konten" class="form-label">Konten</label>
                            <textarea class="form-control" name="konten" id="konten" rows="5" required></textarea>
                        </div>

                        <!-- Tampilkan Gambar Otomatis -->
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar</label>
                            <input type="text" class="form-control" id="gambar" name="gambar" readonly />
                        </div>

                        <!-- Penulis Artikel (Default Admin) -->
                        <div class="mb-3">
                            <label for="penulis" class="form-label">Penulis</label>
                            <input type="text" class="form-control" name="penulis" value="Admin" readonly />
                        </div>

                        <!-- Tanggal Artikel -->
                        <div class="mb-3">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="datetime-local" class="form-control" name="tanggal" 
                                value="<?= isset($data['tanggal']) ? date('Y-m-d\TH:i', strtotime($data['tanggal'])) : date('Y-m-d\TH:i'); ?>" 
                                required />
                        </div>

                        <!-- Tombol Simpan -->
                        <button type="submit" name="simpan" class="btn btn-secondary font-weight-bold">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Otomatis isi input gambar berdasarkan pilihan LKS
    document.getElementById('nama_lks').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const foto = selectedOption.getAttribute('data-foto');
        document.getElementById('gambar').value = foto;
    });
</script>

<?php
    include 'footer.php';
} else {
    echo "<script>
            alert('Silahkan Login Terlebih Dahulu!');
            window.location = '../login.php';
          </script>";
}
?>
