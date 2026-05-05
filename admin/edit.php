<?php
session_start();
include '../config/koneksi.php'; // Menghubungkan ke database
date_default_timezone_set('Asia/Jakarta'); // Mengatur zona waktu lokal

// ==========================================
// PROSES UPDATE DATA PENGGUNA (USER)
// ==========================================
if(isset($_POST['update_pengguna'])){
    $id = $_POST['id_user'];
    $nama_lengkap = $_POST['UpdateNamaLengkap'];
    $username = $_POST['UpdateUsername'];
    $password = $_POST['UpdatePassword'];
    $posisi = $_POST['UpdatePosisi'];
    $status = $_POST['UpdateStatus'];

    // --- Bagian Pengolahan Foto Profil ---
    $foto_baru = $_FILES['UpdateFoto']['name'];
    $tmp = $_FILES['UpdateFoto']['tmp_name'];

    $sql_foto = "";
    if (!empty($foto_baru)) {
        // Membuat nama file unik berdasarkan tanggal dan waktu
        $nama_foto_baru = date('dmYHis') . $foto_baru;
        $path = "../assets/img/profile/" . $nama_foto_baru;
        
        if (move_uploaded_file($tmp, $path)) {
            // Mengambil nama foto lama untuk dihapus dari folder assets agar tidak menumpuk jika foto input sama
            $ambil_lama = mysqli_query($conn, "SELECT foto_profil FROM tb_user WHERE id_user='$id'");
            $data_lama = mysqli_fetch_array($ambil_lama);
            
            if (!empty($data_lama['foto_profil']) && file_exists("../assets/img/profile/" . $data_lama['foto_profil'])) {
                unlink("../assets/img/profile/" . $data_lama['foto_profil']); // Menghapus file fisik foto lama
            }
            $sql_foto = ", foto_profil='$nama_foto_baru'";
        }
    }

    // --- Bagian Pengolahan Password ---
    $sql_pass = "";
    if (!empty($password)) {
        // Enkripsi password baru jika diinputkan
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $sql_pass = ", password='$password_hash'";
    }

    // Eksekusi Update ke tabel tb_user
    $mysql = "UPDATE tb_user SET 
                nama_lengkap='$nama_lengkap', 
                username='$username', 
                status_aktif='$status', 
                role = '$posisi' 
                $sql_pass 
                $sql_foto
              WHERE id_user='$id'";

    if (mysqli_query($conn, $mysql)) {
        header("Location: ../index.php?page=pengguna&pesan=update_berhasil");
    } else {
        header("Location: ../index.php?page=pengguna&pesan=gagal");
    }
}

// ==========================================
// PROSES UPDATE DATA TARIF PARKIR
// ==========================================
if (isset($_POST['update_tarif'])) {
    $id = $_POST['id_tarif'];
    // Menghindari karakter aneh (SQL Injection) pada input teks
    $jenis_kendaraan = mysqli_real_escape_string($conn, $_POST['update_jenis_kendaraan']);
    $tarif_per_jam   = (int) $_POST['update_tarif_per_jam']; // Memastikan input adalah angka

    $sql = "UPDATE tb_tarif SET
                jenis_kendaraan = '$jenis_kendaraan',
                tarif_per_jam   = '$tarif_per_jam'
            WHERE id_tarif = $id";

    mysqli_query($conn, $sql);

    // Cek apakah ada baris yang berubah di database
    if (mysqli_affected_rows($conn) > 0) {
        header("Location: ../index.php?page=tarif&pesan=update_berhasil");
    } else {
        header("Location: ../index.php?page=tarif&pesan=gagal");
    }
}

// ================= UPDATE DATA KENDARAAN =================
if (isset($_POST['update_kendaraan'])) {
    $id = $_POST['id_kendaraan'];
    $plat_nomor = $_POST['UpdatePlatNo'];
    $jenis_kendaraan = $_POST['UpdateJenisKendaraan'];
    $warna = $_POST['UpdateWarna'];
    $pemilik = $_POST['UpdatePemilik'];
    $id_user = $_SESSION['id_user']; // Mengambil ID user yang melakukan update

    $sql = "UPDATE tb_kendaraan SET 
                plat_nomor = '$plat_nomor', 
                jenis_kendaraan = '$jenis_kendaraan', 
                warna = '$warna', 
                pemilik = '$pemilik' 
            WHERE id_kendaraan = $id";

    mysqli_query($conn, $sql);

    if (mysqli_affected_rows($conn) > 0) {
        // Logika Pengganti Trigger (UPDATE LOG)
        $aktivitas = "Mengupdate kendaraan dengan plat nomor " . $plat_nomor;
        mysqli_query($conn, "INSERT INTO tb_log_aktivitas (id_user, aktivitas, waktu_aktivitas) 
                             VALUES ('$id_user', '$aktivitas', NOW())");

        header("Location: ../index.php?page=kendaraan&pesan=update_berhasil");
    } else {
        header("Location: ../index.php?page=kendaraan&pesan=gagal");
    }
}

// ==========================================
// PROSES UPDATE DATA AREA PARKIR
// ==========================================
if (isset($_POST['update_area'])) {

    $id               = $_POST['id_area'];
    $nama_area        = $_POST['UpdateNamaArea'];
    $kapasitas        = $_POST['UpdateKapasitas'];
    $terisi           = $_POST['UpdateTerisi'];

    $sql = "UPDATE tb_area_parkir SET
                nama_area       = '$nama_area',
                kapasitas       = '$kapasitas',
                terisi          = '$terisi' 
            WHERE id_area = $id";

    mysqli_query($conn, $sql);

    if (mysqli_affected_rows($conn) > 0) {
        header("Location: ../index.php?page=area&pesan=update_berhasil");
    } else {
        header("Location: ../index.php?page=area&pesan=gagal");
    }
}

?>