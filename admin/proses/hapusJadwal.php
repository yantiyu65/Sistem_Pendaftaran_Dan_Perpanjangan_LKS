<?php 
    if (!file_exists('../../koneksi.php')) { // Disesuaikan dengan lokasi koneksi.php
        die("File koneksi.php tidak ditemukan.");
    }
    include '../../koneksi.php'; // Path ke file koneksi
    
    $id = $_GET["id"];

    if ( hapusJ($id) > 0) {
        echo "
        <script>
        alert('data berhasil dihapus');
        document.location.href = '../kunjungan.php'
        </script>
        ";
        
    }else{
        echo "
            <script>
            alert('data gagal dihapus');
            document.location.href = '../kunjungan.php'
            </script>
            ";
    }
?>