<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem LKS</title>
  <link rel="icon" href="images/logo-cianjur-kabupaten.png" type="image/png">

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="app/plugins/fontawesome-free/css/all.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="app/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="app/dist/css/adminlte.min.css">
</head>
<body class="hold-transition dark-mode sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
<div class="wrapper">



  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="dashboard.php" class="brand-link">
      <img src="images/logo-cianjur-kabupaten.png" alt="logo" style="height: 50px; padding: 7px">
      <span class="brand-text font-weight-light">Sistem LKS</span>
    </a>

    <div class="sidebar">
   
      

     

      <!-- Sidebar Menu -->
      <nav class="mt-4">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
         
          <li class="nav-item">
            <a href="admin/artikel.php" class="nav-link">
            <i class="nav-icon fas fa-newspaper"></i> 
              <p>
                Artikel
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="admin/kunjungan.php" class="nav-link">
              <i class="nav-icon fas fa-calendar-alt"></i>
              <p>
                Kalender Kunjungan
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="admin/laporan.php" class="nav-link">
              <i class="nav-icon far fa-image"></i>
              <p>
                Laporan Data LKS
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="admin/user.php" class="nav-link">
            <i class="nav-icon fas fa-users"></i>
              <p>
                User
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon far fa-envelope"></i>
              <p>
                Pelayanan
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="admin/pendaftaran.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Pendaftaran LKS</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="admin/perpanjangan.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Perpanjangan LKS</p>
                </a>
              </li>
              </ul>
              <li class="nav-item">
                <a href="logout.php" class="nav-link">
                <i class="nav-icon fas fa-sign-out-alt"></i>
                <p>
                  Logout
                </p>
                </a>
              </li>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

 


  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <strong>Copyright &copy; 2024 YY.</strong>
    All rights reserved.
    
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="app/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="app/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- overlayScrollbars -->
<script src="app/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="app/dist/js/adminlte.js"></script>

<!-- PAGE PLUGINS -->
<!-- jQuery Mapael -->
<script src="app/plugins/jquery-mousewheel/jquery.mousewheel.js"></script>
<script src="app/plugins/raphael/raphael.min.js"></script>
<script src="app/plugins/jquery-mapael/jquery.mapael.min.js"></script>
<script src="app/plugins/jquery-mapael/maps/usa_states.min.js"></script>
<!-- ChartJS -->
<script src="app/plugins/chart.js/Chart.min.js"></script>

<!-- AdminLTE for demo purposes -->
<script src="app/dist/js/demo.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="app/dist/js/pages/dashboard2.js"></script>
</body>
</html>
