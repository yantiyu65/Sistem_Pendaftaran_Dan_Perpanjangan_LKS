<?php

session_start();

if (isset($_SESSION['sesi'])) {

    $header = "- Pendaftaran";

    // import header
    include 'header.php';

    $id_siswa = $_SESSION['sesi'];

    ?>

    <!-- container -->
    <div class="container mt-5">
        <form class="card p-4 o-hidden border-0 shadow-lg" method="post" action="../proses/proses_perpanjangan.php" enctype="multipart/form-data">

            <!-- heading -->
            <h2 class="text-center mb-4">Formulir Perpanjangan</h2>
            <fieldset>
                <legend>Data Calon LKS</legend>
                <div class="row g-3">
                     

                    <!-- Hidden input -->
                    <input type="number" name="id" value="<?php echo $id_siswa; ?>" hidden>

                    <!-- Form inputs -->
                    <div class="col-md-6">
                        <label class="form-label">Nama LKS</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Surat Permohonan Kebutuhan Layanan</label>
                        <input type="file" name="layanan" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Akta Notaris</label>
                        <input type="file" name="akta" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Surat Permohonan Resmi</label>
                        <input type="file" name="suratPermohonan" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Keputusan Menteri Hukum/HAM</label>
                        <input type="file" name="keputusanMenteri" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Surat Keterangan Domisili</label>
                        <input type="file" name="suratDomisili" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Struktur Organisasi</label>
                        <input type="file" name="suOrg" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Foto Pengurus</label>
                        <input type="file" name="fotoP" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Foto Fisik Bangunan</label>
                        <input type="file" name="fotoBangunan" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Program Kerja</label>
                        <input type="file" name="proker" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Anggaran Dasar / Rumah Tangga</label>
                        <input type="file" name="adart" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">NPWP</label>
                        <input type="text" name="npwp" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Rekening Bank</label>
                        <input type="text" name="rekening" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Laporan Kegiatan 1 Tahun Terakhir</label>
                        <input type="file" name="laporanKegiatan" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Data dan Foto Klien</label>
                        <input type="file" name="fotoK" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Bidang</label>
                        <input type="file" name="bidang" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Sumber Dana</label>
                        <input type="text" name="sumberDana" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Surat Pernyataan Mitra</label>
                        <input type="file" name="suratMitra" class="form-control">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control">
                    </div>
                    <!-- Submit button -->
                    <div class="col-12 text-center mt-4">
                        <button type="submit" name="simpan" class="btn btn-secondary">Simpan</button>
                    </div>
                </div>
            </fieldset>
        </form>
    </div>

    <?php


} else {
    echo "<script>
            alert('Silahkan Login Terlebih Dahulu!');
            window.location = 'login.php';
        </script>";
}

?>
