<?php
include 'config/koneksi.php'; // Menghubungkan ke database
date_default_timezone_set('Asia/Jakarta'); // Sinkronisasi zona waktu

// --- 1. Inisialisasi Filter Tanggal ---
// Menggunakan Null Coalescing Operator (??) untuk menangkap input filter
$tgl_mulai = $_GET['tgl_mulai'] ?? null;
$tgl_akhir = $_GET['tgl_akhir'] ?? null;

/**
 * LOGIKA QUERY:
 * Memisahkan query berdasarkan apakah user sedang melakukan filter tanggal atau tidak.
 */
if ($tgl_mulai && $tgl_akhir) {
    // Menambahkan format jam agar filter 'BETWEEN' mencakup seluruh hari (00:00 s/d 23:59)
    $mulai = $tgl_mulai . ' 00:00:00';
    $akhir = $tgl_akhir . ' 23:59:59';
    
    // Query dengan filter tanggal
    $query_str = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan, a.nama_area, u.nama_lengkap as petugas 
                  FROM tb_transaksi t
                  JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                  JOIN tb_area_parkir a ON t.id_area = a.id_area
                  JOIN tb_user u ON t.id_user = u.id_user
                  WHERE t.status = 'keluar' AND t.waktu_keluar BETWEEN '$mulai' AND '$akhir'
                  ORDER BY t.waktu_keluar DESC";
                  
    // Query untuk menjumlahkan pendapatan pada rentang tanggal tertentu
    $query_total_str = "SELECT SUM(biaya_total) as total FROM tb_transaksi 
                        WHERE status = 'keluar' AND waktu_keluar BETWEEN '$mulai' AND '$akhir'";
} else {
    // Query Default: Menampilkan semua transaksi yang sudah selesai
    $query_str = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan, a.nama_area, u.nama_lengkap as petugas 
                  FROM tb_transaksi t
                  JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                  JOIN tb_area_parkir a ON t.id_area = a.id_area
                  JOIN tb_user u ON t.id_user = u.id_user
                  WHERE t.status = 'keluar'
                  ORDER BY t.waktu_keluar DESC";
                  
    $query_total_str = "SELECT SUM(biaya_total) as total FROM tb_transaksi WHERE status = 'keluar'";
}

$sql = mysqli_query($conn, $query_str);
$res_total = mysqli_query($conn, $query_total_str);
$total = mysqli_fetch_assoc($res_total);
?>

<div class="container-fluid px-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Rekapitulasi Transaksi</h1>
            <p class="text-muted small mb-0">Laporan riwayat parkir dan pendapatan sistem ParkirKu.</p>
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

    <div class="card shadow-sm border-0 mb-4" style="border-radius: 16px;">
        <div class="card-body p-4">
            <form method="GET" action="" class="row align-items-end">
                <input type="hidden" name="page" value="rekap">

                <div class="col-md-4 mb-3 mb-md-0">
                    <label for="tgl_mulai" class="small font-weight-bold text-dark">Tanggal Mulai</label>
                    <input type="date" id="tgl_mulai" name="tgl_mulai" class="form-control border-0 bg-light" required
                        value="<?= $tgl_mulai ?>">
                </div>

                <div class="col-md-4 mb-3 mb-md-0">
                    <label for="tgl_akhir" class="small font-weight-bold text-dark">Tanggal Akhir</label>
                    <input type="date" id="tgl_akhir" name="tgl_akhir" class="form-control border-0 bg-light" required
                        value="<?= $tgl_akhir ?>">
                </div>

                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary btn-block font-weight-bold"
                        style="border-radius: 10px; padding: 10px;">
                        <i class="fas fa-filter mr-2"></i> Filter Rekap
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4" style="border-radius: 16px;">
        <div class="card-header py-3 border-0 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list mr-2"></i> Data Transaksi Selesai
            </h6>
            <div id="tableTools" class="d-flex flex-column flex-sm-row align-items-sm-center">
                <!-- Search -->
                <div class="search-box mr-sm-2 mb-2 mb-sm-0 position-relative">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="customSearch" class="form-control" placeholder="Cari data...">
                </div>

                <?php if ($tgl_mulai): ?>
                <a href="?page=rekap"
                    class="btn btn-outline-secondary btn-sm border-0 align-self-start align-self-sm-center">
                    <i class="fas fa-sync"></i> Reset
                </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table id="rekapTable" class="table table-hover align-middle" width="100%">
                    <thead class="">
                        <tr class="text-muted small text-uppercase">
                            <th>No</th>
                            <th>Kendaraan</th>
                            <th>Area</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Durasi</th>
                            <th class="text-right">Total Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($sql)): ?>
                        <tr>
                            <td class="small text-muted"><?= $no++ ?></td>
                            <td>
                                <div class="font-weight-bold text-dark"><?= $row['plat_nomor'] ?></div>
                                <small class="text-muted text-uppercase"><?= $row['jenis_kendaraan'] ?></small>
                            </td>
                            <td><span class="badge badge-light border">Area <?= $row['nama_area'] ?></span></td>
                            <td>
                                <div class="small"><i class="fas fa-calendar-alt mr-1 text-primary"></i>
                                    <?= date('d/m/Y', strtotime($row['waktu_masuk'])) ?></div>
                                <div class="small text-muted"><i class="fas fa-calendar-check mr-1 text-secondary"></i>
                                    <?= date('d/m/Y', strtotime($row['waktu_keluar'])) ?></div>
                            </td>
                            <td>
                                <div class="small">In:
                                    <strong><?= date('H:i', strtotime($row['waktu_masuk'])) ?></strong>
                                </div>
                                <div class="small text-muted">Out: <?= date('H:i', strtotime($row['waktu_keluar'])) ?>
                                </div>
                            </td>
                            <td><?= $row['durasi_jam'] ?> <small>Jam</small></td>
                            <td class="text-right font-weight-bold text-success">
                                Rp <?= number_format($row['biaya_total']) ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white border-0 py-4 shadow-sm" style="border-radius: 0 0 16px 16px;">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <form action="owner/export_pdf.php" method="GET" target="_blank">
                        <input type="hidden" name="tgl_mulai" value="<?= $tgl_mulai ?>">
                        <input type="hidden" name="tgl_akhir" value="<?= $tgl_akhir ?>">
                        <button type="submit" class="btn btn-danger btn-sm px-4 shadow-sm">
                            <i class="fas fa-file-pdf mr-2"></i> Export Rekap (PDF)
                        </button>
                    </form>
                </div>
                <div class="col-md-6 text-right">
                    <span class="text-muted mr-2">Total Pendapatan:</span>
                    <span class="h4 font-weight-bold text-primary mb-0">Rp
                        <?= number_format($total['total'] ?? 0) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* DataTables Styling */
.dataTables_wrapper .dataTables_filter input {
    border-radius: 8px;
    border: 1px solid #e3e6f0;
    padding: 5px 15px;
    background: #f8f9fc;
}

.search-box {
    width: 100%; /* Default 100% untuk mobile */
    max-width: 250px; /* Batas maksimal untuk desktop */
}

/* Tambahan: Pastikan input mengisi ruang search-box */
.search-box input {
    width: 100%;
    padding-left: 35px;
    border-radius: 10px;
    height: 38px;
    border: 1px solid #e3e6f0;
    background: #f8f9fc;
    transition: 0.2s;
}

.search-box input:focus {
    background: #fff;
    border-color: #4e73df;
    box-shadow: 0 0 0 0.15rem rgba(78, 115, 223, .2);
}

.search-icon {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: #c0a8a0;
    font-size: 13px;
}

/* Responsif untuk layar sangat kecil (di bawah 576px) */
@media (max-width: 575.98px) {
    .search-box {
        max-width: 100%; /* Biar penuh di HP */
    }
    
    #tableTools {
        width: 100%;
    }
    
    .card-header {
        flex-direction: column;
        align-items: flex-start !important;
    }
    
    .card-header h6 {
        margin-bottom: 15px !important;
    }
}
/* Merapikan Pagination */
</style>

<!-- Clock Real Time -->
<script src="assets/js/clock.js"></script>