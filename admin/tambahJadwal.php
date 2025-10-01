<?php
// buka sesi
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
                        <h3 class="card-title">Tambah Data Jadwal Kunjungan</h3>
                    </div>
                    <form class="card m-4 p-4 o-hidden border-0 shadow-lg" method="post" action="proses/tambahJadwal.php">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama LKS</label>
                            <select class="form-control" name="nama" id="nama" required>
                                <option value="">-- Pilih Nama LKS --</option>
                                <?php
                                $result = mysqli_query($db, "SELECT id, nama, alamat FROM pendaftaran");
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<option value='{$row['nama']}' alamat='{$row['alamat']}'>{$row['nama']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="nisn" class="form-label">Tanggal Kunjungan</label>
                            <input type="date" class="form-control" name="tanggal_kunjungan" required />
                        </div>
                        <div class="mb-3">
                            <label for="keperluan" class="form-label">Keperluan</label>
                            <input type="text" class="form-control" name="keperluan" required />
                        </div>
                        <div class="mb-3">
                            <label for="petugas_pendamping" class="form-label">Petugas Pendamping</label>
                            <input type="text" class="form-control" name="petugas_pendamping" value="Staff Pemberdayaan Sosial" readonly />
                        </div>

                        <div class="mb-3">
                            <label for="lokasi_kunjungan" class="form-label">Lokasi Kunjungan</label>
                            <input type="text" class="form-control" name="lokasi_kunjungan" id="lokasi_kunjungan" required readonly/>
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
                                <option value="Dijadwalkan">Dijadwalkan</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Dibatalkan">Dibatalkan</option>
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
