<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['hapus_transaksi'])) {

    $id_parkir = $_POST['id_parkir'];

    $hapus = mysqli_query($conn, "
        DELETE FROM tb_transaksi
        WHERE id_parkir = '$id_parkir'
        AND status = 'keluar'
    ");

    if ($hapus) {
        // Berhasil: kirim pesan 'success'
        header("Location: ../index.php?page=transaksi&pesan=hapus_berhasil");
    } else {
        // Gagal: kirim pesan 'gagal'
        header("Location: ../index.php?page=transaksi&pesan=gagal");
    }
}
?>