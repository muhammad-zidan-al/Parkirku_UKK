<?php
session_start();
require_once('../config/koneksi.php'); // Memanggil koneksi database
date_default_timezone_set('Asia/Jakarta');

// ================= TAMBAH DATA PENGGUNA =================
if (isset($_POST["tambah_data"])) {
    $nama_lengkap = $_POST['InputNamaLengkap'];
    $username     = $_POST['InputUsername'];
    $password     = $_POST['InputPassword'];
    $role         = $_POST['InputPosisi'];
    $status       = $_POST['InputStatus'];
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Logika Upload Foto
    $foto = $_FILES['InputFoto']['name'];
    $tmp  = $_FILES['InputFoto']['tmp_name'];
    
    if (!empty($foto)) {
        $nama_foto_baru = $foto . date('dmYHis');
        $path = "../assets/img/profile/" . $nama_foto_baru;
        move_uploaded_file($tmp, $path);
    } else {
        $nama_foto_baru = null; // Atau set foto default
    }

    $query = "INSERT INTO tb_user (nama_lengkap, foto_profil, username, password, role, status_aktif) 
              VALUES ('$nama_lengkap', '$nama_foto_baru', '$username', '$password_hash', '$role', '$status')";
    
    mysqli_query($conn, $query);

    if (mysqli_affected_rows($conn) > 0) {
        header("Location: ../index.php?page=pengguna&pesan=tambah_berhasil");
    } else {
        header("Location: ../index.php?page=pengguna&pesan=gagal");
    }
}

// ================= TAMBAH DATA KENDARAAN =================
if (isset($_POST["tambah_kendaraan"])) {
    $plat_nomor = $_POST['InputPlatNo'];
    $jenis_kendaraan = $_POST['InputJenisKendaraan'];
    $warna = $_POST['InputWarna'];
    $pemilik = $_POST['InputPemilik'];
    $id_user = $_SESSION['id_user']; 

    // 1. Query Utama
    $query = mysqli_query($conn, "INSERT INTO tb_kendaraan (plat_nomor, jenis_kendaraan, warna, pemilik, id_user) 
                                  VALUES ('$plat_nomor', '$jenis_kendaraan', '$warna', '$pemilik', '$id_user')");

    if ($query) {
        // 2. Logika Pengganti Trigger (INSERT LOG)
        $aktivitas = "Menambahkan kendaraan dengan plat nomor " . $plat_nomor;
        mysqli_query($conn, "INSERT INTO tb_log_aktivitas (id_user, aktivitas, waktu_aktivitas) 
                             VALUES ('$id_user', '$aktivitas', NOW())");

        header("Location: ../index.php?page=kendaraan&pesan=tambah_berhasil");
    } else {
        header("Location: ../index.php?page=kendaraan&pesan=gagal");
    }
}

// ================= TAMBAH DATA TARIF =================
if (isset($_POST["tambah_tarif"])) {
    // Ambil data dari form
    $jenis_kendaraan = $_POST['InputJenisKendaraan'];
    $tarif_per_jam   = $_POST['tarifJam'];

    // ================= KEAMANAN INPUT =================
    // Mencegah SQL Injection
    $jenis_kendaraan = mysqli_real_escape_string($conn, $jenis_kendaraan);

    // Pastikan tarif adalah angka
    $tarif_per_jam = (int)$tarif_per_jam;
    // ==================================================

    // Query insert ke tabel tb_tarif
    mysqli_query($conn, "INSERT INTO tb_tarif (jenis_kendaraan, tarif_per_jam) 
        VALUES ('$jenis_kendaraan', $tarif_per_jam)
    ");

    // Cek apakah insert berhasil
    if (mysqli_affected_rows($conn) > 0) {
        // Berhasil: kirim pesan 'success'
        header("Location: ../index.php?page=tarif&pesan=tambah_berhasil");
    } else {
        // Gagal: kirim pesan 'gagal'
        header("Location: ../index.php?page=tarif&pesan=gagal");
    }
}

// ================= TAMBAH DATA AREA PARKIR =================
// Mengecek apakah tombol submit dengan name="tambah_area" ditekan
if (isset($_POST["tambah_area"])) {

    // Mengambil data dari input form tambah_kendaraan
    $nama_area = $_POST['InputNamaArea'];
    $kapasitas = $_POST['InputKapasitas'];
    $terisi = $_POST['InputTerisi'];

    // Menjalankan query INSERT untuk menyimpan data kendaraan ke database
    $query = mysqli_query($conn, "
        INSERT INTO tb_area_parkir
        (nama_area, kapasitas, terisi) -- Kolom tabel
        VALUES
        ('$nama_area', '$kapasitas', '$terisi') -- Data dari form
    ");

    // Mengecek apakah query berhasil dijalankan
    if ($query) {
        // Berhasil: kirim pesan 'success'
        header("Location: ../index.php?page=area&pesan=tambah_berhasil");
    } else {
        // Gagal: kirim pesan 'gagal'
        header("Location: ../index.php?page=area&pesan=gagal");
    }
}
                            
?>