<?php
    include 'config/koneksi.php';
    $sql = "SELECT * FROM tb_user";
    $query = mysqli_query($conn, $sql);
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Manajemen Pengguna</h1>
        <p class="text-muted small mb-0">Kelola data akses admin, petugas, dan owner di sini.</p>
    </div>
    <button class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm" data-toggle="modal" data-target="#petugasModal">
        <i class="fas fa-plus-circle mr-2"></i>Tambah Pengguna
    </button>
</div>

<div class="row">
    <div class="col-xl-12 col-lg-12">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between border-bottom-0 ">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-users mr-2"></i>Daftar User Sistem</h6>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="dataTable" class="table table-hover align-middle custom-table" width="100%">
                        <thead>
                            <tr>
                                <th class="border-0 text-center" width="50">No</th>
                                <th class="border-0">Informasi Pengguna</th>
                                <th class="border-0 text-center">Posisi</th>
                                <th class="border-0 text-center">Status Akun</th>
                                <th class="border-0 text-center" width="120">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($data = mysqli_fetch_array($query)) :
                        ?>
                            <tr class="shadow-sm">
                                <td class="text-center align-middle font-weight-bold text-muted"><?= $no++ ?></td>
                                <td class="align-middle">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle mr-3 d-flex align-items-center justify-content-center"
                                            style="width: 45px; height: 45px; border-radius: 50%; overflow: hidden; background: #eef2ff;">

                                            <?php if (!empty($data['foto_profil']) && file_exists("assets/img/profile/" . $data['foto_profil'])) : ?>
                                            <img src="assets/img/profile/<?= $data['foto_profil'] ?>"
                                                style="width: 100%; height: 100%; object-fit: cover;" alt="Profile">
                                            <?php else : ?>
                                            <span class="text-primary font-weight-bold">
                                                <?= strtoupper(substr($data['nama_lengkap'], 0, 1)) ?>
                                            </span>
                                            <?php endif; ?>

                                        </div>
                                        <div>
                                            <div class="font-weight-bold text-dark mb-0 text-capitalize">
                                                <?= $data['nama_lengkap'] ?>
                                            </div>
                                            <div class="small text-muted">@<?= $data['username'] ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center align-middle text-capitalize">
                                    <span class="badge border text-dark px-3 py-2 rounded-pill font-weight-normal">
                                        <i class="fas fa-user-tag mr-1 text-primary"></i> <?= $data['role'] ?>
                                    </span>
                                </td>
                                <td class="text-center align-middle">
                                    <?php if ($data['status_aktif'] == 1): ?>
                                    <span class="badge badge-success px-3 py-2 rounded-pill shadow-none"
                                        style="font-size: 0.75rem;">
                                        <i class="fas fa-check-circle mr-1"></i> Aktif
                                    </span>
                                    <?php else: ?>
                                    <span class="badge badge-danger px-3 py-2 rounded-pill shadow-none"
                                        style="font-size: 0.75rem;">
                                        <i class="fas fa-times-circle mr-1"></i> Nonaktif
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center align-middle">
                                    <button class="btn btn-outline-primary btn-sm rounded-circle shadow-sm"
                                        data-toggle="modal" data-target="#UpdateModal<?= $data['id_user']?>"
                                        title="Edit / Detail">
                                        <i class="fas fa-pencil-alt"></i>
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
</div>

<?php 
mysqli_data_seek($query, 0); 
while ($data = mysqli_fetch_array($query)) : 
?>
<!-- MODAL UPDATE -->
<div class="modal fade" id="UpdateModal<?= $data['id_user']?>" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
            <div class="modal-header border-bottom-0 pt-4 px-4">
                <h5 class="modal-title font-weight-bold text-dark">
                    <i class="fas fa-user-edit mr-2 text-primary"></i>Detail Pengguna
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="admin/edit.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body px-4">
                    <div class="text-center mb-4">
                        <div class="position-relative d-inline-block">
                            <div class="avatar-preview shadow-sm mx-auto"
                                style="width: 110px; height: 110px; border-radius: 50%; overflow: hidden; border: 4px solid #fff; background: #f8f9fc;">
                                <?php if (!empty($data['foto_profil']) && file_exists("assets/img/profile/" . $data['foto_profil'])) : ?>
                                    <img id="updatePreview<?= $data['id_user'] ?>" src="assets/img/profile/<?= $data['foto_profil'] ?>"
                                        style="width: 100%; height: 100%; object-fit: cover;" alt="Preview">
                                <?php else : ?>
                                    <div id="updatePlaceholder<?= $data['id_user'] ?>" class="h-100 d-flex align-items-center justify-content-center">
                                        <span class="text-primary font-weight-bold h2 mb-0"><?= strtoupper(substr($data['nama_lengkap'], 0, 1)) ?></span>
                                    </div>
                                    <img id="updatePreview<?= $data['id_user'] ?>" style="width: 100%; height: 100%; object-fit: cover; display: none;" alt="Preview">
                                <?php endif; ?>
                            </div>
                            <label for="UpdateFoto<?= $data['id_user'] ?>" class="btn btn-primary btn-sm rounded-circle position-absolute" 
                                   style="bottom: 0; right: 0; width: 32px; height: 32px; padding: 5px;">
                                <i class="fas fa-camera"></i>
                                <input id="UpdateFoto<?= $data['id_user'] ?>" name="UpdateFoto" type="file" class="d-none" onchange="previewUpdate(this, <?= $data['id_user'] ?>)">
                            </label>
                        </div>
                    </div>

                    <input type="hidden" name="id_user" value="<?= $data['id_user']; ?>">

                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-muted mb-1">NAMA LENGKAP</label>
                        <input name="UpdateNamaLengkap" type="text" class="form-control bg-light border-0 px-3" 
                               value="<?= $data['nama_lengkap']?>" style="border-radius: 10px;" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-muted mb-1">USERNAME</label>
                        <input name="UpdateUsername" type="text" class="form-control bg-light border-0 px-3" 
                               value="<?= $data['username']?>" style="border-radius: 10px;" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-muted mb-1">PASSWORD BARU (OPSIONAL)</label>
                        <div class="input-group">
                            <input name="UpdatePassword" type="password" class="form-control bg-light border-0 px-3" 
                                   id="passInput<?= $data['id_user']?>" style="border-top-left-radius: 10px; border-bottom-left-radius: 10px;" 
                                   placeholder="Biarkan kosong jika tidak diganti">
                            <div class="input-group-append">
                                <button class="btn btn-light border-0 px-3" type="button" onclick="togglePass(<?= $data['id_user']?>)"
                                        style="border-top-right-radius: 10px; border-bottom-right-radius: 10px;">
                                    <i class="fas fa-eye text-muted"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="small font-weight-bold text-muted mb-1">POSISI</label>
                                <select class="form-control custom-select bg-light border-0 px-3" name="UpdatePosisi" style="border-radius: 10px;" required>
                                    <option value="admin" <?= $data['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                    <option value="petugas" <?= $data['role'] == 'petugas' ? 'selected' : '' ?>>Petugas</option>
                                    <option value="owner" <?= $data['role'] == 'owner' ? 'selected' : '' ?>>Owner</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="small font-weight-bold text-muted mb-1">STATUS</label>
                                <select name="UpdateStatus" class="form-control custom-select bg-light border-0 px-3" style="border-radius: 10px;" required>
                                    <option value="1" <?= $data['status_aktif'] == 1 ? 'selected' : '' ?>>Aktif</option>
                                    <option value="0" <?= $data['status_aktif'] == 0 ? 'selected' : '' ?>>Nonaktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top-0 px-4 pb-4 mt-2">
                    <button type="button" class="btn btn-link text-danger font-weight-bold mr-auto p-0" 
                            data-toggle="modal" data-target="#DeleteModal<?= $data['id_user']?>">
                        <i class="fas fa-trash-alt mr-1 text-danger"></i> Hapus User
                    </button>
                    <button type="button" class="btn btn-light px-4" data-dismiss="modal" style="border-radius: 10px;">Batal</button>
                    <button name="update_pengguna" type="submit" class="btn btn-primary px-4 shadow-sm" style="border-radius: 10px;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="DeleteModal<?= $data['id_user'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <i class="fas fa-exclamation-circle fa-3x text-warning"></i>
                </div>
                <h5 class="font-weight-bold text-dark">Hapus Pengguna?</h5>
                <p class="text-muted small">Tindakan ini akan menghapus data <b><?= $data['nama_lengkap'] ?></b> secara permanen dari sistem.</p>
                <form action="admin/hapus.php" method="POST">
                    <input type="hidden" name="id_user" value="<?= $data['id_user']; ?>">
                    <div class="mt-4">
                        <button type="submit" name="hapus_pengguna" class="btn btn-danger btn-block mb-2" style="border-radius: 10px;">Ya, Hapus Data</button>
                        <button type="button" class="btn btn-light btn-block" data-dismiss="modal" style="border-radius: 10px;">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endwhile; ?>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="petugasModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
            <div class="modal-header border-bottom-0 pt-4 px-4">
                <h5 class="modal-title font-weight-bold text-dark">
                    <i class="fas fa-user-plus mr-2 text-success"></i>Tambah Pengguna Baru
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="admin/tambah_data.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body px-4">
                    <div class="text-center mb-4">
                        <div class="position-relative d-inline-block">
                            <div class="avatar-preview shadow-sm mx-auto"
                                style="width: 110px; height: 110px; border-radius: 50%; overflow: hidden; border: 4px solid #fff; background: #f8f9fc;">
                                <img id="imgPreview" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                                <div id="placeholderIcon" class="h-100 d-flex align-items-center justify-content-center">
                                    <i class="fas fa-user-circle text-light fa-5x"></i>
                                </div>
                            </div>
                            <label for="InputFoto" class="btn btn-success btn-sm rounded-circle position-absolute" 
                                   style="bottom: 0; right: 0; width: 32px; height: 32px; padding: 5px;">
                                <i class="fas fa-plus"></i>
                                <input name="InputFoto" type="file" class="d-none" id="InputFoto" onchange="previewImage(this)">
                            </label>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-muted mb-1">NAMA LENGKAP</label>
                        <input name="InputNamaLengkap" type="text" class="form-control bg-light border-0 px-3" 
                               placeholder="Contoh: Ahmad Subardjo" style="border-radius: 10px;" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-muted mb-1">USERNAME</label>
                        <input name="InputUsername" type="text" class="form-control bg-light border-0 px-3" 
                               placeholder="username123" style="border-radius: 10px;" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-muted mb-1">PASSWORD</label>
                        <input name="InputPassword" type="password" class="form-control bg-light border-0 px-3" 
                               placeholder="Minimal 5 karakter" minlength="5" style="border-radius: 10px;" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="small font-weight-bold text-muted mb-1">POSISI</label>
                                <select name="InputPosisi" class="form-control custom-select bg-light border-0 px-3" style="border-radius: 10px;" required>
                                    <option value="" disabled selected>-- Pilih --</option>
                                    <option value="admin">Admin</option>
                                    <option value="petugas">Petugas</option>
                                    <option value="owner">Owner</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="small font-weight-bold text-muted mb-1">STATUS</label>
                                <select name="InputStatus" class="form-control custom-select bg-light border-0 px-3" style="border-radius: 10px;" required>
                                    <option value="1" selected>Aktif</option>
                                    <option value="0">Nonaktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top-0 px-4 pb-4">
                    <button type="button" class="btn btn-light px-4" data-dismiss="modal" style="border-radius: 10px;">Batal</button>
                    <button name="tambah_data" type="submit" class="btn btn-success px-4 shadow-sm" style="border-radius: 10px;">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('imgPreview');
    const placeholder = document.getElementById('placeholderIcon');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function previewUpdate(input, id) {
    const preview = document.getElementById('updatePreview' + id);
    const placeholder = document.getElementById('updatePlaceholder' + id);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            if (placeholder) placeholder.style.setProperty('display', 'none', 'important');
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function togglePass(id) {
    var x = document.getElementById("passInput" + id);
    x.type = (x.type === "password") ? "text" : "password";
}
</script>