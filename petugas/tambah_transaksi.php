<?php
session_start();
include '../config/koneksi.php'; // Menghubungkan ke database
date_default_timezone_set('Asia/Jakarta'); // Mengatur zona waktu ke WIB

// ==========================================
// PROSES TRANSAKSI PARKIR MASUK
// ==========================================
if (isset($_POST['proses_transaksi'])) {

    // Menangkap data dari form input
    $id_kendaraan = $_POST['InputIdKendaraan'];
    $id_tarif     = $_POST['InputIdTarif'];
    $id_area      = $_POST['InputIdArea'];
    $foto_masuk   = $_POST['foto_masuk'];

    if (!empty($foto_masuk)) {
    $folder = "../assets/img/kendaraanMasuk/";

    $img = explode(";base64,", $foto_masuk);
    $data = base64_decode($img[1]);

    $fileName = "masuk_" . date('Ymd_His') . ".png";
    file_put_contents($folder . $fileName, $data);
    } else {
        $fileName = null;
    }

    // Menyiapkan data otomatis dari sistem
    $waktu_masuk = date('Y-m-d H:i:s'); // Mengambil waktu saat ini
    $status      = 'masuk';             // Menandai kendaraan baru masuk
    $id_user     = $_SESSION['id_user']; // Mencatat petugas yang memproses

    // --- A. VALIDASI: Cek apakah kendaraan sudah ada di dalam (trg_cegah_double_masuk) ---
    $cek_status = mysqli_query($conn, "SELECT 1 FROM tb_transaksi WHERE id_kendaraan = '$id_kendaraan' AND status = 'masuk'");
    if (mysqli_num_rows($cek_status) > 0) {
        header("Location: ../index.php?page=transaksi&pesan=gagal_transaksi");
        exit;
    }

    // --- B. VALIDASI: Cek kapasitas area (trg_cek_kapasitas_area) ---
    $cek_kapasitas = mysqli_query($conn, "SELECT terisi, kapasitas, nama_area FROM tb_area_parkir WHERE id_area = '$id_area'");
    $data_area = mysqli_fetch_assoc($cek_kapasitas);
    if ($data_area['terisi'] >= $data_area['kapasitas']) {
        header("Location: ../index.php?page=transaksi&pesan=parkir_penuh");
        exit;
    }

    // --- C. PROSES UTAMA: Insert Transaksi ---
    $query_ins = mysqli_query($conn, "INSERT INTO tb_transaksi (id_kendaraan, waktu_masuk, foto_masuk, id_tarif, status, id_user, id_area) 
                                      VALUES ('$id_kendaraan', '$waktu_masuk', '$fileName', '$id_tarif', 'masuk', '$id_user', '$id_area')");

    if ($query_ins) {
        // --- D. UPDATE AREA: Kurangi kapasitas & Tambah terisi (trg_kapasitas_masuk & trg_terisi_masuk) ---
        mysqli_query($conn, "UPDATE tb_area_parkir SET kapasitas = kapasitas - 1, terisi = terisi + 1 WHERE id_area = '$id_area'");

        // --- E. LOG: Catat aktivitas masuk (trg_log_masuk) ---
        $nama_area = $data_area['nama_area'];
        $log_pesan = "Kendaraan dengan ID $id_kendaraan Masuk ke area $nama_area";
        mysqli_query($conn, "INSERT INTO tb_log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES ('$id_user', '$log_pesan', NOW())");

        header("Location: ../index.php?page=transaksi&pesan=parkir_masuk");
        exit;
    }
}