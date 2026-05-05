<?php
session_start();
include '../config/koneksi.php'; // Menghubungkan ke database
date_default_timezone_set('Asia/Jakarta'); // Mengatur zona waktu lokal

// ==========================================
// PROSES TRANSAKSI PARKIR KELUAR (UPDATE)
// ==========================================
if (isset($_POST['update_transaksi'])) {

    $id_user = $_SESSION['id_user']; // ID petugas yang memproses transaksi keluar
    $id_parkir = $_POST['id_parkir'];
    $waktu_keluar = date('Y-m-d H:i:s'); // Mengambil waktu keluar secara realtime
    $foto_keluar = $_POST['foto_keluar'];

    if (!empty($foto_keluar)) {
        $folder = "../assets/img/kendaraanKeluar/";

        $img = explode(";base64,", $foto_keluar);
        $data = base64_decode($img[1]);

        $fileNameKeluar = "keluar_" . date('Ymd_His') . ".png";
        file_put_contents($folder . $fileNameKeluar, $data);
    } else {
        $fileNameKeluar = null;
    }

    // --- 1. Ambil Data Transaksi ---
    // Mencari data kendaraan berdasarkan ID Parkir untuk mendapatkan waktu masuk dan tarif
    $cekTransaksi = mysqli_query($conn, "
        SELECT * FROM tb_transaksi 
        WHERE id_parkir = '$id_parkir'
        LIMIT 1
    ");

    $transaksi = mysqli_fetch_assoc($cekTransaksi);

    // --- 2. Validasi Status ---
    // Mencegah proses ulang jika kendaraan sudah tercatat keluar sebelumnya
    if ($transaksi['status'] == 'keluar') {
        header("Location: ../index.php?page=transaksi&pesan=parkir_keluar");
        exit;
    }

    $waktu_masuk = $transaksi['waktu_masuk'];
    $id_tarif = $transaksi['id_tarif'];

    // --- 3. Ambil Besaran Tarif ---
    // Mengambil nilai tarif per jam dari tabel referensi tb_tarif
    $getTarif = mysqli_query($conn, "
        SELECT tarif_per_jam 
        FROM tb_tarif
        WHERE id_tarif = '$id_tarif'
        LIMIT 1
    ");

    $dataTarif = mysqli_fetch_assoc($getTarif);
    $tarif_per_jam = $dataTarif['tarif_per_jam'];

    // --- 4. Hitung Durasi Parkir ---
    // Mengubah string waktu menjadi format detik (timestamp) lalu mencari selisihnya
    $selisih_detik = strtotime($waktu_keluar) - strtotime($waktu_masuk);
    
    // Mengonversi detik ke jam dan dibulatkan ke atas (ceil)
    // Contoh: 1 jam 10 menit dihitung sebagai 2 jam
    $durasi_jam = ceil($selisih_detik / 3600);
    
    // Minimal durasi adalah 1 jam (jika kurang dari 1 jam tetap bayar 1 jam)
    if ($durasi_jam < 1) {
        $durasi_jam = 1;
    }

    // --- 5. Hitung Total Biaya ---
    $total_tarif = $durasi_jam * $tarif_per_jam;

    // --- A. PROSES UTAMA: Update Transaksi Keluar ---
    $query_upd = mysqli_query($conn, "UPDATE tb_transaksi SET 
                    foto_keluar = '$fileNameKeluar', waktu_keluar = '$waktu_keluar', 
                    durasi_jam = '$durasi_jam', biaya_total = '$total_tarif', 
                    status = 'keluar', id_user = '$id_user' 
                WHERE id_parkir = '$id_parkir'");

    if ($query_upd) {
        // Ambil data area terkait untuk update kapasitas dan log
        $data_parkir = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_area, id_kendaraan FROM tb_transaksi WHERE id_parkir = '$id_parkir'"));
        $id_area = $data_parkir['id_area'];
        $id_kendaraan = $data_parkir['id_kendaraan'];

        // --- B. UPDATE AREA: Tambah kapasitas & Kurangi terisi (trg_kapasitas_keluar & trg_terisi_keluar) ---
        mysqli_query($conn, "UPDATE tb_area_parkir SET kapasitas = kapasitas + 1, terisi = terisi - 1 WHERE id_area = '$id_area'");

        // --- C. LOG: Catat aktivitas keluar (trg_log_keluar) ---
        $data_area = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_area FROM tb_area_parkir WHERE id_area = '$id_area'"));
        $nama_area = $data_area['nama_area'];
        $log_pesan = "Kendaraan dengan ID $id_kendaraan Keluar dari area parkir $nama_area";
        mysqli_query($conn, "INSERT INTO tb_log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES ('$id_user', '$log_pesan', NOW())");

        header("Location: ../index.php?page=transaksi&pesan=parkir_keluar&id=$id_parkir");
    }

}
?>