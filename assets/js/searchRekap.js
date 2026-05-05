$(document).ready(function () {
    // Inisialisasi DataTable
    var table = $('#rekapTable').DataTable({
        "dom": 'lrtip', // 'l' untuk length menu (pagination size), 'r' processing, 't' table, 'i' info, 'p' pagination
        "language": {
            "zeroRecords": "Data tidak ditemukan",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
            "infoEmpty": "Menampilkan 0 sampai 0 dari 0 entri",
            "lengthMenu": "Tampilkan _MENU_ data",
            "paginate": {
                "next": '<i class="fas fa-chevron-right"></i>',
                "previous": '<i class="fas fa-chevron-left"></i>'
            }
        },
        "pageLength": 10,
        "ordering": true // Mengaktifkan pengurutan
    });

    // 🔍 Fungsi Pencarian Custom
    $('#customSearch').on('keyup', function () {
        table.search(this.value).draw();
    });
    
});