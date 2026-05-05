$(document).ready(function () {
    var table = $('#tableLog').DataTable({
        "dom": 't rtip', // Tetap sembunyikan 'l' (length menu bawaan)
        "language": {
            "zeroRecords": "Data tidak ditemukan",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
            "infoEmpty": "Menampilkan 0 sampai 0 dari 0 entri",
            "paginate": {
                "next": '<i class="fas fa-chevron-right"></i>',
                "previous": '<i class="fas fa-chevron-left"></i>'
            }
        },
        "pageLength": 10, // Default awal
        "ordering": true
        
    });

    // 1. Logika Tampilkan Data (Length Menu Custom)
    $('#customLength').on('change', function () {
        var val = $(this).val();
        table.page.len(val).draw();
    });

    // 2. Membuat Input Search Custom (Sudah ada di kode Anda)
    $('#searchContainer').html(`
        <div class="search-wrapper">
            <i class="fas fa-search search-icon"></i>
            <input type="text" id="customSearch" class="form-control form-control-sm" placeholder="Cari aktivitas atau nama...">
        </div>
    `);

    // Fungsi Pencarian Custom
    $('#customSearch').on('keyup', function () {
        table.search(this.value).draw();
    });

    // Fungsi Filter Kategori (Sudah ada di kode Anda)
    $('.filter-opt').on('click', function (e) {
        e.preventDefault();
        var val = $(this).data('value');
        table.column(2).search(val).draw();

        if (val !== "") {
            $('#filterLog').addClass('text-white').removeClass('btn-light');
        } else {
            $('#filterLog').addClass('text-white').removeClass('btn-primary text-white');
        }
    });
});