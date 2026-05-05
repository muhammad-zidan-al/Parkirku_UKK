<?php
include '../config/koneksi.php'; // Menghubungkan ke konfigurasi database

// ==========================================
// PROSES HAPUS PENGGUNA (USER)
// ==========================================
if (isset($_POST['hapus_pengguna'])) {
    $id = $_POST['id_user'];

    // 1. Ambil nama file foto sebelum data di database dihapus
    // Langkah ini penting agar tahu file mana yang harus dihapus dari folder storage
    $ambil_foto = mysqli_query($conn, "SELECT foto_profil FROM tb_user WHERE id_user='$id'");
    $data = mysqli_fetch_array($ambil_foto);

    // 2. Hapus file fisik dari server jika ada
    // Pengecekan dilakukan agar tidak terjadi error jika data di database ada tapi filenya sudah hilang
    if (!empty($data['foto_profil']) && file_exists("../assets/img/profile/" . $data['foto_profil'])) {
        unlink("../assets/img/profile/" . $data['foto_profil']); // Perintah menghapus file fisik
    }

    // 3. Hapus data user dari database
    mysqli_query($conn, "DELETE FROM tb_user WHERE id_user='$id'");

    // Cek apakah ada baris yang terhapus
    if (mysqli_affected_rows($conn) > 0) {
        header("Location: ../index.php?page=pengguna&pesan=hapus_berhasil");
    } else {
        header("Location: ../index.php?page=pengguna&pesan=gagal");
    }
}

// ==========================================
// PROSES HAPUS TARIF PARKIR
// ==========================================
if (isset($_POST['hapus_tarif'])) {
    $id = $_POST['id_tarif'];

    // Menghapus data tarif berdasarkan ID
    $query = mysqli_query($conn, "DELETE FROM tb_tarif WHERE id_tarif='$id'");

    if (mysqli_affected_rows($conn) > 0) {
        // Jika berhasil, arahkan kembali ke halaman tarif dengan notifikasi
        header("Location: ../index.php?page=tarif&pesan=hapus_berhasil");
    } else {
        // Jika gagal, arahkan kembali dengan notifikasi gagal
        header("Location: ../index.php?page=tarif&pesan=gagal");
    }
}
// ================= HAPUS DATA KENDARAAN =================
if (isset($_POST['hapus_kendaraan'])) {
    $id = $_POST['id_kendaraan'];
    $id_user = $_SESSION['id_user'];

    // Ambil dulu plat nomornya untuk keperluan pesan log sebelum datanya dihapus
    $data_lama = mysqli_query($conn, "SELECT plat_nomor FROM tb_kendaraan WHERE id_kendaraan='$id'");
    $row = mysqli_fetch_assoc($data_lama);
    $plat_nomor_lama = $row['plat_nomor'];

    $query = mysqli_query($conn, "DELETE FROM tb_kendaraan WHERE id_kendaraan='$id'");

    if (mysqli_affected_rows($conn) > 0) {
        // Logika Pengganti Trigger (DELETE LOG)
        $aktivitas = "Menghapus kendaraan dengan plat nomor " . $plat_nomor_lama;
        mysqli_query($conn, "INSERT INTO tb_log_aktivitas (id_user, aktivitas, waktu_aktivitas) 
                             VALUES ('$id_user', '$aktivitas', NOW())");

        header("Location: ../index.php?page=kendaraan&pesan=hapus_berhasil");
    } else {
        header("Location: ../index.php?page=kendaraan&pesan=gagal");
    }
}
// ==========================================
// PROSES HAPUS AREA PARKIR
// ==========================================
if (isset($_POST['hapus_area'])) {
    $id = $_POST['id_area'];

    // Menghapus data area parkir berdasarkan ID
    $query = mysqli_query($conn, "DELETE FROM tb_area_parkir WHERE id_area='$id'");

    if (mysqli_affected_rows($conn) > 0) {
        header("Location: ../index.php?page=area&pesan=hapus_berhasil");
    } else {
        header("Location: ../index.php?page=area&pesan=gagal");
    }
}

// ==========================================
// PROSES HAPUS LOG AKTIVITAS (DINONAKTIFKAN)
// ==========================================
// if (isset($_POST['hapus_aktivitas'])) {
//     $id = $_POST['id_log'];
//     $query = mysqli_query($conn, "DELETE FROM tb_log_aktivitas WHERE id_log='$id'");
//     if (mysqli_affected_rows($conn) > 0) {
//         header("Location: ../index.php?page=log&pesan=hapus_berhasil");
//     } else {
//         header("Location: ../index.php?page=log&pesan=gagal");
//     }
// }

?>