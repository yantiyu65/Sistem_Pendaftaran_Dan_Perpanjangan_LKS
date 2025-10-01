<?php
// Mulai sesi
session_start();
include '../koneksi.php';

if (isset($_SESSION['sesi'])) {
    $header = "- Pengguna";
    include 'sidebar.php';

// Ambil data laporan berdasarkan ID
$id = $_GET['id'];
$query = "SELECT * FROM laporan_lks WHERE id = '$id'";
$result = mysqli_query($db, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>
            alert('Data laporan tidak ditemukan!');
            window.location = 'Laporan.php';
          </script>";
    exit();
}
?>

<!-- Kontainer utama -->
<section class="content" style="margin-left: 250px;">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Edit Data Laporan</h3>
                    </div>
                    <form class="card m-4 p-4 o-hidden border-0 shadow-lg" method="post" action="proses/editLaporan.php">
                        <input type="hidden" name="id" value="<?php echo $data['id']; ?>" />

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama LKS</label>
                            <input type="text" class="form-control" name="nama_lks" id="nama" value="<?php echo htmlspecialchars($data['nama_lks']); ?>" readonly />
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_kunjungan" class="form-label">Tanggal Kunjungan</label>
                            <input type="date" class="form-control" name="tanggal_kunjungan" id="tanggal_kunjungan" value="<?php echo htmlspecialchars($data['tanggal_kunjungan']); ?>" required />
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <input type="text" class="form-control" name="status" id="status" value="<?php echo htmlspecialchars($data['status']); ?>" required />
                        </div>

                        <div class="mb-3">
    <label for="kelengkapan_dokumen" class="form-label">Kelengkapan Dokumen</label>
    <div class="row">
        <div class="col-md-6">
            <?php
            $dokumen = [
                'kebLay' => 'Form Kebutuhan Layanan',
                'suPer' => 'Surat Permohonan Resmi Dinas Sosial',
                'suDos' => 'Surat Keterangan Domisili',
                'suOrg' => 'Struktur Organisasi',
                'bidang' => 'Bidang LKS',
                'fotoP' => 'Foto Pengurus',
            ];

            foreach ($dokumen as $id => $label) {
                $checked = isset($data[$id]) && $data[$id] == 1 ? 'checked' : '';  // Periksa apakah data sudah ada
                echo "<div class='form-check'>
                        <input class='form-check-input' type='checkbox' name='{$id}' id='{$id}' {$checked}>
                        <label class='form-check-label' for='{$id}'>{$label}</label>
                      </div>";
            }
            ?>
        </div>
        <div class="col-md-6">
            <?php
            $dokumenLain = [
                'proker' => 'Program Kerja',
                'adart' => 'AD/ART',
                'laporanKegiatan' => 'Laporan Kegiatan 1 Tahun Terakhir',
                'fotoK' => 'Data dan Foto Klien',
                'fotoBangunan' => 'Foto Bangunan',
                'suratMitra' => 'Surat Pernyataan Mitra Dinsos',
                'akta' => 'Akta Tanah',
            ];

            foreach ($dokumenLain as $id => $label) {
                $checked = isset($data[$id]) && $data[$id] == 1 ? 'checked' : '';  // Periksa apakah data sudah ada
                echo "<div class='form-check'>
                        <input class='form-check-input' type='checkbox' name='{$id}' id='{$id}' {$checked}>
                        <label class='form-check-label' for='{$id}'>{$label}</label>
                      </div>";
            }
            ?>
        </div>
    </div>
</div>

                        <button type="submit" name="update" class="btn btn-secondary font-weight-bold">Update</button>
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
