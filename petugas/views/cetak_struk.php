<?php
include 'config/koneksi.php'; // Menghubungkan ke database
date_default_timezone_set('Asia/Jakarta'); // Menentukan zona waktu agar sesuai dengan waktu lokal

// --- 1. Validasi Parameter ID ---
// Memastikan ada ID parkir yang dikirim melalui URL (?id=...)
if (!isset($_GET['id'])) {
    echo "ID Parkir tidak ditemukan!";
    exit;
}

$id_parkir = $_GET['id'];

// --- 2. Query Detail Transaksi (Multi-Table Join) ---
// Mengambil data lengkap dengan menggabungkan tabel kendaraan, user, area, dan tarif
$sql = "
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
    LIMIT 1";

$query = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($query);

// Cek apakah data benar-benar ada di database
if (!$data) {
    echo "Data transaksi tidak ditemukan!";
    exit;
}

// --- 3. Logika Perhitungan Durasi & Total ---
// Jika kendaraan sudah keluar, sistem menghitung ulang durasi untuk ditampilkan di struk
if ($data['status'] == 'keluar') {
    $waktu_keluar = $data['waktu_keluar'];
    $selisih_detik = strtotime($waktu_keluar) - strtotime($data['waktu_masuk']);
    $durasi_jam = ceil($selisih_detik / 3600); // Pembulatan ke atas (per jam)
    $total = $durasi_jam * $data['tarif_per_jam'];
} else {
    // Jika kendaraan masih di dalam, gunakan data default (NULL/0)
    $durasi_jam = $data['durasi_jam'];
    $total = $data['biaya_total'];
    $waktu_keluar = $data['waktu_keluar'];
}
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-4 mb-4 ">
            <div class="card shadow p-3">
                <div class="text-center">
                    <h2>ParkirKu</h2>
                    <h4>Struk Parkir</h4>
                </div>
                <hr>
                <table style="width: 100%;">
                    <tr>
                        <td>ID Parkir</td>
                        <td class="text-right"><?= $data['id_parkir'] ?></td>
                    </tr>
                    <tr>
                        <td>Plat Nomor</td>
                        <td class="text-right"><?= $data['plat_nomor'] ?></td>
                    </tr>
                    <tr>
                        <td>Jenis Kendaraan</td>
                        <td class="text-right" style="text-transform: capitalize;"><?= $data['jenis_kendaraan'] ?></td>
                    </tr>
                    <tr>
                        <td>Waktu Masuk</td>
                        <td class="text-right"><?= date('d/m/Y H:i', strtotime($data['waktu_masuk'])) ?></td>
                    </tr>
                    <tr>
                        <td>Waktu Keluar</td>
                        <td class="text-right"><?= $waktu_keluar ? date('d/m/Y H:i', strtotime($waktu_keluar)) : '-' ?></td>
                    </tr>
                    <tr>
                        <td>Durasi</td>
                        <td class="text-right"><?= $durasi_jam ?? 0 ?> jam</td>
                    </tr>
                    <tr>
                        <td>Tarif / Jam</td>
                        <td class="text-right">Rp <?= number_format($data['tarif_per_jam']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Total</strong></td>
                        <td class="text-right"><strong>Rp <?= number_format($total ?? 0) ?></strong></td>
                    </tr>
                    <tr>
                        <td>Petugas</td>
                        <td class="text-right" style="text-transform: capitalize;"><?= $data['petugas'] ?></td>
                    </tr>
                    <tr>
                        <td>Area Parkir</td>
                        <td class="text-right"><?= $data['nama_area'] ?></td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td class="text-right"><?= strtoupper($data['status']) ?></td>
                    </tr>
                </table>

                <hr>
                <p style="text-align:center;">Terima kasih telah menggunakan ParkirKu!</p>

                <form action="petugas/export_pdf.php" method="GET" target="_blank">
                    <input type="hidden" name="id" value="<?= $data['id_parkir'] ?>">
                    <button type="submit" class="btn btn-danger btn-block">
                        <i class="fas fa-file-pdf"></i> Cetak / Save PDF
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>