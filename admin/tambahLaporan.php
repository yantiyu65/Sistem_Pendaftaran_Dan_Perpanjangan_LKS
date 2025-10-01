<?php
// Mulai sesi
session_start();
include '../koneksi.php';

if (isset($_SESSION['sesi'])) {
    $header = "- Pengguna";
    include 'sidebar.php';
?>

<!-- Kontainer utama -->
<section class="content" style="margin-left: 250px;">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Tambah Data Jadwal Kunjungan</h3>
                    </div>
                    <form class="card m-4 p-4 o-hidden border-0 shadow-lg" method="post" action="proses/tambahLaporan.php">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama LKS</label>
                            <select class="form-control" name="nama_lks" id="nama" required>
                                <option value="">-- Pilih Nama LKS --</option>
                                <?php
                                $result = mysqli_query($db, "SELECT id, nama, status FROM pendaftaran");
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<option value='{$row['nama']}' data-status='{$row['status']}'>{$row['nama']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_kunjungan" class="form-label">Tanggal Kunjungan</label>
                            <select class="form-control" name="tanggal_kunjungan" id="tanggal_kunjungan" required>
                                <option value="">-- Pilih Tanggal Kunjungan --</option>
                                <?php
                                $jadwalResult = mysqli_query($db, "SELECT id, nama, tanggal_kunjungan FROM jadwal_kunjungan");
                                while ($jadwalRow = mysqli_fetch_assoc($jadwalResult)) {
                                    echo "<option value='{$jadwalRow['tanggal_kunjungan']}'>{$jadwalRow['nama']} - {$jadwalRow['tanggal_kunjungan']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <input type="text" class="form-control" name="status" id="status" required />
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
                                        echo "<div class='form-check'>
                                                <input class='form-check-input' type='checkbox' name='{$id}' id='{$id}'>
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
                                        echo "<div class='form-check'>
                                                <input class='form-check-input' type='checkbox' name='{$id}' id='{$id}'>
                                                <label class='form-check-label' for='{$id}'>{$label}</label>
                                              </div>";
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>

                        <button type="submit" name="simpan" class="btn btn-secondary font-weight-bold">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    const namaLKS = document.getElementById('nama');
    const statusField = document.getElementById('status');

    namaLKS.addEventListener('change', function () {
        const selectedOption = namaLKS.options[namaLKS.selectedIndex];
        const status = selectedOption.getAttribute('data-status');
        statusField.value = status || '';
    });
</script>

<?php
    include 'footer.php';
} else {
    echo "<script>
            alert('Silahkan Login Terlebih Dahulu!');
            window.location = 'login.php';
          </script>";
}
?>