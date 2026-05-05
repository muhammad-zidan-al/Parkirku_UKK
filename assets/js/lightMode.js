$(document).ready(function () {
    // 1. Ambil parameter 'pesan' dari URL
    const urlParams = new URLSearchParams(window.location.search);
    const pesan = urlParams.get('pesan');

    // 2. Fungsi untuk mendapatkan tema SweetAlert secara dinamis
    // Menyesuaikan dengan status dark-mode pada body
    function getSwalTheme() {
        const isDark = document.body.classList.contains('light-mode');
        return {
            background: isDark ? '#ffffff' : '#fff',
            color: isDark ? '#fff' : '#545454',
            confirmButtonColor: '#4e73df',
            cancelButtonColor: '#858796'
        };
    }

    if (pesan) {
        // Bersihkan URL agar notifikasi tidak muncul lagi saat refresh
        const newUrl = window.location.pathname + window.location.search.replace(/(&|\?)pesan=[^&]*/, "").replace(/^&/, "?");
        window.history.replaceState({}, document.title, newUrl);

        let config = {};

        switch (pesan) {
            // NOTIFIKASI PROSES LOGIN
            case "login_berhasil":
                config = {
                    icon: 'success',
                    title: 'Selamat Datang!',
                    text: 'Login berhasil, semoga harimu menyenangkan.',
                    timer: 2000,
                    showConfirmButton: false
                };
                break;

            case "password_salah":
                config = {
                    icon: 'error',
                    title: 'Login Gagal',
                    text: 'Password yang Anda masukkan salah!',
                };
                break;

            case "user_tidak_ada":
                config = {
                    icon: 'warning',
                    title: 'Akun Tidak Ditemukan',
                    text: 'Username belum terdaftar di sistem.',
                };
                break;

            case "akun_nonaktif":
                config = {
                    icon: 'error',
                    title: 'Akses Ditolak',
                    text: 'Akun Anda telah dinonaktifkan. Silakan hubungi Admin!',
                };
                break;

            // NOTIFIKASI CRUD
            case "tambah_berhasil":
                config = {
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data baru telah ditambahkan.',
                    showConfirmButton: false,
                    timer: 2000
                };
                break;
            case "update_berhasil":
                config = {
                    icon: 'success',
                    title: 'Terupdate!',
                    text: 'Perubahan data berhasil disimpan.',
                    showConfirmButton: false,
                    timer: 2000
                };
                break;
            case "hapus_berhasil":
                config = {
                    icon: 'success',
                    title: 'Dihapus!',
                    text: 'Data telah berhasil dihapus dari sistem.',
                    showConfirmButton: false,
                    timer: 2000
                };
                break;
            case "gagal":
                config = {
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Terjadi kesalahan saat memproses data!',
                };
                break;
            
            // Notifikasi Transaksi parkir
            case "parkir_masuk":
                config = {
                    icon: 'success',
                    title: 'Kendaraan Masuk!',
                    text: 'Data parkir berhasil dicatat.',
                    showConfirmButton: true,
                    confirmButtonText: 'Oke'
                };
                break;

            case "parkir_keluar":
                const id_cetak = urlParams.get('id');
                const theme = getSwalTheme();
                Swal.fire({
                    ...theme,
                    icon: 'success',
                    title: 'Transaksi Selesai!',
                    text: 'Pembayaran berhasil diproses. Klik Cetak untuk struk.',
                    showConfirmButton: true,
                    confirmButtonText: 'Cetak Struk',
                    confirmButtonColor: '#1cc88a'
                }).then((result) => {
                    if (result.isConfirmed && id_cetak) {
                        window.open("index.php?page=cetak_struk&id=" + id_cetak, "_blank");
                    }
                });
                return; 
        }

        // Jalankan SweetAlert dengan gabungan tema dinamis
        if (Object.keys(config).length > 0) {
            const finalConfig = { ...config, ...getSwalTheme() };
            Swal.fire(finalConfig);
        }
    }
});

/**
 * FUNGSI KONFIRMASI (GLOBAL)
 * Menggunakan parameter tema agar konsisten dengan mode aplikasi
 */

function konfirmasiKeluar(id) {
    const theme = {
        background: document.body.classList.contains('light-mode') ? '#2c2f33' : '#fff',
        color: document.body.classList.contains('light-mode') ? '#fff' : '#545454'
    };

    Swal.fire({
        ...theme,
        title: 'Konfirmasi Keluar',
        text: "Kendaraan akan keluar dan biaya akan dihitung. Lanjutkan?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#1cc88a',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Proses!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            submitPostForm('petugas/update_transaksi.php', { 'id_parkir': id, 'update_transaksi': '1' });
        }
    });
}

function konfirmasiHapus(id) {
    const theme = {
        background: document.body.classList.contains('light-mode') ? '#2c2f33' : '#fff',
        color: document.body.classList.contains('light-mode') ? '#fff' : '#545454'
    };

    Swal.fire({
        ...theme,
        title: 'Apakah Anda yakin?',
        text: "Data transaksi #" + id + " akan dihapus permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74a3b',
        cancelButtonColor: '#858796',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            submitPostForm('petugas/hapus_transaksi.php', { 'id_parkir': id, 'hapus_transaksi': '1' });
        }
    });
}

// Helper untuk mengirim form POST secara dinamis agar kode lebih rapi
function submitPostForm(action, params) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = action;

    for (const key in params) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = params[key];
        form.appendChild(input);
    }

    document.body.appendChild(form);
    form.submit();
}