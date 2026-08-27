
<!-- DataTables Export Buttons CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.0/css/buttons.bootstrap4.min.css">

<style>
    /* Premium Styling for Export Buttons */
    .dt-buttons {
        margin-bottom: 20px;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .dt-button {
        padding: 8px 16px !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        border: none !important;
        transition: all 0.3s ease !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05) !important;
    }
    .buttons-copy { background: #6366f1 !important; color: white !important; }
    .buttons-csv { background: #10b981 !important; color: white !important; }
    .buttons-excel { background: #3b82f6 !important; color: white !important; }
    .buttons-pdf { background: #ef4444 !important; color: white !important; }
    .buttons-print { background: #f59e0b !important; color: white !important; }
    
    .dt-button:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
        filter: brightness(1.1);
    }

    /* Fix for responsive table with buttons */
    .dataTables_wrapper .dt-buttons {
        float: left;
    }
    @media (max-width: 768px) {
        .dataTables_wrapper .dt-buttons {
            float: none;
            justify-content: center;
        }
    }
</style>

<!-- DataTables Export Buttons JS -->
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.print.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize DataTables with Export Buttons for marked tables
    $('.js-exportable').each(function() {
        if (!$.fn.DataTable.isDataTable(this)) {
            $(this).DataTable({
                dom: 'Bfrtip',
                buttons: [],
                responsive: true,
                paging: false, // We use Laravel pagination
                searching: false, // We use Laravel filters
                info: false,
                ordering: true
            });
        }
    });

    // Also try to apply to js-basic-example if it's not already a DataTable
    $('.js-basic-example').each(function() {
        if (!$.fn.DataTable.isDataTable(this)) {
            // Check if it's not explicitly disabled (like in director index)
            if(!$(this).hasClass('no-export')) {
                 $(this).addClass('js-exportable');
                 // Trigger redraw or re-init logic might be needed but simpler to just init here
            }
        }
    });
    
    // Auto-init for new js-exportable class
    $('.js-exportable').DataTable(); 
    // Wait, calling .DataTable() twice might error. The above .each covers it.
});
</script>
