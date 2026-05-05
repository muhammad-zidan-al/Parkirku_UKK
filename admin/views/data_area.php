<?php
    include 'config/koneksi.php';
    
    $sql = "SELECT * FROM tb_area_parkir";
    $query = mysqli_query($conn, $sql);
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Manajemen Area Parkir</h1>

    <div class="d-flex align-items-center" style="gap: 10px;">
        <div class="input-group shadow-sm" style="width: 250px;">
            <div class="input-group-prepend">
                <span class="input-group-text border-0" style="border-radius: 12px 0 0 12px;">
                    <i class="fas fa-search text-muted"></i>
                </span>
            </div>
            <input type="text" id="searchArea" class="form-control border-0" placeholder="Cari nama area..."
                style="border-radius: 0 12px 12px 0; height: 40px; font-size: 0.85rem;">
        </div>

        <button class="btn btn-primary shadow-sm" style="border-radius: 10px; height: flex;" 
            data-toggle="modal" data-target="#petugasModal">
            <i class="fas fa-layer-group fa-sm text-white-50 mr-2"></i>Tambah Area
        </button>
    </div>
</div>

<div class="row">
    <?php
        $no = 1;
        while ($data = mysqli_fetch_array($query)) :
            // Hitung persentase keterisian
            $persen = ($data['terisi'] / $data['kapasitas']) * 100;
            $bar_color = ($persen >= 90) ? 'bg-danger' : (($persen >= 70) ? 'bg-warning' : 'bg-success');
    ?>
    
    <div class="col-xl-4 col-md-6 mb-4 card-area" data-nama="<?= strtolower($data['nama_area']) ?>">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; overflow: hidden;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="p-3" style="border-radius: 12px;">
                        <i class="fas fa-parking fa-2x text-primary"></i>
                    </div>
                    <div class="dropdown no-arrow">
                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown">
                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in">
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#UpdateModal<?= $data['id_area']?>">
                                <i class="fas fa-edit mr-2 text-warning"></i>Edit
                            </a>
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#DeleteModal<?= $data['id_area']?>">
                                <i class="fas fa-trash mr-2 text-danger"></i>Hapus
                            </a>
                        </div>
                    </div>
                </div>

                <h5 class="font-weight-bold text-gray-800 mb-1">Area <?= $data['nama_area'] ?></h5>
                <p class="text-muted small mb-4">ID Area: #PRK-0<?= $data['id_area'] ?></p>

                <div class="row no-gutters align-items-center mb-2">
                    <div class="col-auto">
                        <div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
                            <?= number_format($persen, 0) ?>% Terisi
                        </div>
                    </div>
                    <div class="col">
                        <div class="progress progress-sm mr-2" style="border-radius: 10px; height: 8px;">
                            <div class="progress-bar <?= $bar_color ?>" role="progressbar"
                                style="width: <?= $persen ?>%" aria-valuenow="<?= $persen ?>" aria-valuemin="0"
                                aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between text-muted small mt-3 pt-3 border-top">
                    <span><i class="fas fa-th-large mr-1"></i> Kapasitas: <strong><?= $data['kapasitas'] ?></strong></span>
                    <span><i class="bi bi-bicycle"></i> | <i class="fas fa-car mr-1"></i> Terisi: <strong><?= $data['terisi'] ?></strong></span>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="UpdateModal<?= $data['id_area']?>" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="modal-title font-weight-bold text-gray-800">
                        <i class="fas fa-edit text-warning mr-2"></i>Edit Informasi Area
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body px-4">
                    <form action="admin/edit.php" method="POST">
                        <input type="hidden" name="id_area" value="<?= $data['id_area']; ?>">

                        <div class="form-group mb-4">
                            <label for="UpdateNamaArea<?= $data['id_area'] ?>" class="small font-weight-bold text-uppercase text-muted">Nama Area Parkir</label>
                            <input name="UpdateNamaArea" id="UpdateNamaArea<?= $data['id_area'] ?>" type="text" class="form-control border-0 bg-light"
                                value="<?= $data['nama_area']?>" style="border-radius: 10px;" required>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <label for="UpdateKapasitas<?= $data['id_area'] ?>" class="small font-weight-bold text-uppercase text-muted">Kapasitas</label>
                                <input name="UpdateKapasitas" id="UpdateKapasitas<?= $data['id_area'] ?>" type="number" class="form-control border-0 bg-light"
                                    value="<?= $data['kapasitas']?>" style="border-radius: 10px;" required>
                            </div>
                            <div class="col-6">
                                <label for="UpdateTerisi<?= $data['id_area'] ?>" class="small font-weight-bold text-uppercase text-muted">Terisi</label>
                                <input name="UpdateTerisi" id="UpdateTerisi<?= $data['id_area'] ?>" type="number" class="form-control border-0 bg-light"
                                    value="<?= $data['terisi']?>" style="border-radius: 10px;" required>
                            </div>
                        </div>

                        <div class="modal-footer border-0 px-0 mt-4">
                            <button type="button" class="btn btn-light btn-sm font-weight-bold" data-dismiss="modal">Tutup</button>
                            <button name="update_area" type="submit" class="btn btn-warning btn-sm font-weight-bold shadow-sm"
                                style="border-radius: 8px;">Perbarui Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="DeleteModal<?= $data['id_area'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow" style="border-radius: 15px;">
                <div class="modal-body text-center p-4">
                    <i class="fas fa-exclamation-circle text-danger fa-3x mb-3"></i>
                    <h5 class="font-weight-bold">Hapus Area?</h5>
                    <p class="text-muted small">Data area <strong><?= $data['nama_area'] ?></strong> akan dihapus permanen dari sistem ParkirKu.</p>

                    <form action="admin/hapus.php" method="POST" class="mt-4">
                        <input type="hidden" name="id_area" value="<?= $data['id_area']; ?>">
                        <div class="d-flex justify-content-center">
                            <button type="button" class="btn btn-light btn-sm mr-2 px-3" data-dismiss="modal"
                                style="border-radius: 8px;">Batal</button>
                            <button type="submit" name="hapus_area" class="btn btn-danger btn-sm px-3 shadow-sm"
                                style="border-radius: 8px;">Ya, Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php endwhile; ?>
</div>


<div class="modal fade" id="petugasModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title font-weight-bold text-gray-800">
                    <i class="fas fa-map-marker-alt text-primary mr-2"></i>Registrasi Area Baru
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body px-4">
                <form action="admin/tambah_data.php" method="POST">
                    <div class="form-group mb-4">
                        <label for="InputNamaArea" class="small font-weight-bold text-uppercase text-muted">Identitas Area</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-0">
                                    <i class="fas fa-tag text-primary"></i>
                                </span>
                            </div>
                            <input name="InputNamaArea" id="InputNamaArea" type="text" class="form-control bg-light border-0"
                                placeholder="Contoh: Lantai 1 / Blok A" style="border-radius: 0 10px 10px 0;" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="InputKapasitas" class="small font-weight-bold text-uppercase text-muted">Total Kapasitas</label>
                                <input name="InputKapasitas" id="InputKapasitas" type="number" class="form-control bg-light border-0"
                                    placeholder="0" style="border-radius: 10px;" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="InputTerisi" class="small font-weight-bold text-uppercase text-muted">Terisi Awal</label>
                                <input name="InputTerisi" id="InputTerisi" type="number" class="form-control bg-light border-0"
                                    placeholder="0" value="0" style="border-radius: 10px;" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 px-0 pt-4">
                        <button type="button" class="btn btn-light btn-sm font-weight-bold px-4" data-dismiss="modal">Batal</button>
                        <button name="tambah_area" type="submit" class="btn btn-primary btn-sm font-weight-bold px-4 shadow-sm"
                            style="border-radius: 8px;">Simpan Area</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchArea');
    const cards = document.querySelectorAll('.card-area');

    searchInput.addEventListener('keyup', function() {
        const searchText = this.value.toLowerCase();

        cards.forEach(card => {
            const namaArea = card.getAttribute('data-nama');
            
            if (namaArea.includes(searchText)) {
                card.style.display = "block";
                card.classList.add('animate__animated', 'animate__fadeIn');
            } else {
                card.style.display = "none";
            }
        });
    });
});
</script>