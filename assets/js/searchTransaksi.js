$(document).ready(function () {
    // --- Bagian DataTable (Sudah Benar) ---
    var table = $('#tableTransaksi').DataTable({
        "dom": 'lrtip',
        "language": {
            "zeroRecords": "Data tidak ditemukan",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
            "paginate": {
                "next": '<i class="fas fa-chevron-right"></i>',
                "previous": '<i class="fas fa-chevron-left"></i>'
            }
        },
        "pageLength": 10,
        "ordering": true
    });

    $('#customSearch').on('keyup', function () {
        table.search(this.value).draw();
    });

    $('.filter-status').on('click', function (e) {
        e.preventDefault();
        var val = $(this).data('value');
        var text = $(this).text();
        $('#filter-status-dropdown').html('<i class="fas fa-filter mr-1"></i> ' + text); // Pastikan ID ini sesuai dengan tombol dropdown Anda

        if (val === "masuk") {
            table.column(6).search('DI DALAM').draw();
        } else if (val === "keluar") {
            table.column(6).search('SELESAI').draw();
        } else {
            table.column(6).search('').draw();
        }
    });

    // 1. Inisialisasi Select2 dengan fitur pencarian
    $('.select2-plat').select2({
        theme: 'bootstrap4',
        placeholder: 'Ketik Plat Nomor...',
        allowClear: false,
        width: 'resolve',
        dropdownParent: $('body'), // Memastikan dropdown tidak terpotong kontainer card
        language: {
            noResults: function () {
                return "Data tidak ditemukan. Daftarkan terlebih dahulu kendaraan anda ke Admin";
            }
        }
    });
    

    // Sembunyikan error saat user mulai memilih lagi
    $('#InputIdKendaraan').on('change', function() {
        if ($(this).val() !== "") {
            $('#error-plat').fadeOut();
        }
    });
});