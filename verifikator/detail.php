<?php
// Sesi
session_start();

// Import koneksi.php
include '../koneksi.php';

// Fungsi pengecekan sesi
if (isset($_SESSION['sesi'])) {
    $header = "- Detail Informasi";
    include 'header.php';

    // Mengambil data ID dari URL
    $id = $_GET['id'];

    // Ambil data dari tabel pendaftaran
    $query = mysqli_query($db, "SELECT * FROM pendaftaran WHERE id='$id'");
    $data = mysqli_fetch_array($query);
?>

<!-- Container -->
<div class="container py-3">
    <div class="card">

        <!-- Card Header -->
        <h3 class="card-header text-center">
            Detail Data LKS
        </h3>

        <!-- Card Body -->
        <div class="card-body o-hidden border-0 shadow-lg">
            <div class="card">
                <div class="card-body">

                    <!-- Nama LKS -->
                    <div class="row">
                        <div class="col-sm-3">
                            <h6 class="mb-0">Nama LKS</h6>
                        </div>
                        <div class="col-sm-9 text-secondary">
                            <?php echo $data['nama']; ?>
                        </div>
                    </div>
                    <hr>

                    <!-- Status Pendaftaran -->
                    <div class="row">
                        <div class="col-sm-3">
                            <h6 class="mb-0">Status Pendaftaran</h6>
                        </div>
                        <div class="col-sm-9 text-secondary">
                            <?php echo $data['status']; ?>
                        </div>
                    </div>
                    <hr>

                    <!-- Iterasi untuk semua field -->
                    <?php
                    $fields = [
                        'kebLay' => 'Kebutuhan Layanan',
                        'suPer' => 'Surat Permohonan',
                        'suDos' => 'Surat Domisili',
                        'suOrg' => 'Surat Organisasi',
                        'fotoP' => 'Foto Pengurus',
                        'proker' => 'Proker',
                        'adart' => 'ADART',
                        'npwp' => 'NPWP',
                        'rekening' => 'Rekening',
                        'laporanKegiatan' => 'Laporan Kegiatan',
                        'fotoK' => 'Foto Kegiatan',
                        'bidang' => 'Bidang',
                        'keputusanMenteri' => 'Keputusan Menteri',
                        'fotoBangunan' => 'Foto Bangunan',
                        'suratMitra' => 'Surat Mitra',
                        'sumberDana' => 'Sumber Dana',
                        'akta' => 'Akta',
                        'alamat' => 'Alamat',
                    ];

                    foreach ($fields as $key => $label) {
                        ?>
                        <div class="row">
                            <div class="col-sm-3">
                                <h6 class="mb-0"><?php echo $label; ?></h6>
                            </div>
                            <div class="col-sm-9 text-secondary">
                                <?php if (!empty($data[$key])): ?>
                                    <?php if (in_array($key, ['fotoP', 'fotoK', 'fotoBangunan'])): ?>
                                        <img src="/sistemLks/uploads/<?php echo $data[$key]; ?>" 
                                             alt="<?php echo $label; ?>" width="150" class="img-thumbnail">
                                    <?php elseif (pathinfo($data[$key], PATHINFO_EXTENSION) === 'pdf'): ?>
                                        <a href="/sistemLks/uploads/<?php echo $data[$key]; ?>" 
                                           target="_blank" class="btn btn-info btn-sm">Lihat <?php echo $label; ?></a>
                                    <?php else: ?>
                                        <?php echo $data[$key]; ?>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-danger">File tidak tersedia</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <hr>
                        <?php
                    }
                    ?>

                    <!-- Tombol Aksi -->
                    <div class="row justify-content-center">
                        <a target="_blank" onclick="window.print()" class="btn btn-primary">Cetak</a>
                        <a role="button" name="submit" href="../proses/proses_diterima.php?id=<?= $data['id']; ?>" class="btn mx-2 btn-success">Diterima</a>
                        <a role="button" name="submit" href="../proses/proses_ditolak.php?id=<?= $data['id']; ?>" class="btn mx-2 btn-danger">Tidak Diterima</a>
                    </div>
                </div>
            </div>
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
