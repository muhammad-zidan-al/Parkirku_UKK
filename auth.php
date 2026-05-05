<?php
session_start();
include 'config/koneksi.php'; 

// 1. Cek apakah user sudah login atau belum (Pengecekan Session Standar)
if (!isset($_SESSION["status"]) || $_SESSION["status"] !== 'login') {
    header("Location: login.php");
    exit();
}

// 2. Cek status aktif terbaru dari database (Pengecekan Real-time)
$id_user_session = $_SESSION['id_user'];
$check_status = mysqli_query($conn, "SELECT status_aktif FROM tb_user WHERE id_user = '$id_user_session'");
$data_status = mysqli_fetch_assoc($check_status);

// Jika di database statusnya 0, keluarkan user meskipun sessionnya masih ada
if (!$data_status || $data_status['status_aktif'] == 0) {
    session_unset(); // Hapus semua variabel session
    session_destroy(); // Hancurkan session
    header("Location: login.php?pesan=akun_nonaktif");
    exit();
}
?>