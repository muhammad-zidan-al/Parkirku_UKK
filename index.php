<?php
include("auth.php");
require_once('config/koneksi.php');

?>

<?php
    $role = $_SESSION['role'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>ParkirKu - <?= $role;?> </title>
    <link rel="icon" href="assets/img/parking.png">

    <!-- Font Awesome -->
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Bootstrap Icons (WAJIB di head) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <!-- Template CSS -->
    <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="assets/css/custom.css" rel="stylesheet">
    <link href="assets/css/dark-mode.css" rel="stylesheet">

    <!-- Dashboard CSS -->
    <link href="assets/css/dashboard.css" rel="stylesheet">
    <link href="assets/css/transaksi.css" rel="stylesheet">

    <!-- DataTables CSS -->
    <link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />



</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <aside class="navbar-nav sidebar accordion custom-sidebar" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <img src="assets\img\logokop.png" alt="Logo" width="20" height="auto"
                    style="font-size: 2rem; filter: drop-shadow(2px 2px 2px rgba(0,0,0,0.1));">
                <div class="sidebar-brand-text mx-2" style="font-weight: 800; letter-spacing: 1px;">
                    PARKIR<span class="text-primary">KU</span>
                </div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item <?= ($_GET['page'] ?? '') == 'dashboard' ? 'active' : '' ?>">
                <a class="nav-link" href="?page=dashboard">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>


            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                <p>Menu Utama</p>
            </div>

            <?php
                $role = $_SESSION['role'] ?? '';
            ?>

            <!-- ================= ADMIN ================= -->
            <?php if ($role == 'admin') : ?>

            <li class="nav-item <?= ($_GET['page'] ?? '') == 'pengguna' ? 'active' : '' ?>">
                <a class="nav-link" href="?page=pengguna">
                    <i class="bi bi-people-fill"></i>
                    <span>Data Pengguna</span>
                </a>
            </li>

            <li class="nav-item <?= ($_GET['page'] ?? '') == 'kendaraan' ? 'active' : '' ?>">
                <a class="nav-link" href="?page=kendaraan">
                    <i class="bi bi-car-front-fill"></i>
                    <span>Data Kendaraan</span>
                </a>
            </li>

            <li class="nav-item <?= ($_GET['page'] ?? '') == 'tarif' ? 'active' : '' ?>">
                <a class="nav-link" href="?page=tarif">
                    <i class="bi bi-cash-coin"></i>
                    <span>Tarif ParkirKu</span>
                </a>
            </li>

            <li class="nav-item <?= ($_GET['page'] ?? '') == 'area' ? 'active' : '' ?>">
                <a class="nav-link" href="?page=area">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Area ParkirKu</span>
                </a>
            </li>

            <li class="nav-item <?= ($_GET['page'] ?? '') == 'log' ? 'active' : '' ?>">
                <a class="nav-link" href="?page=log">
                    <i class="bi bi-clock-history"></i>
                    <span>Data Log Aktivitas</span>
                </a>
            </li>

            <?php endif; ?>

            <!-- ================= PETUGAS ================= -->
            <?php if ($role == 'petugas') : ?>

            <li class="nav-item <?= ($_GET['page'] ?? '') == 'transaksi' ? 'active' : '' ?>">
                <a class="nav-link" href="?page=transaksi">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Transaksi Parkir</span>
                </a>
            </li>

            <li class="nav-item <?= ($_GET['page'] ?? '') == 'cetak_struk' ? 'active' : '' ?>">
                <a class="nav-link" href="?page=cetak_struk">
                    <i class="bi bi-printer-fill"></i>
                    <span>Cetak Struk</span>
                </a>
            </li>

            <?php endif; ?>
            <!-- ================= Owner ================= -->
            <?php if ($role == 'owner') : ?>

            <li class="nav-item <?= ($_GET['page'] ?? '') == 'rekap' ? 'active' : '' ?>">
                <a class="nav-link" href="?page=rekap">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Rekap Transaksi</span>
                </a>
            </li>

            <?php endif; ?>



            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <!-- <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div> -->

            <!-- Sidebar Profiles -->
            <?php 
            // Ambil data user yang sedang login saja, bukan semua user (tb_user)
            $id_login = $_SESSION['id_user'];
            $sql_user = "SELECT foto_profil, nama_lengkap FROM tb_user WHERE id_user = '$id_login'";
            $query_user = mysqli_query($conn, $sql_user);
            $data_user = mysqli_fetch_array($query_user);
            ?>

            <div class="sidebar-card d-none d-lg-flex m-3 p-2"
                style="background: #ffffff; border-radius: 16px; border: 1px solid #f1f1f1; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">

                <div class="d-flex align-items-center w-100">
                    <a href="#" data-toggle="modal" data-target="#profileModal"
                        class="d-flex align-items-center text-decoration-none flex-grow-1"
                        style="cursor: pointer; min-width: 0;">

                        <div class="mr-2 d-flex align-items-center justify-content-center bg-primary text-white rounded-circle"
                            style="width: 35px; height: 35px; flex-shrink: 0; overflow: hidden;">
                            <?php if (!empty($data_user['foto_profil']) && file_exists("assets/img/profile/" . $data_user['foto_profil'])) : ?>
                            <img src="assets/img/profile/<?= $data_user['foto_profil'] ?>"
                                style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else : ?>
                            <span
                                class="font-weight-bold small"><?= strtoupper(substr($data_user['nama_lengkap'], 0, 1)) ?></span>
                            <?php endif; ?>
                        </div>

                        <div style="line-height: 1.2; overflow: hidden;">
                            <p class="mb-0 small font-weight-bold text-dark text-capitalize"
                                style="font-size: 13px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                <?= $_SESSION['nama_lengkap']; ?>
                            </p>
                            <small class="text-muted" style="font-size: 11px;"><?= $role; ?></small>
                        </div>
                    </a>

                    <a href="#" data-toggle="modal" data-target="#logoutModal"
                        class="btn btn-link text-muted p-2 ml-auto" title="Logout">
                        <i class="bi bi-box-arrow-right" style="font-size: 1.2rem;"></i>
                    </a>
                </div>
            </div>

        </aside>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand topbar mb-4 shadow custom-navbar">

                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <?php
                        $role = $_SESSION['role'] ?? '';
                        $user = $_SESSION['nama_lengkap'] ?? '';
                    ?>


                    <!-- Page Heading -->
                    <h1 class="navbar-brand">Halo, <?= $role;?> <?= $user;?></h1>


                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    <?=$_SESSION['nama_lengkap']?>
                                </span>
                                <?php if (!empty($data_user['foto_profil']) && file_exists("assets/img/profile/" . $data_user['foto_profil'])) : ?>
                                <img class="img-profile rounded-circle"
                                    src="assets/img/profile/<?= $data_user['foto_profil'] ?>"
                                    style=" object-fit: cover;">
                                <?php else : ?>
                                <span
                                    class="font-weight-bold small"><?= strtoupper(substr($data_user['nama_lengkap'], 0, 1)) ?></span>
                                <?php endif; ?>
                            </a>

                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item profile" href="#" data-toggle="modal"
                                    data-target="#profileModal">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 "></i>
                                    <span class="">Profile</span>
                                </a>

                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item profile" href="#" data-toggle="modal"
                                    data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 "> </i>
                                    <span class="">Logout</span>
                                </a>
                            </div>
                        </li>
                        <!-- DARK MODE BUTTON -->
                        <li class="nav-item mt-3 text-center text-md-left">
                            <button id="darkModeToggle" class="btn btn-sm dark-mode-btn"
                                style="border-radius:10px; position: relative;">
                                <i id="darkModeIcon" class="fas fa-moon"></i>
                            </button>
                        </li>
                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">


                    <!-- Web Dinamis -->
                    <?php
                    // if (@$_GET['page'] == 'dashboard' || @$_GET['page'] == '') {
                    //     include "views/dashboard.php";
                    // } else if (@$_GET['page'] == 'pengguna') {
                    //     include "views/data_pengguna.php";
                    // } else if (@$_GET['page'] == 'kendaraan') {
                    //     include "views/data_kendaraan.php";
                    // } else if (@$_GET['page'] == 'tarif') {
                    //     include "views/data_tarif.php";
                    // } else if (@$_GET['page'] == 'area') {
                    //     include "views/data_area.php";
                    // } else if (@$_GET['page'] == 'log') {
                    //     include "views/data_aktifitas.php";
                    // }
                    ?>

                    <?php
                    
                        if (isset($_GET['page'])) {
                            $page = $_GET['page'];

                            switch ($page) {
                                case 'pengguna':
                                    include "admin/views/data_pengguna.php";
                                    break;
                                    
                                case 'kendaraan':
                                    include "admin/views/data_kendaraan.php";
                                    break;

                                case 'tarif':
                                    include "admin/views/data_tarif.php";
                                    break;
                        
                                case 'area':
                                    include "admin/views/data_area.php";
                                    break;

                                case 'log':
                                    include "admin/views/data_aktifitas.php";
                                    break;

                                case 'transaksi':
                                    include "petugas/views/transaksi.php";
                                    break;

                                case 'cetak_struk':
                                    include "petugas/views/cetak_struk.php";
                                    break;

                                case 'rekap':
                                    include "owner/views/rekap_transaksi.php";
                                    break;

                                default:
                                    include "admin/views/dashboard.php";
                                    break;
                            }
                        } else {
                            include "admin/views/dashboard.php";
                        }
                    ?>
                </div>

                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; ParkirKu - Solusi Parkir Cepat dan Tertata 2026</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>


    <!-- Profile Modal-->
    <div class="modal fade" id="profileModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-body text-center p-5">
                    <button class="close position-absolute" style="top: 20px; right: 20px;" type="button"
                        data-dismiss="modal">×</button>

                    <div class="mx-auto mb-4 d-flex align-items-center justify-content-center bg-light rounded-circle shadow-sm"
                        style="width: 120px; height: 120px; overflow: hidden; border: 4px solid #fff;">
                        <?php if (!empty($data_user['foto_profil']) && file_exists("assets/img/profile/" . $data_user['foto_profil'])) : ?>
                        <img src="assets/img/profile/<?= $data_user['foto_profil'] ?>"
                            style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else : ?>
                        <span class="text-primary font-weight-bold">
                            <?= strtoupper(substr($data_user['nama_lengkap'], 0, 1)) ?>
                        </span>
                        <?php endif; ?>
                    </div>

                    <h4 class="font-weight-bold text-dark text-capitalize mb-1"><?= $_SESSION['nama_lengkap']; ?></h4>
                    <p class="text-muted mb-4">@<?= $_SESSION['username'] ?> | <span
                            class="badge badge-primary rounded-pill px-3"><?= $_SESSION['role'] ?></span></p>

                    <div class="row text-left p-3 rounded-lg mx-1">
                        <div class="col-12 mb-2">
                            <small class="text-muted">ID System</small><br>
                            <strong>#KRY-<?= $_SESSION['id_user'] ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
                <div class="modal-body text-center p-4">
                    <div class="text-danger mb-3"><i class="fas fa-sign-out-alt fa-3x"></i></div>
                    <h5 class="font-weight-bold">Ingin keluar?</h5>
                    <p class="text-muted small">Sesi Anda akan berakhir sekarang.</p>
                    <div class="d-flex justify-content-center">
                        <button class="btn btn-light rounded-pill px-4 mr-2" type="button"
                            data-dismiss="modal">Batal</button>
                        <a class="btn btn-danger rounded-pill px-4" href="logout.php">Keluar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="assets/js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="assets/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="assets/js/datatables-custom.js"></script>

    <!-- SEARCH -->
    <script src="assets/js/searchAktivitas.js"></script>
    <script src="assets/js/searchTransaksi.js"></script>
    <script src="assets/js/searchRekap.js"></script>

    <!-- NOTIFIKASI CRUD ADMIN -->
    <script src="assets/js/notifikasi.js"></script>

    <!-- Dark Mode -->
    <script src="assets/js/darkMode.js"></script>

    <!-- SIDEBAR TOGGLED -->
    <script src="assets/js/toggled.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- CAMERA TRANSAKSI PARKIR -->
    <script src="assets/js/camera.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

</body>

</html>