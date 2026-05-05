function applyTheme(config) {
    const isDark = document.body.classList.contains('dark-theme');

    return {
        ...config,
        background: isDark ? '#1e1e2f' : '#ffffff',
        color: isDark ? '#ffffff' : '#000000'
    };
}

$(document).ready(function () {
    // Ambil parameter 'pesan' dari URL
    const urlParams = new URLSearchParams(window.location.search);
    const pesan = urlParams.get('pesan');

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
            case "ukuran_terlalu_besar":
                config = {
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Ukuran File terlalu besar. Max 2MB!',
                };
                break;
            case "format_tidak_valid":
                config = {
                    icon: 'error',
                    title: 'Oops...',
                    text: 'ekstensi File tidak valid!',
                };
                break;

            // Notifikasi Transaksi parkir
            case "parkir_masuk":
                config = {
                    icon: 'success',
                    title: 'Kendaraan Masuk!',
                    text: 'Data parkir berhasil dicatat.',
                    showConfirmButton: true,
                    confirmButtonText: 'Oke',
                    confirmButtonColor: '#4e73df'
                };
                break;

            case "parkir_keluar":
                config = {
                    icon: 'success',
                    title: 'Transaksi Selesai!',
                    text: 'Pembayaran berhasil diproses. Klik Oke untuk cetak struk.',
                    showConfirmButton: true,
                    confirmButtonText: 'Cetak Struk',
                    confirmButtonColor: '#1cc88a'
                };
                // Tambahkan logika redirect cetak di sini
                const id_cetak = urlParams.get('id'); // Mengambil ID dari URL (?id=...)
                Swal.fire(applyTheme(config)).then((result) => {
                    if (result.isConfirmed && id_cetak) {
                        window.open("index.php?page=cetak_struk&id=" + id_cetak, "_blank");
                    }
                });

                return; // Gunakan return agar Swal.fire tidak dipanggil dua kali di bawah
                break;

            case "transaksi_selesai":
                config = {
                    icon: 'info',
                    title: 'Sudah Keluar',
                    text: 'Transaksi ini sudah pernah diproses sebelumnya.',
                };
                break;

            case "gagal_transaksi":
                config = {
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Gagal: Kendaraan masih berada di dalam!',
                };
                break;

            case "parkir_penuh":
                config = {
                    icon: 'warning',
                    title: 'Parkir Penuh!',
                    text: 'Tunggu hingga area parkir tersedia. Silakan cari area parkir lain!',
                };
                break;
        }

        // Jalankan SweetAlert jika ada config
        if (Object.keys(config).length > 0) {
            Swal.fire(applyTheme(config));
        }

    }
});

// Fungsi untuk konfirmasi Transaksi kendaraan keluar
function konfirmasiKeluar(id) {
    Swal.fire(applyTheme({
        title: 'Konfirmasi Keluar',
        text: "Kendaraan akan keluar dan biaya akan dihitung. Lanjutkan?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#1cc88a',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Proses!',
        cancelButtonText: 'Batal'
    })).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'petugas/update_transaksi.php';

            const inputId = document.createElement('input');
            inputId.type = 'hidden';
            inputId.name = 'id_parkir';
            inputId.value = id;

            const inputSubmit = document.createElement('input');
            inputSubmit.type = 'hidden';
            inputSubmit.name = 'update_transaksi';
            inputSubmit.value = '1';

            form.appendChild(inputId);
            form.appendChild(inputSubmit);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

// function konfirmasiHapus(id) {
//     Swal.fire(applyTheme({
//         title: 'Apakah Anda yakin?',
//         text: "Data transaksi dengan ID #" + id + " akan dihapus permanen dari sistem!",
//         icon: 'warning',
//         showCancelButton: true,
//         confirmButtonColor: '#e74a3b', // Warna merah (Danger)
//         cancelButtonColor: '#858796', // Warna abu-abu
//         confirmButtonText: 'Ya, Hapus!',
//         cancelButtonText: 'Batal'
//     }).then((result) => {
//         if (result.isConfirmed) {
//             // Membuat form dinamis untuk mengirim POST
//             const form = document.createElement('form');
//             form.method = 'POST';
//             form.action = 'petugas/hapus_transaksi.php'; // Pastikan path ini benar

//             const inputId = document.createElement('input');
//             inputId.type = 'hidden';
//             inputId.name = 'id_parkir';
//             inputId.value = id;

//             const inputSubmit = document.createElement('input');
//             inputSubmit.type = 'hidden';
//             inputSubmit.name = 'hapus_transaksi'; // Harus sesuai dengan isset($_POST['hapus_transaksi'])
//             inputSubmit.value = '1';

//             form.appendChild(inputId);
//             form.appendChild(inputSubmit);
//             document.body.appendChild(form);
//             form.submit();
//         }
//     })
// }