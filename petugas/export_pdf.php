<?php
require_once __DIR__ . '/../vendor/autoload.php';
include '../config/koneksi.php';
date_default_timezone_set('Asia/Jakarta');

use Mpdf\Mpdf;

if (!isset($_GET['id'])) {
    die('ID Parkir tidak ditemukan!');
}

$id_parkir = $_GET['id'];

/* ================= AMBIL DATA ================= */
$query = mysqli_query($conn, "
    SELECT 
        tb_transaksi.*,
        tb_kendaraan.plat_nomor,
        tb_user.nama_lengkap AS petugas,
        tb_area_parkir.nama_area,
        tb_tarif.jenis_kendaraan,
        tb_tarif.tarif_per_jam
    FROM tb_transaksi
    JOIN tb_kendaraan 
        ON tb_transaksi.id_kendaraan = tb_kendaraan.id_kendaraan
    JOIN tb_user 
        ON tb_transaksi.id_user = tb_user.id_user
    JOIN tb_area_parkir 
        ON tb_transaksi.id_area = tb_area_parkir.id_area
    JOIN tb_tarif 
        ON tb_transaksi.id_tarif = tb_tarif.id_tarif
    WHERE tb_transaksi.id_parkir = '$id_parkir'
    LIMIT 1
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die('Data transaksi tidak ditemukan!');
}

/* ================= HITUNG DURASI ================= */
if ($data['status'] == 'keluar') {
    $waktu_keluar = $data['waktu_keluar'];
    $durasi_jam = $data['durasi_jam'];
    $total = $data['biaya_total'];
} else {
    $waktu_keluar = date('Y-m-d H:i:s');
    $selisih_detik = strtotime($waktu_keluar) - strtotime($data['waktu_masuk']);
    $durasi_jam = ceil($selisih_detik / 3600);
    $total = $durasi_jam * $data['tarif_per_jam'];
}

/* ================= MPDF SETTING ================= */
$mpdf = new Mpdf([
    'mode' => 'utf-8',
    'format' => [80, 95], // ukuran struk thermal
    'margin_left' => 5,
    'margin_right' => 5,
    'margin_top' => 5,
    'margin_bottom' => 5
]);

/* ================= HTML STRUK ================= */
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Struk Parkir</title>
    <style>
        body {
            font-family: monospace;
            font-size: 11px;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
        }

        h2, h3 {
            text-align: center;
            margin: 0;
            padding: 0;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 5px;
        }

        hr {
            border: 0;
            border-top: 1px dashed #000;
            margin: 6px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 3px 0;
            vertical-align: top;
        }

        .label {
            width: 55%;
        }

        .value {
            width: 45%;
            text-align: right;
        }

        .footer {
            text-align: center;
            margin-top: 8px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>ParkirKu</h2>
    <div class="subtitle">Struk Parkir</div>
    <hr>

    <table>
        <tr>
            <td class="label">ID Parkir</td>
            <td class="value">'.$data['id_parkir'].'</td>
        </tr>
        <tr>
            <td class="label">Plat Nomor</td>
            <td class="value">'.$data['plat_nomor'].'</td>
        </tr>
        <tr>
            <td class="label">Jenis Kendaraan</td>
            <td class="value" style="text-transform: capitalize;">'.$data['jenis_kendaraan'].'</td>
        </tr>
        <tr>
            <td class="label">Waktu Masuk</td>
            <td class="value">'.date('d/m/Y H:i', strtotime($data['waktu_masuk'])).'</td>
        </tr>
        <tr>
            <td class="label">Waktu Keluar</td>
            <td class="value">'.date('d/m/Y H:i', strtotime($waktu_keluar)).'</td>
        </tr>
        <tr>
            <td class="label">Durasi</td>
            <td class="value">'.$durasi_jam.' jam</td>
        </tr>
        <tr>
            <td class="label">Tarif / Jam</td>
            <td class="value">Rp '.number_format($data['tarif_per_jam']).'</td>
        </tr>
        <tr>
            <td class="label"><b>Total</b></td>
            <td class="value"><b>Rp '.number_format($total).'</b></td>
        </tr>
        <tr>
            <td class="label">Petugas</td>
            <td class="value" style="text-transform: capitalize;">'.$data['petugas'].'</td>
        </tr>
        <tr>
            <td class="label">Area Parkir</td>
            <td class="value">'.$data['nama_area'].'</td>
        </tr>
        <tr>
            <td class="label">Status</td>
            <td class="value">'.strtoupper($data['status']).'</td>
        </tr>
    </table>

    <hr>

    <div class="footer">
        Terima kasih telah menggunakan ParkirKu!
    </div>

</div>

</body>
</html>
';

/* ================= OUTPUT ================= */
$mpdf->WriteHTML($html);
$mpdf->Output('Struk_Parkir_'.$id_parkir.'.pdf', 'I');