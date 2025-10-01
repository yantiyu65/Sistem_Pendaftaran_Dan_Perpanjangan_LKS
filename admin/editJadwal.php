<?php
// buka sesi
session_start();
include '../koneksi.php';

if (isset($_SESSION['sesi'])) {
    $header = "- Pengguna";
    include 'sidebar.php';

    // Ambil ID dari jadwal yang akan diedit
    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        // Query untuk mendapatkan data jadwal berdasarkan ID
        $query = mysqli_query($db, "SELECT * FROM jadwal_kunjungan WHERE id = '$id'");
        $data = mysqli_fetch_assoc($query);

        if (!$data) {
            echo "<script>
                    alert('Data tidak ditemukan!');
                    window.location = 'kunjungan.php';
                  </script>";
            exit;
        }
    } else {
        echo "<script>
                alert('ID jadwal tidak ditemukan!');
                window.location = 'kunjungan.php';
              </script>";
        exit;
    }
?>

<!-- container -->
<section class="content" style="margin-left: 250px;">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Edit Data Jadwal Kunjungan</h3>
                    </div>
                    <form class="card m-4 p-4 o-hidden border-0 shadow-lg" method="post" action="proses/editJadwal.php">
                        <input type="hidden" name="id" value="<?php echo $data['id']; ?>" />
                        
                        <?php
                        // Ambil langsung nama LKS dari $data['nama'] yang sudah ada di tabel jadwal_kunjungan
                        $namaLKS = isset($data['nama']) && !empty($data['nama']) ? $data['nama'] : 'Nama LKS tidak ditemukan';
                        ?>

                        <label for="nama" class="form-label">Nama LKS</label>
                        <input type="text" class="form-control" name="nama" id="nama" value="<?php echo htmlspecialchars($namaLKS); ?>" readonly />


                        <div class="mb-3">
                            <label for="nisn" class="form-label">Tanggal Kunjungan</label>
                            <input type="date" class="form-control" name="tanggal_kunjungan" value="<?php echo $data['tanggal_kunjungan']; ?>" required />
                        </div>
                        <div class="mb-3">
                            <label for="keperluan" class="form-label">Keperluan</label>
                            <input type="text" class="form-control" name="keperluan" value="<?php echo $data['keperluan']; ?>" required />
                        </div>
                        <div class="mb-3">
                            <label for="petugas_pendamping" class="form-label">Petugas Pendamping</label>
                            <input type="text" class="form-control" name="petugas_pendamping" value="<?php echo $data['petugas_pendamping']; ?>" readonly />
                        </div>

                        <div class="mb-3">
                        <label for="lokasi_kunjungan" class="form-label">Lokasi Kunjungan</label>
                        <input type="text" class="form-control" name="lokasi_kunjungan" id="lokasi_kunjungan" value="<?php echo $data['lokasi_kunjungan']; ?>" required readonly />

                        <!-- Script untuk mengisi lokasi_kunjungan berdasarkan pilihan LKS -->
                        <script>
                            const namaLKS = document.getElementById('nama');
                            const lokasiKunjungan = document.getElementById('lokasi_kunjungan');

                            namaLKS.addEventListener('change', function () {
                                const selectedOption = namaLKS.options[namaLKS.selectedIndex];
                                const lokasi = selectedOption.getAttribute('alamat');
                                lokasiKunjungan.value = lokasi ? lokasi : '';
                            });
                        </script>
                        </div>
                        <div class="mb-3">
                            <label for="status_kunjungan" class="form-label">Status Kunjungan</label>
                            <select class="form-control" name="status_kunjungan" required>
                                <option value="Dijadwalkan" <?php echo ($data['status_kunjungan'] === 'Dijadwalkan') ? 'selected' : ''; ?>>Dijadwalkan</option>
                                <option value="Selesai" <?php echo ($data['status_kunjungan'] === 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                                <option value="Dibatalkan" <?php echo ($data['status_kunjungan'] === 'Dibatalkan') ? 'selected' : ''; ?>>Dibatalkan</option>
                            </select>
                        </div>
                        <button type="submit" name="simpan" class="btn btn-secondary font-weight-bold">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
    include 'footer.php';
} else {
    echo "<script>
            alert('Silahkan Login Terlebih Dahulu!');
            window.location = 'login.php';
          </script>";
}
?>
