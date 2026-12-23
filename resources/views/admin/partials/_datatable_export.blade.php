
<!-- DataTables Export Buttons CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.0/css/buttons.bootstrap4.min.css">

<style>
    /* Premium Styling for Export Buttons is now in datatable_custom.css */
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
    function initPremiumDataTable(selector) {
        $(selector).each(function() {
            // If it's already a DataTable but doesn't have our premium dropdown class, destroy it
            if ($.fn.DataTable.isDataTable(this)) {
                if(!$(this).closest('.dataTables_wrapper').find('.dt-export-dropdown').length) {
                    $(this).DataTable().destroy();
                } else {
                    return; // Already has premium buttons
                }
            }

            var table = $(this);
            var columnCount = table.find('thead tr:first th').length;
            
            // Determine default order and whether to enable ordering
            var defaultOrder = [[0, 'desc']]; // Default to first column descending
            var enableOrdering = true;
            
            // Special cases for specific tables
            if (table.hasClass('admin-table')) {
                defaultOrder = [[4, 'desc']]; // Created date column for admins
                enableOrdering = true;
                console.log('Admin table detected - sorting by column 4 (created date) descending');
            } else if (table.hasClass('request-table')) {
                // For requests table, enable ordering and export functionality
                enableOrdering = true;
                defaultOrder = [[0, 'asc']]; // Sort by company name
                console.log('Request table detected - enabling ordering and export functionality');
            } else {
                // General case - try to sort by second-to-last column (assuming last is actions)
                defaultOrder = [[columnCount - 2, 'desc']];
                console.log('Generic table detected - sorting by column', columnCount - 2, 'descending');
            }

            table.DataTable({
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip',
                buttons: [],
                responsive: true,
                paging: false,
                searching: false,
                info: false,
                ordering: enableOrdering,
                order: enableOrdering ? defaultOrder : []
            });
        });
    }

    // Run initialization
    initPremiumDataTable('.js-exportable');
    
    // Also try to apply to js-basic-example if it's not explicitly disabled
    $('.js-basic-example').each(function() {
        if(!$(this).hasClass('no-export')) {
             $(this).addClass('js-exportable');
        }
    });

    initPremiumDataTable('.js-exportable');
});

// Generic function to export modal/container details
function exportModalTo(type, containerSelector, title) {
    if(type === 'print') { window.print(); return; }
    
    // Extract key-value data dynamically from the view modal or container
    var textData = [];
    
    // Attempt to grab header name and subtitle
    var name = $(containerSelector).find('h3').first().text().trim() || $(containerSelector).find('.summary-title').first().text().trim();
    if(name) textData.push(['Title', name]);
    
    var subtitle = $(containerSelector).find('h3').first().next('p').text().trim() || $(containerSelector).find('.report-meta h2').text().trim();
    if(subtitle) textData.push(['Details', subtitle]);
    
    // Grab key-value table if exists
    $(containerSelector).find('table tr').each(function() {
        var tds = $(this).find('td');
        if(tds.length >= 2) {
            textData.push([$(tds[0]).text().trim(), $(tds[1]).text().trim()]);
        }
    });

    // Grab phone list
    var phones = [];
    $(containerSelector).find('#modal-phones li').each(function() {
        phones.push($(this).text().trim());
    });
    if(phones.length) textData.push(['Contact Phones', phones.join(', ')]);
    
    // Grab vehicles/driver assignments (for director/fuel/managers etc.)
    var carName = $(containerSelector).find('#modal-car-name').text().trim();
    if(carName && $(containerSelector).find('#modal-car-name').is(':visible')) {
        var plate = $(containerSelector).find('#modal-plate-number').text().trim();
        var typeCar = $(containerSelector).find('#modal-car-type').text().trim();
        textData.push(['Assigned Vehicle', carName + ' (' + plate + ') ' + typeCar]);
    }
    
    var driver = $(containerSelector).find('#modal-driver-name').text().trim();
    if(driver && $(containerSelector).find('#modal-driver-name').is(':visible')) {
        textData.push(['Assigned Driver', driver]);
    }

    // Build hidden table
    var tableHtml = '<table id="tempModalExportTable" class="display" style="display:none;">';
    tableHtml += '<thead><tr><th>Field</th><th>Value</th></tr></thead><tbody>';
    for(var i=0; i<textData.length; i++) {
        tableHtml += '<tr><td>'+textData[i][0]+'</td><td>'+textData[i][1]+'</td></tr>';
    }
    tableHtml += '</tbody></table>';
    
    $('body').append(tableHtml);
    
    // Init DataTable and trigger export
    var $tempTable = $('#tempModalExportTable').DataTable({
        dom: 'B',
        buttons: [
            { extend: 'copy', title: title, exportOptions: { columns: ':visible' } },
            { extend: 'csv', title: title, exportOptions: { columns: ':visible' } },
            { extend: 'excel', title: title, exportOptions: { columns: ':visible' } },
            { extend: 'pdf', title: title, exportOptions: { columns: ':visible' } }
        ]
    });
    
    $tempTable.button('.buttons-' + type).trigger();
    
    // Cleanup
    setTimeout(function() {
        $tempTable.destroy();
        $('#tempModalExportTable').remove();
        $('#tempModalExportTable_wrapper').remove();
    }, 1000);
}
</script>
