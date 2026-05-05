<?php
    include 'config/koneksi.php';
    date_default_timezone_set('Asia/Jakarta');

    $sql = "SELECT 
        tb_transaksi.*,
        tb_kendaraan.plat_nomor,
        tb_kendaraan.jenis_kendaraan,
        tb_user.nama_lengkap,
        tb_area_parkir.nama_area,
        tb_tarif.tarif_per_jam
    FROM tb_transaksi
    LEFT JOIN tb_kendaraan ON tb_transaksi.id_kendaraan = tb_kendaraan.id_kendaraan
    LEFT JOIN tb_user ON tb_transaksi.id_user = tb_user.id_user
    LEFT JOIN tb_area_parkir ON tb_transaksi.id_area = tb_area_parkir.id_area
    LEFT JOIN tb_tarif ON tb_transaksi.id_tarif = tb_tarif.id_tarif
    ORDER BY (tb_transaksi.status = 'keluar'), tb_transaksi.id_parkir DESC";

    $query = mysqli_query($conn, $sql);

    // Data untuk Dropdown
    $id_kendaraan = mysqli_query($conn, "SELECT id_kendaraan, plat_nomor, jenis_kendaraan FROM tb_kendaraan");
    $id_tarif = mysqli_query($conn, "SELECT id_tarif, jenis_kendaraan, tarif_per_jam FROM tb_tarif");
    $id_area = mysqli_query($conn, "SELECT id_area, nama_area FROM tb_area_parkir");
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h4 mb-0 text-gray-800 font-weight-bold">Manajemen Transaksi Parkir</h1>
        <div class="text-right d-none d-sm-block">
            <div class="badge badge-white shadow-sm p-2 px-3 border" style="border-radius: 10px;">
                <i class="bi bi-calendar3 text-primary mr-2"></i>
                <span class="font-weight-bold"><?= date('d F Y'); ?></span>
                <span class="mx-2 text-gray-300">|</span>
                <i class="bi bi-clock text-primary mr-1"></i> <span id="realtime-clock" class="font-weight-bold"></span>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-plus-circle mr-2"></i>Input Kendaraan Masuk
            </h6>
        </div>
        <div class="card-body">
            <form action="petugas/tambah_transaksi.php" method="POST">
                <div class="row">
                    <div class="col-md-5 border-right">
                        <label id="label-preview-masuk"
                            class="small font-weight-bold d-block mb-2 text-uppercase text-center">
                            Kamera / Preview
                        </label>
                        <div id="preview-area-masuk"
                            class="border rounded bg-light mb-3 d-flex align-items-center justify-content-center overflow-hidden shadow-sm"
                            style="height: 250px; width: 100%; position: relative;">
                            <img id="img-preview-masuk" src=""
                                style="width: 100%; height: 100%; object-fit: cover; display: none;"
                                alt="Preview Masuk">
                            <div id="placeholder-masuk" class="text-muted small text-center">
                                <i class="fas fa-image fa-3x mb-2"></i><br>Belum ada foto kendaraan
                            </div>
                        </div>
                        <input type="hidden" name="foto_masuk" id="foto_masuk" required>
                        <button type="button" class="btn btn-dark btn-block btn-md shadow-sm mb-3"
                            onclick="openCamera('masuk')">
                            <i class="fas fa-camera mr-2"></i> Ambil Foto Kendaraan
                        </button>
                    </div>

                    <div class="col-md-7 mt-4">
                        <div class="row">
                            <div class="form-group col-12">
                                <label for="InputIdKendaraan" class="small font-weight-bold">Plat Nomor
                                    Kendaraan</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-primary text-white">
                                            <i class="fas fa-car-side"></i>
                                        </span>
                                    </div>
                                    <select name="InputIdKendaraan" id="InputIdKendaraan"
                                        class="form-control select2-plat" required>
                                        <option value="">Cari Plat Nomor...</option>
                                        <?php   
                                            mysqli_data_seek($id_kendaraan, 0); 
                                            while($row = mysqli_fetch_assoc($id_kendaraan)): 
                                        ?>
                                        <option value="<?= $row['id_kendaraan'] ?>">
                                            <?= $row['plat_nomor'] ?> (<?= $row['jenis_kendaraan'] ?>)
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <small id="error-plat" class="text-danger font-italic" style="display:none;">
                                    Plat nomor belum terdaftar.
                                </small>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="InputIdArea" class="small font-weight-bold">Area Parkir</label>
                                <select name="InputIdArea" id="InputIdArea" class="form-control" required>
                                    <option value="">Pilih Area...</option>
                                    <?php 
                                        mysqli_data_seek($id_area, 0); 
                                        while($row = mysqli_fetch_assoc($id_area)): 
                                    ?>
                                    <option value="<?= $row['id_area'] ?>"><?= $row['nama_area'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="InputIdTarif" class="small font-weight-bold">Kategori Tarif</label>
                                <select name="InputIdTarif" id="InputIdTarif" class="form-control" required>
                                    <option value="">Pilih Tarif...</option>
                                    <?php 
                                        mysqli_data_seek($id_tarif, 0); 
                                        while($row = mysqli_fetch_assoc($id_tarif)): 
                                    ?>
                                    <option value="<?= $row['id_tarif'] ?>" class="text-capitalize">
                                        <?= $row['jenis_kendaraan'] ?> -
                                        Rp<?= number_format($row['tarif_per_jam'], 0, ',', '.') ?>/jam
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="col-12 mt-4">
                                <button name="proses_transaksi" type="submit"
                                    class="btn btn-primary btn-lg btn-block font-weight-bold shadow-sm py-3">
                                    <i class="fas fa-save mr-2"></i> SIMPAN TRANSAKSI MASUK
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-history mr-2"></i>Riwayat Transaksi</h6>
            <div class="row mb-3">
                <div class="col-12 col-md-6 mb-2">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text text-white">
                                <i class="fas fa-search"></i>
                            </span>
                        </div>
                        <input type="text" id="customSearch" class="form-control" placeholder="Cari data transaksi...">
                    </div>
                </div>

                <div class="col-12 col-md-6 mb-2">
                    <div class="dropdown w-100">
                        <button class="btn dropdown-toggle w-100" type="button"
                            id="filter-status-dropdown" data-toggle="dropdown">
                            <i class="fas fa-filter mr-1"></i> Semua Status
                        </button>
                        <div class="dropdown-menu dropdown-menu-right w-100">
                            <a class="dropdown-item filter-status" href="#" data-value="">Semua Status</a>
                            <a class="dropdown-item filter-status" href="#" data-value="masuk">Di Dalam</a>
                            <a class="dropdown-item filter-status" href="#" data-value="keluar">Selesai</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body pt-2">
            <div class="table-responsive">
                <table id="tableTransaksi" class="table table-hover custom-table-modern">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Plat Nomor</th>
                            <th>Masuk</th>
                            <th>Keluar</th>
                            <th>Tarif/Jam</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while ($data = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td class="align-middle"><?= $no++ ?></td>
                            <td class="align-middle">
                                <span class="font-weight-bold text-dark d-block"><?= $data['plat_nomor'] ?></span>
                                <small class="text-muted text-uppercase"><?= $data['jenis_kendaraan'] ?></small>
                            </td>
                            <td class="align-middle">
                                <span
                                    class="d-block small text-dark"><?= date('d M Y', strtotime($data['waktu_masuk'])) ?></span>
                                <span
                                    class="badge badge-light border text-primary"><?= date('H:i', strtotime($data['waktu_masuk'])) ?></span>
                            </td>
                            <td class="align-middle">
                                <?php if ($data['status'] == 'keluar' && !empty($data['waktu_keluar'])): ?>
                                <span
                                    class="d-block small text-dark"><?= date('d M Y', strtotime($data['waktu_keluar'])) ?></span>
                                <span
                                    class="badge badge-light border text-secondary"><?= date('H:i', strtotime($data['waktu_keluar'])) ?></span>
                                <?php else: ?>
                                <span class="text-muted small italic">- Masih Parkir -</span>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle text-primary font-weight-bold">
                                Rp<?= number_format($data['tarif_per_jam'], 0, ',', '.') ?>
                            </td>
                            <td class="align-middle font-weight-bold">
                                <?php if ($data['status'] == 'keluar' && !empty($data['biaya_total'])): ?>
                                Rp<?= number_format($data['biaya_total'], 0, ',', '.') ?>
                                <?php else: ?>
                                <span class="text-muted small">- Berjalan -</span>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle">
                                <?php if($data['status'] == 'masuk'): ?>
                                <span class="badge badge-soft-success">DI DALAM</span>
                                <?php else: ?>
                                <span class="badge badge-soft-secondary">SELESAI</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center align-middle">
                                <button class="btn btn-sm btn-white border shadow-sm px-3" data-toggle="modal"
                                    data-target="#ViewModal<?= $data['id_parkir']?>">
                                    <i class="fas fa-eye text-primary mr-1"></i> Detail
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php 
    mysqli_data_seek($query, 0); 
    while ($data = mysqli_fetch_array($query)) : 
?>
<div class="modal fade" id="ViewModal<?= $data['id_parkir'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="font-weight-bold">Detail Transaksi ID #<?= $data['id_parkir'] ?></h5>
                <button type="button" class="close" data-dismiss="modal"
                    aria-label="Close"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6 text-center">
                        <span class="small font-weight-bold d-block text-muted mb-1">Foto Masuk</span>
                        <img src="assets/img/kendaraanMasuk/<?= $data['foto_masuk'] ?>" class="img-thumbnail w-100"
                            style="height: 150px; object-fit: cover;" alt="Foto Masuk">
                    </div>

                    <div class="col-md-6 text-center">
                        <span class="small font-weight-bold d-block text-muted mb-1">Foto Keluar</span>
                        <div id="preview-area-keluar-<?= $data['id_parkir'] ?>"
                            class="border rounded mb-2 d-flex align-items-center justify-content-center overflow-hidden"
                            style="height: 150px; width: 100%;">
                            <?php if ($data['status'] == 'keluar' && !empty($data['foto_keluar'])): ?>
                            <img src="assets/img/kendaraanKeluar/<?= $data['foto_keluar'] ?>"
                                style="width: 100%; height: 150px; object-fit: cover;" alt="Foto Keluar">
                            <?php else: ?>
                            <img id="img-preview-keluar-<?= $data['id_parkir'] ?>" src=""
                                style="width: 100%; height: 150px; object-fit: cover; display: none;"
                                alt="Preview Keluar">
                            <div id="placeholder-keluar-<?= $data['id_parkir'] ?>" class="text-muted small text-center">
                                <i class="fas fa-camera fa-2x mb-1"></i><br>Wajib Foto
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php if($data['status'] == 'masuk'): ?>
                        <button type="button" class="btn btn-outline-primary btn-sm btn-block"
                            onclick="openCamera('keluar', <?= $data['id_parkir'] ?>)">
                            <i class="fas fa-camera"></i> Ambil Foto Keluar
                        </button>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="p-3 rounded mb-4 bg-light">
                    <div class="row small mb-2">
                        <div class="col-6 text-muted">Plat Nomor</div>
                        <div class="col-6 text-right font-weight-bold"><?= $data['plat_nomor'] ?></div>
                    </div>
                    <div class="row small mb-2">
                        <div class="col-6 text-muted">Waktu Masuk</div>
                        <div class="col-6 text-right"><?= date('d/m/Y H:i', strtotime($data['waktu_masuk'])) ?></div>
                    </div>
                    <div class="row small mb-2">
                        <div class="col-6 text-muted">Status</div>
                        <div class="col-6 text-right"><?= strtoupper($data['status']) ?></div>
                    </div>

                    <?php if($data['status'] == 'keluar'): ?>
                    <div class="row small mb-2">
                        <div class="col-6 text-muted">Waktu Keluar</div>
                        <div class="col-6 text-right font-weight-bold">
                            <?= date('d/m/Y H:i', strtotime($data['waktu_keluar'])) ?></div>
                    </div>
                    <div class="row small mb-2">
                        <div class="col-6 text-muted">Petugas Keluar</div>
                        <div class="col-6 text-right text-primary font-weight-bold">
                            <i class="fas fa-user-check mr-1"></i> <?= $data['nama_lengkap'] ?>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="row small mb-2">
                        <div class="col-6 text-muted">Petugas Masuk</div>
                        <div class="col-6 text-right"><?= $data['nama_lengkap'] ?></div>
                    </div>
                    <?php endif; ?>

                    <hr>
                    <?php 
                        $waktu_out = $data['waktu_keluar'] ? $data['waktu_keluar'] : date('Y-m-d H:i:s');
                        $durasi = ceil((strtotime($waktu_out) - strtotime($data['waktu_masuk'])) / 3600);
                        $estimasi_biaya = $durasi * $data['tarif_per_jam'];
                    ?>
                    <div class="row mb-2 font-weight-bold">
                        <div class="col-6">Total Biaya (<?= $durasi ?> Jam)</div>
                        <div class="col-6 text-right text-primary">
                            Rp<?= number_format($data['biaya_total'] ? $data['biaya_total'] : $estimasi_biaya) ?>
                        </div>
                    </div>
                    <div class="row small mb-2">
                        <div class="col-6 text-muted">Area Parkir</div>
                        <div class="col-6 text-right font-weight-bold text-primary"><?= $data['nama_area'] ?></div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <?php if($data['status'] == 'keluar'): ?>
                        <a href="index.php?page=cetak_struk&id=<?= $data['id_parkir'] ?>" target="_blank"
                            class="btn btn-outline-success btn-sm">
                            <i class="fas fa-print"></i> Cetak Struk
                        </a>
                        <?php endif; ?>
                    </div>

                    <?php if($data['status'] == 'masuk'): ?>
                    <form id="form-keluar-<?= $data['id_parkir'] ?>" action="petugas/update_transaksi.php"
                        method="POST">
                        <input type="hidden" name="id_parkir" value="<?= $data['id_parkir'] ?>">
                        <input type="hidden" name="UpdateWaktuKeluar" value="<?= date('Y-m-d H:i:s') ?>">
                        <input type="hidden" name="foto_keluar" id="foto_keluar_<?= $data['id_parkir'] ?>" value="">
                        <button type="submit" name="update_transaksi" class="btn btn-danger btn-sm">Keluar</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endwhile; ?>

<div class="modal fade" id="cameraModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content bg-dark text-white">
            <div class="modal-body text-center">
                <div id="camera-container" style="position: relative;">
                    <video id="webcam-video" autoplay playsinline style="width: 100%; border-radius: 5px;"></video>
                    <div class="plate-overlay"
                        style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); border: 2px dashed #28a745; width: 70%; height: 40%; pointer-events: none;">
                    </div>
                </div>
                <p class="small mt-2">Posisikan plat nomor di dalam kotak hijau</p>
                <canvas id="camera-canvas" class="d-none"></canvas>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn btn-secondary" onclick="stopCamera()">Batal</button>
                <button type="button" class="btn btn-primary" onclick="takeSnapshot()">Ambil Foto</button>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/clock.js"></script>
