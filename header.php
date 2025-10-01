<!DOCTYPE html>
<html lang="id">

<!-- heading -->
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="images/logo-cianjur-kabupaten.png" type="image/png">

    
    <!-- import file css bootstrap -->
    <link rel="stylesheet" href="styles/bootstrap/css/bootstrap.min.css">
    
    <!-- import file css DataTables -->
    <link rel="stylesheet" href="styles/DataTables/datatables.min.css">

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Title -->
    <title>Sistem LKS</title>
</head>

<!-- body -->
<body>
    
    <!-- header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-5">
        <a class="navbar-brand" href="index.php">
            <img src="images/logo-cianjur-kabupaten.png" alt="logo" style="height: 50px; padding: 7px">
            Sistem LKS
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        
        <!-- menu navigasi -->
<div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
        <?php
        // Fungsi pengecekan level akun login
        if (empty($_SESSION['sesi'])) {
            // Jika tidak login
            echo '
            <li class="nav-item">
                <a class="nav-link" href="https://dinsos.cianjurkab.go.id/">Informasi</a>
            </li>';
        } elseif ($_SESSION['type'] == 'admin') {
            // Menu untuk admin
            echo '
            <li class="nav-item">
                <a class="nav-link" href="kelola_data_lks.php">Kelola Data LKS</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="kelola_data_user.php">Kelola Data User</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="kelola_laporan.php">Kelola Laporan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="kelola_jadwal_monitoring.php">Kelola Jadwal Monitoring</a>
            </li>';
        } elseif ($_SESSION['type'] == 'verify') {
            // Menu untuk verifikator
            echo '
            <li class="nav-item">
                <a class="nav-link" href="verifikasi_data_lks.php">Verifikasi Data LKS</a>
            </li>';
        } elseif ($_SESSION['type'] == 'lks') {
            // Menu untuk pengguna level LKS
            echo '
            <li class="nav-item">
                <a class="nav-link" href="pengajuan.php">Pengajuan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="perpanjangan.php">Perpanjangan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="status.php">Status</a>
            </li>';
        }
        ?>
    </ul>



            <!-- tombol login/logout -->
            <form class="form-inline my-2 my-lg-0">
             <?php
            if (empty($_SESSION['sesi'])) {
                // Jika belum login, tampilkan tombol Login
                 echo '<a class="btn btn-white bg-light text-center" href="login.php"><i class="fas fa-sign-in-alt mr-2"></i>Login</a>';
            } else {
                // Jika sudah login, tampilkan tombol Logout
                echo '<a class="btn btn-white bg-light text-center" href="logout.php"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>';
            }
             ?>
            </form>

        </div>
    </nav>

    