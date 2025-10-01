<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../images/logo-cianjur-kabupaten.png" type="image/png">

    <!-- Import Bootstrap CSS -->
    <link rel="stylesheet" href="../styles/bootstrap/css/bootstrap.min.css">

    <!-- Import Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap" rel="stylesheet">

    <!-- Title -->
    <title>Sistem LKS <?php echo $header; ?></title>
</head>

<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-5">
        <a class="navbar-brand" href="index.php">
            <img src="../images/logo-cianjur-kabupaten.png" alt="logo" style="height: 50px; padding: 7px">
            Sistem LKS
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigasi -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link" href="pendaftaran.php">Pendaftaran</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="perpanjangan.php">Perpanjangan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="status.php">Status</a>
                </li>
                
            </ul>

            <!-- Tombol Logout -->
            <form class="form-inline my-2 my-lg-0">
                <a class="btn btn-light" href="../logout.php">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                </a>
            </form>
        </div>
    </nav>
</body>
</html>
