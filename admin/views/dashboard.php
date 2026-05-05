<?php
require_once('config/koneksi.php');
// Pastikan function.php sudah include di index atau di sini
include('function.php'); 
// Mengambil data dari database melalui fungsi
$totalKendaraan = jumlahKendaraan($conn);
$totalArea      = jumlahArea($conn);
$totalPetugas      = jumlahPetugas($conn);
$namaAreaB1     = areaB1($conn); // Mengambil nama area spesifik

$transaksiHariIni = transaksiHariIni($conn); // Transaksi
$kendaraanAktif   = kendaraanAktif($conn); // Kendaraan yang masih di dalam

$pendapatanHari   = pendapatanHariIni($conn);

$kapasitas = kapasitasArea($conn, 2);
$terisi    = kendaraanDiArea($conn, 2);

$persentase = $kapasitas > 0 ? round(($terisi / $kapasitas) * 100) : 0;

// 1. Query untuk Tren 7 Hari Terakhir
$daftar_hari = [
    'Sun' => 'Minggu',
    'Mon' => 'Senin',
    'Tue' => 'Selasa',
    'Wed' => 'Rabu',
    'Thu' => 'Kamis',
    'Fri' => 'Jumat',
    'Sat' => 'Sabtu'
];

$labels_tren = [];
$data_tren = [];

for ($i = 6; $i >= 0; $i--) {
    // Membuat label tanggal (Sen, Sel, dsb)
    $date = date('Y-m-d', strtotime("-$i days"));
    // Ambil format Inggris singkat (Sun - Sat)
    $hari_inggris = date('D', strtotime($date));     
    // Cocokkan dengan array daftar_hari untuk mendapatkan versi Indonesia
    $label_day = $daftar_hari[$hari_inggris];

    // Query hitung jumlah transaksi pada tanggal tersebut
    $sql_tren = "SELECT COUNT(*) as total FROM tb_transaksi WHERE DATE(waktu_masuk) = '$date'";
    $res_tren = mysqli_query($conn, $sql_tren);
    $row_tren = mysqli_fetch_assoc($res_tren);
    
    $labels_tren[] = $label_day;
    $data_tren[] = $row_tren['total'] ?? 0;
}

?>
<div class="container-fluid px-4">

    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Dashboard Ringkasan</h1>
            <p class="text-muted small mb-0">Selamat datang kembali di sistem kendali ParkirKu.</p>
        </div>
        <div class="text-right d-none d-sm-block">
            <div class="badge badge-white shadow-sm p-2 px-3 border" style="border-radius: 10px;">
                <i class="bi bi-calendar3 text-primary mr-2"></i>
                <span class="font-weight-bold"><?= date('d F Y'); ?></span>
                <span class="mx-2 text-gray-300">|</span>
                <i class="bi bi-clock text-primary mr-1"></i> <span id="realtime-clock" class="font-weight-bold"></span>
            </div>
        </div>
    </div>

    <!-- ============ KARTU-KARTU ================= -->
    <div class="row">
        <?php
        // Definisi data statistik: label, variabel data, icon, dan warna background
        $stats = [
            ['label' => 'Kendaraan Terdaftar', 'val' => $totalKendaraan, 'icon' => 'bi-car-front-fill', 'bg' => 'bg-primary'],
            ['label' => 'Transaksi Hari Ini', 'val' => $transaksiHariIni, 'icon' => 'bi-receipt', 'bg' => 'bg-info'],
            ['label' => 'Pendapatan Hari Ini', 'val' => 'Rp ' . number_format(($pendapatanHari), 0, ',', '.'), 'icon' => 'bi-cash-stack', 'bg' => 'bg-success'],
            ['label' => 'Total Petugas', 'val' => $totalPetugas, 'icon' => 'bi-people-fill', 'bg' => 'bg-dark']
        ];
        foreach ($stats as $s) : ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-modern border-0 shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-muted text-uppercase mb-1"><?= $s['label'] ?></div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800"><?= $s['val'] ?></div>
                    </div>
                    <div class="icon-circle <?= $s['bg'] ?> shadow-sm">
                        <i class="<?= $s['icon'] ?>"></i>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- ALUR KERJA SISTEM PARKIR -->
    <div class="card shadow-sm border-0 mb-4" style="border-radius: 16px;">
        <div class="card-header py-3 border-0 mt-2">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-project-diagram mr-2"></i>Alur Sistem ParkirKu
            </h6>
        </div>

        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center text-center">

                <!-- Step 1 -->
                <div class="flex-fill p-2">
                    <div class="p-3 border rounded h-100">
                        <i class="fas fa-search fa-2x text-primary mb-2"></i>
                        <div class="font-weight-bold">Cek Kendaraan</div>
                        <small class="text-muted">Plat nomor dicek di sistem</small>
                    </div>
                </div>

                <div class="px-2">
                    <i class="fas fa-arrow-right text-muted"></i>
                </div>

                <!-- Step 2 -->
                <div class="flex-fill p-2">
                    <div class="p-3 border rounded h-100">
                        <i class="fas fa-user-plus fa-2x text-success mb-2"></i>
                        <div class="font-weight-bold">Daftar ke Admin</div>
                        <small class="text-muted">Jika belum terdaftar</small>
                    </div>
                </div>

                <div class="px-2">
                    <i class="fas fa-arrow-right text-muted"></i>
                </div>

                <!-- Step 3 -->
                <div class="flex-fill p-2">
                    <div class="p-3 border rounded h-100">
                        <i class="fas fa-sign-in-alt fa-2x text-info mb-2"></i>
                        <div class="font-weight-bold">Masuk Parkir</div>
                        <small class="text-muted">Petugas input transaksi</small>
                    </div>
                </div>

                <div class="px-2">
                    <i class="fas fa-arrow-right text-muted"></i>
                </div>

                <!-- Step 4 -->
                <div class="flex-fill p-2">
                    <div class="p-3 border rounded h-100">
                        <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                        <div class="font-weight-bold">Proses Parkir</div>
                        <small class="text-muted">Kendaraan berada di area</small>
                    </div>
                </div>

                <div class="px-2">
                    <i class="fas fa-arrow-right text-muted"></i>
                </div>

                <!-- Step 5 -->
                <div class="flex-fill p-2">
                    <div class="p-3 border rounded h-100">
                        <i class="fas fa-cash-register fa-2x text-danger mb-2"></i>
                        <div class="font-weight-bold">Keluar & Bayar</div>
                        <small class="text-muted">Hitung biaya & selesai</small>
                    </div>
                </div>

            </div>
        </div>
    </div>


    <div class="row">

        <div class="col-xl-8 col-lg-7">

            <!-- GRAFIK 7 HARI TERAKHIR -->
            <div class="card shadow-sm border-0 mb-4" style="border-radius: 16px;">
                <div class="card-header py-3 border-0 mt-2">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-chart-line mr-2"></i>Tren Parkir (7
                        Hari Terakhir)</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="height: 300px;">
                        <canvas id="parkingChart"></canvas>
                    </div>
                </div>
            </div>


            <!-- ====== Widget Aktivitas 5 Kendaraan Terakhir ======== -->
            <div class="card shadow-sm border-0 mb-4" style="border-radius: 16px;">
                <div class="card-header py-3 border-0 d-flex justify-content-between align-items-center mt-2">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-history mr-2"></i>Aktivitas Terakhir
                    </h6>
                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'petugas'): ?>
                    <a href="?page=transaksi" class="btn btn-sm text-primary font-weight-bold px-3"
                        style="border-radius: 8px;">Lihat Semua</a>
                    <?php endif; ?>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr class="text-muted small">
                                    <th class="pl-4">Plat Nomor</th>
                                    <th>Area</th>
                                    <th>Tanggal</th>
                                    <th>Waktu</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                // Query untuk mengambil data transaksi terbaru beserta relasi kendaraan & area
                                $recentSql = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan, a.nama_area 
                                             FROM tb_transaksi t
                                             JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                                             JOIN tb_area_parkir a ON t.id_area = a.id_area
                                             ORDER BY t.waktu_masuk DESC LIMIT 5";
                                $recentQuery = mysqli_query($conn, $recentSql);
                                while($recent = mysqli_fetch_array($recentQuery)): ?>
                                <tr class="align-middle">
                                    <td class="pl-4">
                                        <div class="font-weight-bold text-gray-800"><?= $recent['plat_nomor'] ?></div>
                                        <div class="text-muted small text-capitalize"><?= $recent['jenis_kendaraan'] ?>
                                        </div>
                                    </td>
                                    <td><span class="badge border px-2">Area
                                            <?= $recent['nama_area'] ?></span></td>
                                    <td>
                                        <div class="small">
                                            <i class="fas fa-calendar-alt mr-1 text-primary"></i>
                                            <?= date('d/m/Y', strtotime($recent['waktu_masuk'])) ?>
                                        </div>
                                        <div class="small text-muted">
                                            <i class="fas fa-calendar-check mr-1 text-secondary"></i>
                                            <?= $recent['waktu_keluar'] ? date('d/m/Y', strtotime($recent['waktu_keluar'])) : '-' ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small">Masuk:
                                            <strong><?= date('H:i', strtotime($recent['waktu_masuk'])) ?></strong>
                                        </div>
                                        <div class="small text-muted">Keluar:
                                            <?= $recent['waktu_keluar'] ? date('H:i', strtotime($recent['waktu_keluar'])) : '--:--' ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <?php if($recent['status'] == 'masuk'): ?>
                                        <span class="badge badge-primary-soft text-primary px-3 py-2"
                                            style="background: #eef2ff; border-radius: 8px;">Masuk</span>
                                        <?php else: ?>
                                        <span class="badge badge-light text-muted px-3 py-2"
                                            style="border-radius: 8px;">Keluar</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>



        <div class="col-xl-4 col-lg-5">
            <!-- ================ KAPASITAS AREA PARKIR ======================= -->
            <h6 class="font-weight-bold text-gray-800 mb-3 ml-1">Kapasitas Area</h6>
            <?php 
            $sql = "SELECT * FROM tb_area_parkir";
            $query = mysqli_query($conn, $sql);
            while ($data = mysqli_fetch_array($query)) :
                // Hitung persentase keterisian untuk Progress Bar
                $persen = ($data['terisi'] / $data['kapasitas']) * 100;
                
                // Penentuan warna bar dan label berdasarkan kondisi keterisian
                $bar_color = ($persen >= 90) ? 'bg-danger' : (($persen >= 70) ? 'bg-warning' : 'bg-success');
                $status_label = ($persen >= 100) ? "Penuh" : (($persen >= 80) ? "Hampir Penuh" : "Tersedia");
                $status_bg = ($persen >= 100) ? "badge-danger" : (($persen >= 80) ? "badge-warning" : "badge-success");
            ?>
            <div class="card border-0 shadow-sm mb-3 card-modern">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="font-weight-bold text-gray-800">Area <?= $data['nama_area'] ?></span>
                        <span class="badge <?= $status_bg ?>"><?= $status_label ?></span>
                    </div>
                    <div class="progress mb-2" style="height: 6px; border-radius: 10px;">
                        <div class="progress-bar <?= $bar_color ?>" style="width: <?= $persen ?>%"></div>
                    </div>
                    <div class="d-flex justify-content-between small text-muted">
                        <span><?= $data['terisi'] ?> / <?= $data['kapasitas'] ?> Slot</span>
                        <span><?= number_format($persen, 0) ?>%</span>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>

            <!-- ================ INFORMASI TARIF PARKIR ======================= -->
            <h6 class="font-weight-bold text-gray-800 mb-3 mt-4 ml-1">Informasi Tarif</h6>
            <?php 
                $sql_tarif = "SELECT * FROM tb_tarif";
                $query_tarif = mysqli_query($conn, $sql_tarif);
                while ($data_t = mysqli_fetch_array($query_tarif)) :
                    // Logika Ikon Dinamis berdasarkan jenis kendaraan
                    $icon_t = "fa-ellipsis-h";
                    $bg_t_ = "bg-secondary";
                    if($data_t['jenis_kendaraan'] == 'motor') { $icon_t = "fa-motorcycle"; $bg_t = "bg-primary"; }
                    if($data_t['jenis_kendaraan'] == 'mobil') { $icon_t = "fa-car"; $bg_t = "bg-success"; }
            ?>
            <div class="card border-0 shadow-sm mb-2 card-modern">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="icon-circle <?= $bg_t ?> mr-3" style="width: 40px; height: 40px; font-size: 0.9rem;">
                        <i class="fas <?= $icon_t ?>"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="small text-muted text-capitalize"><?= $data_t['jenis_kendaraan'] ?></div>
                        <div class="font-weight-bold text-gray-800">Rp <?= number_format($data_t['tarif_per_jam'], 0, ',', '.') ?>
                            <small>/ Jam</small>
                        </div>
                    </div>
                    <button class="btn btn-sm btn-circle" data-toggle="modal"
                        data-target="#DetailModal<?= $data_t['id_tarif'] ?>">
                        <i class="fas fa-chevron-right fa-sm"></i>
                    </button>
                </div>
            </div>
            <!-- MODAL DETAIL TARIF -->
            <div class="modal fade" id="DetailModal<?= $data_t['id_tarif'] ?>" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0 shadow" style="border-radius: 20px;">
                        <div class="modal-header border-0">
                            <h5 class="modal-title font-weight-bold text-primary">Detail Tarif</h5>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body text-center pb-4">
                            <div class="mb-3">
                                <i class="fas <?= $icon_t ?> fa-4x text-primary mb-3"></i>
                                <h4 class="font-weight-bold text-capitalize"><?= $data_t['jenis_kendaraan'] ?></h4>
                            </div>
                            <p class="text-muted">Biaya parkir untuk kategori ini adalah:</p>
                            <div class="p-3 rounded-pill">
                                <h3 class="mb-0 font-weight-bold text-primary">Rp
                                    <?= number_format($data_t['tarif_per_jam']) ?>
                                    <small class="text-muted">/ jam</small>
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<!-- Clock Real Time -->
<script src="assets/js/clock.js"></script>

<!-- Tren Parkir (7 Hari Terakhir) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels_tren = <?= json_encode($labels_tren); ?>;
    const data_tren = <?= json_encode($data_tren); ?>;
</script>
<script src="assets/js/aktifitasParkir7h.js"></script>