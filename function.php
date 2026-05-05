<?php
// function.php

function jumlahKendaraan($conn) {
    $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_kendaraan");
    $data = mysqli_fetch_assoc($res);
    return $data['total'] ?? 0;
}

function jumlahArea($conn) {
    $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_area_parkir");
    $data = mysqli_fetch_assoc($res);
    return $data['total'] ?? 0;
}

function jumlahPetugas($conn) {
    $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_user WHERE role = 'petugas'");
    $data = mysqli_fetch_assoc($res);
    return $data['total'] ?? 0;
}

function areaB1($conn) {
    $query = mysqli_query($conn, "SELECT nama_area FROM tb_area_parkir WHERE id_area = '2' LIMIT 1");
    if ($data = mysqli_fetch_assoc($query)) {
        return $data['nama_area'];
    }
    return 'Area Tidak Ditemukan';
}

// ================= TRANSAKSI =================

// Total transaksi hari ini
function transaksiHariIni($conn) {
    $today = date('Y-m-d');
    $res = mysqli_query($conn, "
        SELECT COUNT(*) as total 
        FROM tb_transaksi 
        WHERE DATE(waktu_masuk) = '$today'
    ");
    $data = mysqli_fetch_assoc($res);
    return $data['total'] ?? 0;
}

// Kendaraan yang masih di dalam
function kendaraanAktif($conn) {
    $res = mysqli_query($conn, "
        SELECT COUNT(*) as total 
        FROM tb_transaksi 
        WHERE status = 'masuk'
    ");
    $data = mysqli_fetch_assoc($res);
    return $data['total'] ?? 0;
}

// Total pendapatan hari ini
function pendapatanHariIni($conn) {
    $today = date('Y-m-d');
    $res = mysqli_query($conn, "
        SELECT SUM(biaya_total) as total 
        FROM tb_transaksi 
        WHERE status = 'keluar'
        AND DATE(waktu_keluar) = '$today'
    ");
    $data = mysqli_fetch_assoc($res);
    return $data['total'] ?? 0;
}

// Kapasitas area (contoh sederhana)
function kapasitasArea($conn, $id_area) {
    $res = mysqli_query($conn, "
        SELECT kapasitas FROM tb_area_parkir WHERE id_area = '$id_area'
    ");
    $data = mysqli_fetch_assoc($res);
    return $data['kapasitas'] ?? 0;
}

// Jumlah kendaraan di area tertentu
function kendaraanDiArea($conn, $id_area) {
    $res = mysqli_query($conn, "
        SELECT COUNT(*) as total 
        FROM tb_transaksi 
        WHERE id_area = '$id_area' AND status = 'masuk'
    ");
    $data = mysqli_fetch_assoc($res);
    return $data['total'] ?? 0;
}

function kendaraanKeluar($conn) {
    $res = mysqli_query($conn, "
        SELECT COUNT(*) as total 
        FROM tb_transaksi 
        WHERE status = 'keluar'
    ");
    $data = mysqli_fetch_assoc($res);
    return $data['total'] ?? 0;
}

// Fungsi untuk di Log Aktifitas
function waktu_lalu($timestamp) {
    $selisih = time() - strtotime($timestamp);

    if ($selisih < 1) {
        return 'Baru saja';
    }

    $kondisi = [
        12 * 30 * 24 * 60 * 60 => 'tahun',
        30 * 24 * 60 * 60      => 'bulan',
        24 * 60 * 60           => 'hari',
        60 * 60                => 'jam',
        60                     => 'menit',
        1                      => 'detik'
    ];

    foreach ($kondisi as $secs => $str) {
        $d = $selisih / $secs;

        if ($d >= 1) {
            $r = round($d);
            return $r . ' ' . $str . ' yang lalu';
        }
    }
}
?>