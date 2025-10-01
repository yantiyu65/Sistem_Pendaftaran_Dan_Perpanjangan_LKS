<?php 
    include_once '../koneksi.php';

    $id = $_GET["id"];

    if ( hapusPP($id) > 0) {
        echo "
        <script>
        alert('data berhasil dihapus');
        document.location.href = 'perpanjangan.php'
        </script>
        ";
        
    }else{
        echo "
            <script>
            alert('data gagal dihapus');
            document.location.href = 'perpanjangan.php'
            </script>
            ";
    }
?>