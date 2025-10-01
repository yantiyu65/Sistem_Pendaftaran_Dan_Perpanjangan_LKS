<?php
// import file koneksi
include '../koneksi.php';

// fungsi ketika tombol Simpan ditekan
if (isset($_POST['simpan'])) {
    // Inisialisasi data POST
    $id = $_POST['id'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $npwp = $_POST['npwp'] ?? '';
    $rekening = $_POST['rekening'] ?? '';
    $sumberDana = $_POST['sumberDana'] ?? '';
    $status = "Tahap Administrasi";
    $alamat =  $_POST['alamat'] ?? '';



    // Direktori tujuan upload file
    $uploadDir = '../uploads/';
    $allowedExtensions = ['doc', 'docx', 'pdf', 'png', 'jpg', 'jpeg'];

    // Validasi dan proses file upload
    foreach ($_FILES as $key => $file) {
        if (!empty($file['name'])) {
            $fileName = $file['name'];
            $fileTmp = $file['tmp_name'];
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            // Validasi ekstensi file
            if (in_array($fileExt, $allowedExtensions)) {
                move_uploaded_file($fileTmp, $uploadDir . $fileName);
            } else {
                echo "<script>alert('File $fileName memiliki format tidak diizinkan! Hanya format: .doc, .docx, .pdf, .png, .jpg, .jpeg yang diperbolehkan.');</script>";
                echo "<meta http-equiv='refresh' content='0; url=../lks/pendaftaran.php'>";
                exit; // Hentikan proses jika ada file dengan format tidak valid
            }
        }
    }

    
  // Query INSERT ke database
        $query = mysqli_query($db, "INSERT INTO perpanjangan(
            id, nama, layanan, suratPermohonan, suratDomisili, suOrg, fotoP, proker, adart, npwp, rekening, laporanKegiatan, fotoK, bidang, keputusanMenteri, fotoBangunan, suratMitra, sumberDana, akta, status, alamat
        ) VALUES (
            '$id', '$nama', '{$_FILES['layanan']['name']}', '{$_FILES['suratPermohonan']['name']}', '{$_FILES['suratDomisili']['name']}', '{$_FILES['suOrg']['name']}', 
            '{$_FILES['fotoP']['name']}', '{$_FILES['proker']['name']}', '{$_FILES['adart']['name']}', '$npwp', '$rekening', '{$_FILES['laporanKegiatan']['name']}',
            '{$_FILES['fotoK']['name']}', '{$_FILES['bidang']['name']}', '{$_FILES['keputusanMenteri']['name']}', '{$_FILES['fotoBangunan']['name']}',
            '{$_FILES['suratMitra']['name']}', '$sumberDana', '{$_FILES['akta']['name']}', '$status', '$alamat'
        )");

     // Pengecekan hasil query
     if ($query) {
        // Jika berhasil
        echo "<script>alert('Data berhasil disimpan!');</script>";
        echo "<meta http-equiv='refresh' content='0; url=../lks/status.php'>";
    } else {
        // Jika gagal
        echo "<script>alert('Data gagal disimpan! Periksa kembali input Anda.');</script>";
    }
}
?>
