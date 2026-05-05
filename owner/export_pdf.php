<?php
require_once __DIR__ . '/../vendor/autoload.php';
include '../config/koneksi.php';
date_default_timezone_set('Asia/Jakarta');

use Mpdf\Mpdf;

if (!isset($_GET['tgl_mulai'], $_GET['tgl_akhir'])) {
    die('Tanggal tidak valid');
}

// Menangani kondisi jika filter kosong (menampilkan semua data)
$tgl_mulai = $_GET['tgl_mulai'];
$tgl_akhir = $_GET['tgl_akhir'];

if (!empty($tgl_mulai) && !empty($tgl_akhir)) {
    $mulai = $tgl_mulai . ' 00:00:00';
    $akhir = $tgl_akhir . ' 23:59:59';
    $where_clause = "WHERE tb_transaksi.status = 'keluar' AND tb_transaksi.waktu_keluar BETWEEN '$mulai' AND '$akhir'";
    $periode_text = date('d/m/Y', strtotime($tgl_mulai)) . ' - ' . date('d/m/Y', strtotime($tgl_akhir));
} else {
    $where_clause = "WHERE tb_transaksi.status = 'keluar'";
    $periode_text = "Semua Waktu";
}

/* ================= DATA ================= */
$query = mysqli_query($conn, "
    SELECT 
        tb_kendaraan.plat_nomor,
        tb_kendaraan.jenis_kendaraan,
        tb_area_parkir.nama_area,
        tb_user.nama_lengkap AS petugas,
        tb_transaksi.waktu_masuk,
        tb_transaksi.waktu_keluar,
        tb_transaksi.durasi_jam,
        tb_transaksi.biaya_total
    FROM tb_transaksi
    JOIN tb_kendaraan ON tb_transaksi.id_kendaraan = tb_kendaraan.id_kendaraan
    JOIN tb_area_parkir ON tb_transaksi.id_area = tb_area_parkir.id_area
    JOIN tb_user ON tb_transaksi.id_user = tb_user.id_user
    $where_clause
    ORDER BY tb_transaksi.waktu_keluar DESC
");

$total_res = mysqli_query($conn, "SELECT SUM(biaya_total) AS total FROM tb_transaksi $where_clause");
$total = mysqli_fetch_assoc($total_res);

/* ================= KONFIGURASI MPDF ================= */
$mpdf = new Mpdf([
    'orientation' => 'L',
    'margin_top' => 35,
    'margin_bottom' => 25,
    'format' => 'A4'    
]);

/* ================= HEADER (KOP SURAT) ================= */
// Menggunakan desain yang lebih modern dan bersih
$mpdf->SetHTMLHeader('
<table width="100%" style="border-bottom: 2px solid #4e73df; padding-bottom: 10px; font-family: sans-serif;"> 
    <tr>
        <td width="10%" style="text-align: left;">
            <img src="https://e7.pngegg.com/pngimages/713/704/png-clipart-p-logo-illustration-car-park-parking-traffic-sign-symbol-building-no-parking-miscellaneous-blue.png" width="50" height="45">  
        </td>
        <td width="90%" style="text-align: left; padding-left: 10px;">
            <div style="font-size: 18px; font-weight: bold; color: #4e73df;">SISTEM MANAJEMEN PARKIRKU</div>
            <div style="font-size: 10px; color: #5a5c69; margin-top: 4px;">
                Jl. Cikadut Dalam No. 250, Kec. Mandalajati, Kel. Karang Pamulang<br>
                Kota Bandung, Jawa Barat | Telp: (022) 1234567 | Email: support@parkirku.id
            </div>
        </td>
    </tr>
</table>
');

/* ================= ISI HTML ================= */
$html = '
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; color: #333; }
        .title { text-align: center; text-transform: uppercase; font-size: 16px; font-weight: bold; margin-bottom: 5px; color: #2e59d9; }
        .subtitle { text-align: center; font-size: 11px; color: #858796; margin-bottom: 20px; }
        
        table { border-collapse: collapse; width: 100%; font-size: 10px; }
        th { background-color: #4e73df; color: white; padding: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
        td { border-bottom: 1px solid #e3e6f0; padding: 8px; text-align: center; }
        .bg-light { background-color: #f8f9fc; }
        
        .total-box { margin-top: 20px; text-align: right; }
        .total-label { font-size: 12px; color: #5a5c69; }
        .total-amount { font-size: 16px; font-weight: bold; color: #1cc88a; }

        .footer-sign { margin-top: 30px; width: 250px; float: right; text-align: center; font-size: 11px; }
        .space { height: 60px; }
    </style>
</head>
<body>
    <div class="title">Laporan Rekapitulasi Pendapatan Parkir</div>
    <div class="subtitle">Periode Laporan: ' . $periode_text . '</div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th>Plat Nomor</th>
                <th>Jenis</th>
                <th>Area Parkir</th>
                <th>Petugas</th>
                <th>Waktu Masuk</th>
                <th>Waktu Keluar</th>
                <th>Durasi</th>
                <th style="text-align: right;">Biaya (Rp)</th>
            </tr>
        </thead>
        <tbody>';

$no = 1;
while ($row = mysqli_fetch_assoc($query)) {
    $bg = ($no % 2 == 0) ? 'class="bg-light"' : '';
    $html .= '
            <tr ' . $bg . '>
                <td>' . $no++ . '</td>
                <td style="font-weight: bold;">' . strtoupper($row['plat_nomor']) . '</td>
                <td style="text-transform: capitalize;">' . $row['jenis_kendaraan'] . '</td>
                <td>Area ' . $row['nama_area'] . '</td>
                <td>' . ucwords(strtolower($row['petugas'])) . '</td>
                <td>' . date('d/m/y H:i', strtotime($row['waktu_masuk'])) . '</td>
                <td>' . date('d/m/y H:i', strtotime($row['waktu_keluar'])) . '</td>
                <td>' . $row['durasi_jam'] . ' Jam</td>
                <td style="text-align: right; font-weight: bold;">' . number_format($row['biaya_total']) . '</td>
            </tr>';
}

$html .= '
        </tbody>
    </table>

    <div class="total-box">
        <span class="total-label">TOTAL PENDAPATAN AKUMULATIF:</span><br>
        <span class="total-amount">Rp ' . number_format($total['total'] ?? 0) . '</span>
    </div>

    <div class="footer-sign">
        <p>Bandung, ' . date('d F Y') . '</p>
        <p><strong>Manager Operasional ParkirKu</strong></p>
        <div class="space"></div>
        <p><strong>( ________________________ )</strong></p>
    </div>
</body>
</html>';

/* ================= FOOTER ================= */
$mpdf->SetHTMLFooter('
<table width="100%" style="font-size: 9px; color: #b7b9cc; border-top: 1px solid #e3e6f0; padding-top: 5px;">
    <tr>
        <td width="33%" style="text-align: left; border:none;">Dicetak: ' . date('d/m/Y H:i') . '</td>
        <td width="33%" style="text-align: center; border:none;">Halaman {PAGENO} dari {nb}</td>
        <td width="33%" style="text-align: right; border:none;">&copy; 2026 ParkirKu System</td>
    </tr>
</table>
');

$mpdf->WriteHTML($html);
$mpdf->Output('Rekap_ParkirKu_' . date('Ymd') . '.pdf', 'I');