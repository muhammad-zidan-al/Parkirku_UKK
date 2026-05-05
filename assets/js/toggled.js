/**
 * Toggled.js - Manajemen Sidebar ParkirKu
 * Menangani perilaku responsif sidebar pada mode mobile.
 */

document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('accordionSidebar');
    const toggleButton = document.getElementById('sidebarToggleTop');

    // --- 1. Logika Inisialisasi (Mencegah Sidebar Terbuka Saat Refresh) ---
    function initSidebar() {
        if (window.innerWidth <= 768) {
            // Pastikan class 'toggled' dihapus saat halaman dimuat di mobile
            if (sidebar) {
                sidebar.classList.remove('toggled');
            }
            
            // Hapus cache status sidebar dari localStorage jika menggunakan template SB Admin 2
            // Ini mencegah sidebar "ingat" status terbuka setelah di-refresh
            localStorage.removeItem('sb|sidebar-toggle');
        }
    }

    // Jalankan saat pertama kali muat
    initSidebar();


    // --- 2. Logika Klik Luar (Click Outside to Close) ---
    document.addEventListener('click', function(event) {
        // Hanya jalankan logika ini jika di layar mobile
        if (window.innerWidth <= 768) {
            
            // Cek apakah sidebar ada dan sedang dalam posisi terbuka (punya class 'toggled')
            if (sidebar && sidebar.classList.contains('toggled')) {
                
                const isClickInsideSidebar = sidebar.contains(event.target);
                const isClickOnToggleButton = toggleButton ? toggleButton.contains(event.target) : false;

                // Jika yang diklik BUKAN sidebar DAN BUKAN tombol toggle
                if (!isClickInsideSidebar && !isClickOnToggleButton) {
                    sidebar.classList.remove('toggled');
                    
                    // Opsional: Jika menggunakan Bootstrap 4/5 collapse pada mobile
                    // $('.navbar-collapse').collapse('hide'); 
                }
            }
        }
    });

    // --- 3. Listener Perubahan Ukuran Layar (Resize) ---
    // Jika user mengubah ukuran browser dari desktop ke mobile secara manual
    window.addEventListener('resize', function() {
        if (window.innerWidth <= 768) {
            // Kita tidak menutup paksa di sini agar tidak mengganggu user yang sedang resize,
            // tapi memastikan status storage bersih.
            localStorage.removeItem('sb|sidebar-toggle');
        }
    });
});