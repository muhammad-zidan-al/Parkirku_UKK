<?php
    include 'config/koneksi.php';
    
    // 1. QUERY UTAMA: Mengambil data kendaraan dan join ke tabel user untuk nama petugas
    $sql = "SELECT tb_kendaraan.*, tb_user.nama_lengkap 
            FROM tb_kendaraan
            LEFT JOIN tb_user ON tb_kendaraan.id_user = tb_user.id_user";
    $query = mysqli_query($conn, $sql);

    // 2. QUERY ADMIN: Digunakan jika ingin menetapkan petugas tertentu saat tambah data
    $q_user = mysqli_query($conn, "SELECT id_user, nama_lengkap FROM tb_user WHERE role = 'admin'");
    $users_admin = [];
    while ($row = mysqli_fetch_assoc($q_user)) {
        $users_admin[] = $row;
    }
    
?>

<?php if (isset($_GET['pesan'])): ?>
    <?php if ($_GET['pesan'] == 'import_berhasil'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Berhasil!</strong> <?= $_GET['jumlah'] ?> data telah diimport.
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    <?php elseif ($_GET['pesan'] == 'error_ekstensi'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Gagal!</strong> Format file harus .xls atau .xlsx.
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    <?php elseif ($_GET['pesan'] == 'error_format_kolom' || $_GET['pesan'] == 'error_header_tidak_sesuai'): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>File Ditolak!</strong> Struktur kolom tidak sesuai dengan template. Silakan unduh template yang tersedia.
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    <?php endif; ?>
<?php endif; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Manajemen Kendaraan</h1>
    <button class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm" data-toggle="modal"
        data-target="#ModalKendaraan">
        <i class="fas fa-plus-circle mr-1"></i> Tambah Kendaraan
    </button>
</div>

<div class="card shadow-lg border-0 mb-4">
    <div class="card-header py-3 bg-light border-0">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-list mr-2"></i>Kendaraan Terdaftar</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover custom-table text-center" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th class="border-0">No</th>
                        <th class="border-0">Plat Nomor</th>
                        <th class="border-0">Informasi Kendaraan</th>
                        <th class="border-0">Pemilik</th>
                        <th class="border-0">Petugas Input</th>
                        <th class="border-0">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $no = 1;
                        while ($data = mysqli_fetch_array($query)) :
                    ?>
                    <tr class="shadow-sm">
                        <td class="align-middle"><?= $no++ ?></td>
                        <td class="align-middle">
                            <span class="badge badge-dark px-3 py-2 rounded-pill shadow-sm"
                                style="font-size: 0.9rem; letter-spacing: 1px;">
                                <?= strtoupper($data['plat_nomor']) ?>
                            </span>
                        </td>
                        <td class="align-middle text-left">
                            <div class="font-weight-bold text-dark text-capitalize"><?= $data['jenis_kendaraan'] ?>
                            </div>
                            <small class="text-muted text-capitalize"><i class="fas fa-palette mr-1"></i> Warna:
                                <?= $data['warna'] ?></small>
                        </td>
                        <td class="align-middle text-capitalize font-weight-bold"><?= $data['pemilik'] ?></td>
                        <td class="align-middle">
                            <div class="d-flex align-items-center justify-content-center">
                                <div class="text-right mr-2">
                                    <div class="font-weight-bold text-primary small"><?= $data['nama_lengkap'] ?></div>
                                    <div class="text-muted" style="font-size: 0.7rem;">ID: <?= $data['id_user'] ?></div>
                                </div>
                                <i class="fas fa-user-edit text-gray-400"></i>
                            </div>
                        </td>
                        <td class="align-middle">
                            <button class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm"
                                data-toggle="modal" data-target="#UpdateModal<?= $data['id_kendaraan']?>">
                                <i class="fas fa-eye mr-1"></i> View
                            </button>
                        </td>
                    </tr>
                    <?php endwhile ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
// Reset pointer agar loop modal bisa berjalan ulang dari data pertama
mysqli_data_seek($query, 0); 
while ($data = mysqli_fetch_array($query)) : 
?>
<!-- MODAL UPDATE -->
<div class="modal fade" id="UpdateModal<?= $data['id_kendaraan']?>" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-car mr-2"></i>Detail Kendaraan</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="admin/edit.php" method="POST">
                <div class="modal-body px-4 py-4">
                    <input type="hidden" name="id_kendaraan" value="<?= $data['id_kendaraan']; ?>">

                    <div class="form-group mb-3 text-center">
                        <label for="u_plat<?= $data['id_kendaraan'] ?>" class="font-weight-bold text-muted small">PLAT
                            NOMOR</label>
                        <input name="UpdatePlatNo" id="u_plat<?= $data['id_kendaraan'] ?>" type="text"
                            class="form-control form-control-lg text-center rounded-pill" style="font-weight: bold"
                            value="<?= $data['plat_nomor']?>" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="u_jenis<?= $data['id_kendaraan'] ?>" class="font-weight-bold text-dark small">
                            <i class="fas fa-car mr-1 text-primary"></i> Jenis Kendaraan
                        </label>
                        <input name="UpdateJenisKendaraan" id="u_jenis<?= $data['id_kendaraan'] ?>" type="text"
                            class="form-control rounded-pill" value="<?= $data['jenis_kendaraan']?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="u_warna<?= $data['id_kendaraan'] ?>"
                                    class="font-weight-bold text-dark small">
                                    <i class="fas fa-palette mr-1 text-primary"></i> Warna
                                </label>
                                <input name="UpdateWarna" id="u_warna<?= $data['id_kendaraan'] ?>" type="text"
                                    class="form-control rounded-pill" value="<?= $data['warna']?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="u_pemilik<?= $data['id_kendaraan'] ?>"
                                    class="font-weight-bold text-dark small">
                                    <i class="fas fa-user mr-1 text-primary"></i> Pemilik
                                </label>
                                <input name="UpdatePemilik" id="u_pemilik<?= $data['id_kendaraan'] ?>" type="text"
                                    class="form-control rounded-pill" value="<?= $data['pemilik']?>" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4">
                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill mr-auto px-3"
                        data-toggle="modal" data-target="#DeleteModal<?= $data['id_kendaraan']?>">
                        <i class="fas fa-trash-alt mr-1"></i> Hapus
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3"
                        data-dismiss="modal">Batal</button>
                    <button name="update_kendaraan" type="submit"
                        class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL HAPUS -->
<div class="modal fade" id="DeleteModal<?= $data['id_kendaraan'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-body text-center py-5">
                <i class="fas fa-exclamation-circle fa-4x text-danger mb-4"></i>
                <h4 class="text-dark font-weight-bold">Konfirmasi Hapus</h4>
                <p class="text-muted px-3">Apakah Anda yakin menghapus data <b
                        class="text-dark"><?= $data['plat_nomor'] ?></b>?</p>
                <form action="admin/hapus.php" method="POST" class="mt-4">
                    <input type="hidden" name="id_kendaraan" value="<?= $data['id_kendaraan']; ?>">
                    <button type="button" class="btn btn-secondary rounded-pill px-4 mr-2"
                        data-dismiss="modal">Batal</button>
                    <button type="submit" name="hapus_kendaraan" class="btn btn-danger rounded-pill px-4">Ya,
                        Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endwhile; ?>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="ModalKendaraan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            
            <div class="modal-header border-0 p-4" style="background: linear-gradient(45deg, #4e73df, #224abe); color: white;">
                <div class="d-flex align-items-center">
                    <div class="bg-white-50 p-3 rounded-circle mr-3" style="background: rgba(255,255,255,0.2);">
                        <i class="fas fa-car-side fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="modal-title font-weight-bold mb-0">Registrasi Kendaraan</h5>
                        <p class="mb-0 small" style="opacity: 0.8;">Manajemen input data parkir</p>
                    </div>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <div class="px-4 pt-3">
                <ul class="nav nav-pills nav-fill p-1 bg-white shadow-sm" id="pills-tab" role="tablist" style="border-radius: 15px; border: 1px solid #e3e6f0;">
                    <li class="nav-item">
                        <a class="nav-link active rounded-pill small font-weight-bold py-2" id="pills-manual-tab" data-toggle="pill" href="#pills-manual" role="tab">
                            <i class="fas fa-edit mr-2"></i>Manual
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-pill small font-weight-bold py-2" id="pills-import-tab" data-toggle="pill" href="#pills-import" role="tab">
                            <i class="fas fa-file-csv mr-2"></i>Excel Import
                        </a>
                    </li>
                </ul>
            </div>

            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-manual" role="tabpanel">
                    <form action="admin/tambah_data.php" method="POST">
                        <div class="modal-body px-4 pt-3 pb-4">
                            <div class="card border-0 shadow-sm rounded-lg p-3 mb-2" style="border-radius: 15px;">
                                <div class="form-group mb-4">
                                    <label class="text-xs font-weight-bold text-primary text-uppercase tracking-wider">Nomor Polisi</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text border-0 rounded-l-pill"><i class="fas fa-id-card"></i></span>
                                        </div>
                                        <input name="InputPlatNo" type="text" class="form-control form-control-lg border-1 rounded-r-pill font-weight-bold" 
                                               placeholder="D 1234 ABC" style="letter-spacing: 2px;" required>
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label class="text-xs font-weight-bold text-gray-600 text-uppercase">Merek/Tipe Kendaraan</label>
                                    <input name="InputJenisKendaraan" type="text" class="form-control border-1 rounded-pill" placeholder="Contoh: Toyota Fortuner" required>
                                </div>

                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group mb-0">
                                            <label class="text-xs font-weight-bold text-gray-600 text-uppercase">Warna</label>
                                            <input name="InputWarna" type="text" class="form-control border-1 rounded-pill" placeholder="Putih Metalik" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-0">
                                            <label class="text-xs font-weight-bold text-gray-600 text-uppercase">Nama Pemilik</label>
                                            <input name="InputPemilik" type="text" class="form-control border-1 rounded-pill" placeholder="Sesuai STNK" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0 px-4 pb-4">
                            <button type="button" class="btn btn-link text-muted font-weight-bold text-decoration-none" data-dismiss="modal">Batal</button>
                            <button name="tambah_kendaraan" type="submit" class="btn btn-primary rounded-pill px-5 shadow-lg font-weight-bold">
                                Simpan Data <i class="fas fa-chevron-right ml-2"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="tab-pane fade" id="pills-import" role="tabpanel">
                    <div class="modal-body px-4 py-5 text-center">
                        <div class="mb-4">
                            <div class="display-4 text-success mb-3">
                                <i class="fas fa-file-invoice"></i>
                            </div>
                            <h6 class="font-weight-bold text-dark">Unggah Berkas Excel</h6>
                            <p class="text-muted px-4 small">Pastikan format kolom sesuai dengan template sistem untuk menghindari gagal sistem.</p>
                        </div>
                        
                        <form action="admin/importExcel.php" method="POST" enctype="multipart/form-data">
                            <div class="custom-file mb-3 shadow-sm">
                                <input type="file" name="file_excel" class="custom-file-input" id="importExcel" accept=".xls,.xlsx" required>
                                <label class="custom-file-label border-1 rounded-pill text-left bg-white" for="importExcel">Cari file berkas...</label>
                            </div>
                            
                            <a href="assets/template/template_kendaraan.xlsx" class="btn btn-outline-info btn-sm rounded-pill px-3 mt-2 mb-4">
                                <i class="fas fa-cloud-download-alt mr-2"></i>Unduh Template
                            </a>
                            
                            <div class="pt-4">
                                <button type="submit" name="import_data" class="btn btn-success btn-block rounded-pill shadow font-weight-bold">
                                    <i class="fas fa-check-circle mr-2"></i>Konfirmasi Import
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelector('.custom-file-input').addEventListener('change', function(e) {
    var fileName = document.getElementById("importExcel").files[0].name;
    var nextSibling = e.target.nextElementSibling;
    nextSibling.innerText = fileName;
})
</script>