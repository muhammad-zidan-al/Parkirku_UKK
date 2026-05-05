<?php
session_start();
include '../config/koneksi.php';
require '../vendor/autoload.php'; 

use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_POST['import_data'])) {
    $file_name = $_FILES['file_excel']['tmp_name'];
    $file_ext  = pathinfo($_FILES['file_excel']['name'], PATHINFO_EXTENSION);

    // 1. Validasi Ekstensi File
    $allowed_ext = ['xls', 'xlsx'];
    if (!in_array($file_ext, $allowed_ext)) {
        header("Location: ../index.php?page=kendaraan&pesan=error_ekstensi");
        exit;
    }

    try {
        $spreadsheet = IOFactory::load($file_name);
        $sheetData = $spreadsheet->getActiveSheet()->toArray();
        $id_user = $_SESSION['id_user'];

        // 2. Validasi Struktur Header (Pastikan ada minimal 4 kolom sesuai template)
        // Indeks 0 = Plat, 1 = Jenis, 2 = Warna, 3 = Pemilik
        $header = $sheetData[0];
        
        if (count($header) < 3) {
            header("Location: ../index.php?page=kendaraan&pesan=error_format_kolom");
            exit;
        }

        // (Opsional) Validasi Nama Header agar lebih ketat
        $expected_headers = ['plat nomor', 'jenis kendaraan', 'warna', 'pemilik'];
        foreach ($expected_headers as $key => $value) {
            if (isset($header[$key]) && strtolower(trim($header[$key])) !== $value) {
                header("Location: ../index.php?page=kendaraan&pesan=error_header_tidak_sesuai");
                exit;
            }
        }

        $success_count = 0;

        // Looping mulai dari baris kedua
        for ($i = 1; $i < count($sheetData); $i++) {
            $plat    = mysqli_real_escape_string($conn, $sheetData[$i][0]);
            $jenis   = mysqli_real_escape_string($conn, $sheetData[$i][1]);
            $warna   = mysqli_real_escape_string($conn, $sheetData[$i][2]);
            $pemilik = mysqli_real_escape_string($conn, $sheetData[$i][3]);

            if (!empty($plat)) {
                // Tambahan: Validasi agar data tidak duplikat di database
                $cek_duplikat = mysqli_query($conn, "SELECT plat_nomor FROM tb_kendaraan WHERE plat_nomor = '$plat'");
                if (mysqli_num_rows($cek_duplikat) == 0) {
                    $query = "INSERT INTO tb_kendaraan (plat_nomor, jenis_kendaraan, warna, pemilik, id_user) 
                              VALUES ('$plat', '$jenis', '$warna', '$pemilik', '$id_user')";
                    if (mysqli_query($conn, $query)) {
                        $success_count++;
                    }
                }
            }
        }

        header("Location: ../index.php?page=kendaraan&pesan=import_berhasil&jumlah=$success_count");
    } catch (Exception $e) {
        header("Location: ../index.php?page=kendaraan&pesan=error_sistem");
    }
}