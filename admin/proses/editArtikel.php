<?php
session_start();
if (!file_exists('../../koneksi.php')) { // Disesuaikan dengan lokasi koneksi.php
    die("File koneksi.php tidak ditemukan.");
}
include '../../koneksi.php'; // Path ke file koneksi

// Periksa apakah tombol simpan ditekan
if (isset($_POST['update'])) {
    // Ambil data dari form
    $id         = mysqli_real_escape_string($db, $_POST['id']);
    $nama_lks   = mysqli_real_escape_string($db, $_POST['nama_lks']);
    $konten     = mysqli_real_escape_string($db, $_POST['konten']);
    $penulis    = mysqli_real_escape_string($db, $_POST['penulis']);
    $tanggal    = mysqli_real_escape_string($db, $_POST['tanggal']);

    // Direktori untuk upload file
    $uploadDir = '../../uploads/';
    $file_name = '';

    // Periksa apakah ada file gambar baru yang diupload
    if (!empty($_FILES['gambar']['name'])) {
        $file_name = basename($_FILES['gambar']['name']);
        $target_file = $uploadDir . $file_name;

        // Validasi upload file
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $file_extension = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if (!in_array($file_extension, $allowed_extensions)) {
            echo "<script>
                    alert('Jenis file tidak didukung. Hanya JPG, JPEG, PNG, dan GIF yang diizinkan.');
                    window.location = '../editArtikel.php?id=$id';
                  </script>";
            exit;
        }

        // Upload file baru
        if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
            echo "<script>
                    alert('Gagal mengupload gambar baru.');
                    window.location = '../editArtikel.php?id=$id';
                  </script>";
            exit;
        }
    }

    // Query UPDATE untuk menyimpan perubahan ke database
    $query = "UPDATE artikel SET 
                nama_lks = '$nama_lks',
                konten = '$konten',
                penulis = '$penulis',
                tanggal = '$tanggal'";

    // Tambahkan kolom gambar jika ada file baru
    if (!empty($file_name)) {
        $query .= ", gambar = '$file_name'";
    }

    $query .= " WHERE id = '$id'";

    // Eksekusi query
    $result = mysqli_query($db, $query);

    if ($result) {
        // Berhasil diupdate, redirect kembali ke halaman artikel
        echo "<script>
                alert('Artikel berhasil diperbarui!');
                window.location = '../artikel.php';
              </script>";
    } else {
        // Gagal diupdate, tampilkan pesan error
        echo "<script>
                alert('Terjadi kesalahan saat memperbarui artikel!');
                window.location = '../artikel.php';
              </script>";
    }
} else {
    // Jika akses file langsung tanpa submit
    echo "<script>
            alert('Akses ditolak!');
            window.location = '../artikel.php';
          </script>";
}
?>
