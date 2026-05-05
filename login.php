<?php
session_start();
if (isset($_SESSION["status"])) { 
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login & Register Page - ParkirKu</title>
    <link rel="icon" href="assets/img/parking.png">

    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <link href="assets/css/login.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="container" id="container">
        <div class="form-container sign-in">
            <form action="proses_login.php" method="POST">
                <h2 style="text-align: center">Masuk ke Sistem ParkirKu</h2>
                <div class="social-icons">
                    <img src="assets/img/logokop.png" alt="Logo" width="85">
                </div>
                <span>Masuk dengan username & password</span>
                
                <input name="username" type="text" id="username" placeholder="Masukkan Username" autocomplete="username">
                <input name="password" type="password" id="pass" placeholder="Masukkan Password" autocomplete="current-password">
                
                <button type="submit" name="login">Masuk</button>
            </form>
        </div>

        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Selamat Datang <br>di ParkirKu</h1>
                    <img src="assets/img/logokop.png" alt="Logo" width="100"><br>
                    <p>Hubungi Admin untuk mendaftar sebagai Admin atau Petugas baru.</p>
                </div>

                <div class="toggle-panel toggle-right">
                    <h1>Selamat Datang <br>di ParkirKu</h1>
                    <img src="assets/img/logokop.png" alt="Logo" width="100"><br>
                    <p>Masuk ke sistem parkir untuk memantau dan mengelola kendaraan dengan lebih praktis.</p>
                    <button class="hidden" id="register">Daftar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="assets/js/login.js"></script>
    <script src="assets/js/notifikasi.js"></script>
</body>

</html>