<div class="dropdown d-inline-block ml-2">
    <button class="btn dropdown-toggle" type="button" data-toggle="dropdown" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); color: #f1c40f; border-radius: 30px; font-weight: 700; border: none; padding: 8px 25px; box-shadow: 0 4px 15px rgba(26, 26, 46, 0.2);">
        <i class="fas fa-download mr-1"></i> EXPORT <i class="fas fa-chevron-down ml-1"></i>
    </button>
    <div class="dropdown-menu dropdown-menu-right" style="border-radius: 15px; border: 1px solid rgba(241, 196, 15, 0.1); box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);">
        <a class="dropdown-item py-2 fw-bold" href="#" onclick="exportModalTo('pdf', '{{ $selector ?? '#viewModal' }}', '{{ $title ?? 'Detailed_Report' }}')">
            <i class="fas fa-file-pdf text-danger mr-2"></i> PDF
        </a>
        <a class="dropdown-item py-2 fw-bold" href="#" onclick="exportModalTo('excel', '{{ $selector ?? '#viewModal' }}', '{{ $title ?? 'Detailed_Report' }}')">
            <i class="fas fa-file-excel text-success mr-2"></i> Excel
        </a>
        <a class="dropdown-item py-2 fw-bold" href="#" onclick="exportModalTo('csv', '{{ $selector ?? '#viewModal' }}', '{{ $title ?? 'Detailed_Report' }}')">
            <i class="fas fa-file-csv text-muted mr-2"></i> CSV
        </a>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item py-2 fw-bold" href="#" onclick="window.print()">
            <i class="fas fa-print text-warning mr-2"></i> Print
        </a>
    </div>
</div>
