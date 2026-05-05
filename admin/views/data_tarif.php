<?php
// KONEKSI DATABASE 
include 'config/koneksi.php';

// Ambil semua data tarif dari tabel tb_tarif
$query = mysqli_query($conn, "SELECT * FROM tb_tarif");
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Tarif di ParkirKu</h1>

    <div class="d-flex align-items-center" style="gap: 10px;">
        <div class="input-group shadow-sm" style="width: 300px;">
            <div class="input-group-prepend">
                <span class="input-group-text border-0" style="border-radius: 12px 0 0 12px;">
                    <i class="fas fa-search text-muted"></i>
                </span>
            </div>
            <input type="text" id="searchTarif" class="form-control border-0" placeholder="Cari jenis kendaraan..."
                style="border-radius: 0 12px 12px 0; height: 45px; font-size: 0.9rem;">
        </div>

        <div class="dropdown">
            <button class="btn shadow-sm" type="button" id="filterDropdown" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false"
                style="border-radius: 12px; height: 45px; width: 45px;">
                <i class="fas fa-filter text-muted"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-right border-0 shadow-sm" aria-labelledby="filterDropdown"
                style="border-radius: 12px;">
                <h6 class="dropdown-header">Pilih Kategori</h6>
                <a class="dropdown-item filter-option active" href="#" data-value="all">Semua Kendaraan</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item filter-option" href="#" data-value="motor">Motor</a>
                <a class="dropdown-item filter-option" href="#" data-value="mobil">Mobil</a>
                <a class="dropdown-item filter-option" href="#" data-value="lainnya">Lainnya</a>
            </div>
        </div>

        <button class="btn btn-primary shadow-sm ml-2" data-toggle="modal" data-target="#tarifModal"
            style="border-radius: 10px; height: flex;">
            <i class="fas fa-plus-circle mr-2"></i> Tambah Tarif
        </button>
    </div>
</div>

<div class="row" id="tarifContainer">
    <?php while ($data = mysqli_fetch_assoc($query)) : ?>
        <?php 
            // Penentuan Icon dan Warna berdasarkan jenis kendaraan
            $icon = "fa-ellipsis-h";
            $bg = "bg-secondary";
            if($data['jenis_kendaraan'] == 'motor') { $icon = "fa-motorcycle"; $bg = "bg-primary"; }
            if($data['jenis_kendaraan'] == 'mobil') { $icon = "fa-car"; $bg = "bg-success"; }
        ?>

        <div class="col-xl-4 col-md-6 mb-4 card-tarif" data-jenis="<?= strtolower($data['jenis_kendaraan']) ?>">
            <div class="card shadow-sm border-0 h-100 py-2" style="border-radius: 15px;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center mb-3">
                        <div class="col-auto mr-3">
                            <div class="icon-circle <?= $bg ?> text-white"
                                style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 12px; font-size: 20px;">
                                <i class="fas <?= $icon ?>"></i>
                            </div>
                        </div>
                        <div class="col">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #9ca3af;">
                                Jenis Kendaraan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800 text-capitalize">
                                <?= $data['jenis_kendaraan'] ?>
                            </div>
                        </div>
                    </div>

                    <hr style="border-top: 1px dashed #e3e6f0;">

                    <div class="row no-gutters align-items-center mt-3">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #9ca3af;">
                                Keterangan Tarif / Jam
                            </div>
                            <div class="h6 mb-0 font-weight-bold text-primary">
                                Rp <?= number_format($data['tarif_per_jam'], 0, ',', '.') ?>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-6">
                            <button class="btn btn-block btn-outline-primary btn-sm font-weight-bold"
                                style="border-radius: 10px; padding: 10px;" 
                                data-toggle="modal"
                                data-target="#DetailModal<?= $data['id_tarif'] ?>">
                                Lihat Detail
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-block btn-primary btn-sm font-weight-bold"
                                style="border-radius: 10px; padding: 10px; box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2);"
                                data-toggle="modal" 
                                data-target="#ManageModal<?= $data['id_tarif'] ?>">
                                Kelola
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="DetailModal<?= $data['id_tarif'] ?>" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content border-0 shadow" style="border-radius: 20px;">
                    <div class="modal-header border-0">
                        <h5 class="modal-title font-weight-bold text-primary">Detail Tarif</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body text-center pb-4">
                        <div class="mb-3">
                            <i class="fas <?= $icon ?> fa-4x text-primary mb-3"></i>
                            <h4 class="font-weight-bold text-capitalize"><?= $data['jenis_kendaraan'] ?></h4>
                        </div>
                        <p class="text-muted">Biaya parkir untuk kategori ini adalah:</p>
                        <div class="p-3 rounded-pill">
                            <h3 class="mb-0 font-weight-bold text-primary">
                                Rp <?= number_format($data['tarif_per_jam']) ?>
                                <small class="text-muted">/ jam</small>
                            </h3>
                        </div>
                    </div>  
                </div>
            </div>
        </div>

        <div class="modal fade" id="ManageModal<?= $data['id_tarif'] ?>" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
                <div class="modal-content" style="border-radius: 15px;">
                    <div class="modal-header border-0">
                        <h5 class="modal-title font-weight-bold">Opsi Kelola</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body p-4">
                        <button class="btn btn-warning btn-block mb-3 py-2 font-weight-bold" data-toggle="modal"
                            data-target="#UpdateModal<?= $data['id_tarif'] ?>" data-dismiss="modal">
                            <i class="fas fa-edit mr-2"></i> Edit Tarif
                        </button>
                        <button class="btn btn-danger btn-block py-2 font-weight-bold" data-toggle="modal"
                            data-target="#DeleteModal<?= $data['id_tarif'] ?>" data-dismiss="modal">
                            <i class="fas fa-trash mr-2"></i> Hapus Tarif
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="UpdateModal<?= $data['id_tarif'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                    <div class="modal-header border-0 pt-4 px-4">
                        <h5 class="modal-title font-weight-bold text-gray-800">
                            <i class="fas fa-edit text-warning mr-2"></i>Update Tarif Kendaraan
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body px-4 pb-4">
                        <form action="admin/edit.php" method="POST">
                            <input type="hidden" name="id_tarif" value="<?= $data['id_tarif'] ?>">

                            <div class="form-group">
                                <label for="UpdateJenis<?= $data['id_tarif'] ?>" class="font-weight-bold small text-uppercase" style="color: #9ca3af;">
                                    Jenis Kendaraan
                                </label>
                                <div class="input-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text border-0">
                                            <i class="fas fa-car-side text-warning"></i>
                                        </span>
                                    </div>
                                    <select class="form-control bg-light border-0" id="UpdateJenis<?= $data['id_tarif'] ?>" name="update_jenis_kendaraan" style="height: 45px;" required>
                                        <option value="motor" <?= $data['jenis_kendaraan'] == 'motor' ? 'selected' : '' ?>>Motor</option>
                                        <option value="mobil" <?= $data['jenis_kendaraan'] == 'mobil' ? 'selected' : '' ?>>Mobil</option>
                                        <option value="lainnya" <?= $data['jenis_kendaraan'] == 'lainnya' ? 'selected' : '' ?>>Lainnya</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group mt-4">
                                <label for="UpdateVal<?= $data['id_tarif'] ?>" class="font-weight-bold small text-uppercase" style="color: #a8af9c;">
                                    Tarif / Jam (Rp)
                                </label>
                                <div class="input-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text border-0 font-weight-bold text-warning">Rp</span>
                                    </div>
                                    <input type="number" id="UpdateVal<?= $data['id_tarif'] ?>" name="update_tarif_per_jam" class="form-control bg-light border-0"
                                        value="<?= $data['tarif_per_jam'] ?>" style="height: 45px;" required>
                                </div>
                            </div>

                            <div class="mt-5 d-flex justify-content-end">
                                <button type="button" class="btn font-weight-bold mr-2 px-4" data-dismiss="modal" style="border-radius: 10px;">
                                    Batal
                                </button>
                                <button type="submit" name="update_tarif" class="btn btn-warning text-white font-weight-bold px-4 shadow-sm" style="border-radius: 10px;">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="DeleteModal<?= $data['id_tarif'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                <div class="modal-content border-0 shadow" style="border-radius: 20px;">
                    <div class="modal-body text-center p-4">
                        <div class="mb-4">
                            <i class="fas fa-exclamation-circle text-danger fa-4x animate__animated animate__pulse animate__infinite"></i>
                        </div>
                        <h5 class="font-weight-bold text-gray-800">Hapus Tarif?</h5>
                        <p class="text-muted small">
                            Anda akan menghapus tarif kategori <br><strong><?= ucfirst($data['jenis_kendaraan']) ?></strong> secara permanen.
                        </p>
                        <form action="admin/hapus.php" method="POST" class="mt-4">
                            <input type="hidden" name="id_tarif" value="<?= $data['id_tarif'] ?>">
                            <button type="submit" name="hapus_tarif" class="btn btn-danger btn-block font-weight-bold mb-2" style="border-radius: 10px; height: 45px;">
                                Ya, Hapus Data
                            </button>
                            <button type="button" class="btn btn-block font-weight-bold text-muted" data-dismiss="modal" style="border-radius: 10px;">
                                Batalkan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<div class="modal fade" id="tarifModal" tabindex="-1" role="dialog" aria-labelledby="tambah_tarif" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title font-weight-bold text-gray-800" id="tambah_tarif">
                    <i class="fas fa-plus-circle text-primary mr-2"></i>Tambah Tarif Baru
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body px-4 pb-4">
                <p class="text-muted small mb-4">Silakan isi formulir di bawah ini untuk menambahkan kategori tarif kendaraan baru.</p>

                <form action="admin/tambah_data.php" method="POST">
                    <div class="form-group">
                        <label for="InputJenisKendaraan" class="font-weight-bold small text-uppercase" style="color: #9ca3af;">
                            Jenis Kendaraan
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-right-0" style="border-radius: 10px 0 0 10px;">
                                    <i class="fas fa-car-side text-primary"></i>
                                </span>
                            </div>
                            <select class="form-control bg-light border-left-0" id="InputJenisKendaraan" name="InputJenisKendaraan" style="border-radius: 0 10px 10px 0; height: 45px;" required>
                                <option value="" selected disabled>-- Pilih Kategori --</option>
                                <option value="motor">Motor</option>
                                <option value="mobil">Mobil</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group mt-4">
                        <label for="tarifJam" class="font-weight-bold small text-uppercase" style="color: #9ca3af;">
                            Tarif / Jam (Rp)
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-right-0" style="border-radius: 10px 0 0 10px; font-weight: bold; color: #2563eb;">Rp</span>
                            </div>
                            <input name="tarifJam" type="number" class="form-control bg-light border-left-0" id="tarifJam" placeholder="Contoh: 2000" min="1000" max="10000" step="500" style="border-radius: 0 10px 10px 0; height: 45px;" required>
                        </div>
                        <small class="text-muted mt-2 d-block">Gunakan kelipatan Rp 500 (Min. 1.000 / Max. 10.000)</small>
                    </div>

                    <div class="mt-5 d-flex justify-content-end">
                        <button type="button" class="btn font-weight-bold mr-2 px-4" data-dismiss="modal" style="border-radius: 10px; height: 45px;">
                            Batal
                        </button>
                        <button name="tambah_tarif" type="submit" class="btn btn-primary font-weight-bold px-4" style="border-radius: 10px; height: 45px; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);">
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchTarif');
    const filterOptions = document.querySelectorAll('.filter-option');
    const cards = document.querySelectorAll('.card-tarif');

    function applyFilters() {
        const searchText = searchInput.value.toLowerCase();
        const activeCategory = document.querySelector('.filter-option.active').getAttribute('data-value');

        cards.forEach(card => {
            const cardCategory = card.getAttribute('data-jenis');
            const matchesSearch = cardCategory.includes(searchText);
            const matchesCategory = (activeCategory === 'all' || cardCategory === activeCategory);

            if (matchesSearch && matchesCategory) {
                card.style.display = "block";
                card.classList.add('animate__animated', 'animate__fadeIn');
            } else {
                card.style.display = "none";
            }
        });
    }

    searchInput.addEventListener('keyup', applyFilters);

    filterOptions.forEach(option => {
        option.addEventListener('click', function(e) {
            e.preventDefault();
            filterOptions.forEach(opt => opt.classList.remove('active'));
            this.classList.add('active');
            applyFilters();
        });
    });
});
</script>

<style>
    .dropdown-item.filter-option:hover,
    .dropdown-item.filter-option.active {
        background-color: #4882e6 !important;
        color: #fff !important;
    }

    #searchTarif::placeholder {
        color: #718096;
        opacity: 0.8;
    }
</style>