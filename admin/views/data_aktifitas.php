<?php
    include 'config/koneksi.php';
    include('function.php');
    date_default_timezone_set('Asia/Jakarta');

    $sql = "SELECT 
        tb_log_aktivitas.*, 
        tb_user.nama_lengkap
        FROM tb_log_aktivitas
        LEFT JOIN tb_user ON tb_log_aktivitas.id_user = tb_user.id_user
        ORDER BY waktu_aktivitas DESC ";

    $query = mysqli_query($conn, $sql);
    $count = mysqli_num_rows($query);
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Log Aktivitas Sistem</h1>
    <div class="dropdown">
        <button class="btn btn-sm border shadow-none dropdown-toggle" type="button" id="filterLog"
            data-toggle="dropdown" data-display="static" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-filter text-gray-400"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-right shadow border-0 animated--grow-in" aria-labelledby="filterLog"
            data-boundary="viewport">
            <h6 class="dropdown-header">Pilih Kategori:</h6>
            <a class="dropdown-item filter-opt active" href="#" data-value="">Semua Aktivitas</a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item filter-opt" href="#" data-value="masuk">Masuk</a>
            <a class="dropdown-item filter-opt" href="#" data-value="keluar">Keluar</a>
            <a class="dropdown-item filter-opt" href="#" data-value="update">Update</a>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-0">
    <div class="card-header py-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between">
        <div class="d-flex align-items-center mb-3 mb-md-0">
            <h6 class="m-0 font-weight-bold text-primary mr-3">Riwayat Terbaru</h6>
            <div class="d-flex align-items-center text-muted small">
                Tampilkan
                <select id="customLength" class="form-control form-control-sm mx-2"
                    style="width: 70px; border-radius: 8px;">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
            </div>
        </div>
        <div class="d-flex align-items-center w-100-mobile">
            <div id="searchContainer" class="position-relative flex-grow-1 mr-2 mr-md-0"></div>
        </div>
    </div>
</div>

<div class="card-body">
    <?php if ($count > 0) : ?>
    <div class="table-responsive">
        <table class="table custom-table" id="tableLog">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th width="200">Pengguna</th>
                    <th>Detail Aktivitas</th>
                    <th width="150">Waktu</th>
                    <!-- <th width="100" class="text-center">Opsi</th> -->
                </tr>
            </thead>
            <tbody>
                <?php 
                        $no = 1;
                        while ($data = mysqli_fetch_array($query)) : 
                            // Logika Penentuan Badge Warna
                            $text_log = strtolower($data['aktivitas']);
                            $badge_class = 'bg-gradient-info text-dark'; // Default
                            
                            if (strpos($text_log, 'masuk') !== false) $badge_class = 'bg-masuk';
                            elseif (strpos($text_log, 'keluar') !== false) $badge_class = 'bg-keluar';
                            elseif (strpos($text_log, 'update') !== false || strpos($text_log, 'edit') !== false) $badge_class = 'bg-update';
                        ?>
                <tr class="shadow-sm">
                    <td><?= $no++ ?></td>
                    <td>
                        <span class="user-name"><?= $data['nama_lengkap'] ?? 'Sistem' ?></span>
                        <span class="user-id">ID: <?= $data['id_user'] ?></span>
                    </td>
                    <td>
                        <span class="badge-log <?= $badge_class ?>">
                            <?= $data['aktivitas'] ?>
                        </span>
                    </td>
                    <td>
                        <span class="time-main"><?= date('H:i', strtotime($data['waktu_aktivitas'])) ?></span>
                        <span class="time-relative"><?= waktu_lalu($data['waktu_aktivitas']) ?></span>
                    </td>
                    <!-- <td class="text-center">
                        <button class="btn btn-sm btn-outline-danger border-0" data-toggle="modal"
                            data-target="#DeleteModal<?= $data['id_log']?>">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td> -->
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php else : ?>
    <div class="text-center py-5">
        <img src="https://illustrations.popsy.co/gray/not-found.svg" alt="empty" style="width: 150px;" class="mb-3">
        <h5 class="text-gray-500">Belum ada aktivitas hari ini.</h5>
    </div>
    <?php endif; ?>
</div>


<!-- MODAL HAPUS -->
<?php 
mysqli_data_seek($query, 0); 
while ($data = mysqli_fetch_array($query)) : 
?>
<div class="modal fade" id="DeleteModal<?= $data['id_log'] ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center p-5">
                <div class="text-danger mb-4">
                    <i class="fas fa-exclamation-triangle fa-3x"></i>
                </div>
                <h4 class="font-weight-bold">Hapus Data Log?</h4>
                <p class="text-muted small">Anda akan menghapus rekaman aktivitas milik
                    <b><?= $data['nama_lengkap'] ?></b>. Tindakan ini tidak dapat dipulihkan.
                </p>

                <div class="mt-4 d-flex justify-content-center">
                    <button type="button" class="btn btn-light px-4 mr-2" data-dismiss="modal">Batal</button>
                    <form action="admin/hapus.php" method="POST">
                        <input type="hidden" name="id_log" value="<?= $data['id_log']; ?>">
                        <button type="submit" name="hapus_aktivitas" class="btn btn-danger px-4 shadow-sm">Ya,
                            Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endwhile; ?>


<style>
/* --- 1. Dasar & Tipografi --- */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

body {
    font-family: 'Inter', sans-serif;
}

/* --- 2. Komponen Tabel (Modern Look) --- */
.table-responsive {
    max-height: 500px;
    overflow-y: auto;
    border-radius: 8px;
    scrollbar-width: thin;
    /* Untuk browser modern */
}

.custom-table {
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
}

.custom-table thead th {
    position: sticky;
    top: 0;
    z-index: 10;
    text-transform: uppercase;
    font-size: 11px;
    letter-spacing: 0.1em;
    color: #4e73df;
    padding: 15px;
}

.custom-table tbody td {
    padding: 16px 15px;
    vertical-align: middle;
}

/* --- 3. Badge & Status --- */
.badge-log {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
}

.bg-masuk {
    background-color: #d1fae5;
    color: #065f46;
}

/* Hijau */
.bg-keluar {
    background-color: #fef3c7;
    color: #92400e;
}

/* Kuning/Oranye */
.bg-update {
    background-color: #dbeafe;
    color: #1e40af;
}

/* Biru */

/* --- 4. Detail Teks (User & Time) --- */
.user-name {
    font-weight: 700;
    display: block;
}

.user-id {
    font-size: 11px;
    color: #a0aec0;
}

.time-main {
    font-weight: 600;
    font-size: 13px;
    display: block;
}

.time-relative {
    font-size: 11px;
    color: #718096;
}

/* --- 5. Input Pencarian & Filter --- */
.search-wrapper {
    position: relative;
    width: 280px;
}

.search-wrapper .search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #a0aec0;
    font-size: 14px;
    z-index: 5;
}

.search-wrapper input {
    padding-left: 38px !important;
    height: 38px;
    border-radius: 10px;
    border: 1px solid #e3e6f0;
    background-color: #f8f9fc;
    font-size: 14px;
    transition: all 0.2s ease-in-out;
}

.search-wrapper input:focus {
    background-color: #ffffff;
    border-color: #4e73df;
    box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.1);
    outline: none;
}

#filterLog {
    height: 38px;
    width: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

/* --- 6. DataTables Pagination & Info --- */
.dataTables_filter {
    margin-bottom: 0;
}

.dataTables_info {
    font-size: 12px;
    color: #718096;
    margin-top: 15px;
}

.dataTables_paginate .paginate_button {
    border-radius: 2px !important;
    border: 1px solid #e3e6f0 !important;
    font-size: 13px;
    background: white !important;
}

/* --- 7. Dropdown Styling --- */
/* Mencegah dropdown merusak layout atau tertutup tabel */
.dropdown-menu {
    position: absolute !important;
    transform: translate3d(0, 38px, 0px) !important;
    /* Menyesuaikan posisi tepat di bawah tombol */
    top: 0px !important;
    left: auto !important;
    right: 0px !important;
    will-change: transform;
}

.dropdown-item {
    font-size: 13px;
    padding: 10px 20px;
    color: #06265e;
    display: block;
    width: 100%;
    clear: both;
    text-align: inherit;
    white-space: nowrap;
    background-color: transparent;
    border: 0;
    padding: 0.5rem 1.5rem;
}

/* Styling khusus hover dropdown di dark mode */
.dropdown-item.filter-opt:hover {
    background-color: #4a5568 !important;
    color: #fff !important;
}

.dropdown-item.filter-opt.active {
    background-color: #2563eb !important;
    color: #fff !important;
}

.card-header {
    overflow: visible !important;
}

/* Memperbaiki z-index agar tidak tertutup header tabel yang sticky */
.card-header .dropdown {
    z-index: 900;
}

/* --- 8. Responsive Adjustment --- */
@media (max-width: 768px) {
    /* Header Page Heading */
    .d-sm-flex.align-items-center.justify-content-between.mb-4 {
        display: flex !important;
        flex-direction: row; /* Tetap horizontal untuk judul dan tombol filter utama */
        justify-content: space-between;
        align-items: center;
    }

    /* Penyesuaian lebar pencarian di mobile */
    .search-wrapper {
        width: 100% !important; /* Memenuhi sisa ruang */
    }

    .w-100-mobile {
        width: 100%;
    }

    /* Tabel di mobile: kurangi padding agar tidak terlalu sesak */
    .custom-table tbody td {
        padding: 12px 8px;
        font-size: 11px;
    }

    .user-name {
        font-size: 11px;
    }

    /* Badge log dibuat lebih ringkas di mobile */
    .badge-log {
        padding: 4px 8px;
        font-size: 9px;
    }

    /* Sembunyikan ID User di layar sangat kecil jika perlu untuk menghemat ruang */
    /* .user-id { display: none; } */
}

/* Khusus untuk layar sangat kecil (HP Portrait) */
@media (max-width: 480px) {
    .card-header .d-flex.align-items-center {
        flex-wrap: wrap;
    }
    
    /* Tombol pencarian memenuhi satu baris sendiri */
    #searchContainer {
        width: 100%;
        margin-top: 10px;
    }

    .search-wrapper {
        width: 100% !important;
    }
}
</style>