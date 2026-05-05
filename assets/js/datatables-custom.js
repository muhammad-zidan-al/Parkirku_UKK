$(document).ready(function() {
    var table = $('#dataTable').DataTable({
        "responsive": true,
        "language": {
            "search": "", 
            "searchPlaceholder": "Cari pengguna...",
            "lengthMenu": "Tampilkan _MENU_",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            "paginate": {
                "previous": "<i class='fas fa-chevron-left'></i>",
                "next": "<i class='fas fa-chevron-right'></i>"
            }
        },
        "pageLength": 5,
        "dom": '<"d-flex flex-column flex-md-row justify-content-between align-items-center mb-3"l<"search-wrapper">>rtip'
    });

    // Memindahkan input pencarian ke dalam wrapper kustom dengan ikon
    $(".search-wrapper").html(`
        <div class="position-relative">
            <i class="fas fa-search position-absolute text-muted" style="left: 15px; top: 50%; transform: translateY(-50%); z-index: 5;"></i>
            <input type="text" id="customSearch" class="form-control rounded-pill border-0 shadow-sm" 
                   placeholder="Cari Data..." style="padding-left: 40px; width: 250px;">
        </div>
    `);

    // Menghubungkan input kustom dengan fungsi pencarian DataTables
    $('#customSearch').on('keyup', function() {
        table.search(this.value).draw();
    });

    // Menghilangkan input default DataTables yang berantakan
    $('.dataTables_filter').remove();
});