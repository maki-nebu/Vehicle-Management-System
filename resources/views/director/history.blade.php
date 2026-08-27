@extends('layouts.director')

@section('title', 'Assignment History')

@section('content')
<style>
    :root {
        --emp-primary: #3b82f6;
        --emp-bg: #f8fafc;
        --emp-text-main: #1e293b;
        --emp-text-muted: #64748b;
    }

    .requests-page-container {
        padding: 20px 0;
        background: transparent !important;
    }

    .page-header-minimal {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .page-title-minimal h2 {
        font-size: 28px;
        font-weight: 800;
        color: var(--emp-text-main);
        margin: 0;
        letter-spacing: -0.5px;
    }

    /* Simplified Header (Removed dark card background) */
    .block-header {
        padding: 20px 30px !important;
        margin-bottom: 25px !important;
        border-left: 5px solid #facc15 !important;
        position: relative;
        background: #0f172a !important; /* Premium Dark Slate/Black */
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .block-header h2 {
        color: #ffffff !important;
        font-weight: 800 !important;
        font-size: 24px !important;
    }

    .block-header .breadcrumb-item a {
        color: rgba(255,255,255,0.7) !important;
    }

    .block-header .breadcrumb-item.active {
        color: #facc15 !important;
    }

    /* Filter Bar Minimal */
    .filter-bar-minimal {
        background: #fff;
        padding: 20px;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
        border: 1px solid #f1f5f9;
        display: none;
    }

    /* Export Buttons Area */
    .export-actions {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .btn-export {
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #0f172a;
        color: #fff !important;
        text-decoration: none !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
        border: 1px solid #1e293b;
    }

    .btn-export i {
        font-size: 18px;
        color: #facc15;
    }

    .btn-export:hover {
        transform: translateY(-3px);
        background: #1e293b;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
        border-color: #facc15;
    }

    /* Table Overhaul */
    .table-responsive-minimal {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .table-minimal {
        width: 100%;
        border-collapse: collapse;
    }

    .table-minimal thead tr {
        background: linear-gradient(135deg, #0f172a, #334155) !important;
    }

    .table-minimal th {
        background: transparent !important;
        padding: 16px 20px;
        font-size: 13px;
        font-weight: 700;
        color: #facc15 !important;
        text-transform: uppercase;
        text-align: left;
        border: none !important;
        letter-spacing: 1px;
    }

    .table-minimal td {
        padding: 18px 20px;
        font-size: 14px;
        color: var(--emp-text-main);
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .table-minimal tr:last-child td {
        border-bottom: none;
    }
    
    .table-minimal tr:hover td {
        background: #f8fafc;
    }

    /* Status Badges */
    .badge-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .status-completed { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
    .status-progress { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }
    .status-warning { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }

</style>

<div class="requests-page-container container-fluid">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px; margin-bottom: 25px;">
        <i class="zmdi zmdi-check-circle mr-2"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 12px; margin-bottom: 25px;">
        <i class="zmdi zmdi-alert-circle mr-2"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <!-- Page Header -->
    <div class="block-header">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <h2>{{ __('message.assignment_history') }}</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('director.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.history') }}</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="filter-bar-minimal" id="filterBar">
        <div class="row align-items-end">
            <!-- Quick Search -->
            <div class="col-md-3">
                <label style="font-size: 11px; font-weight: 800; color: var(--emp-text-muted); text-transform: uppercase; margin-bottom: 8px;">Quick Search</label>
                <input type="text" id="quickSearch" class="form-control" placeholder="Search vehicle, driver, route..." style="border-radius: 10px; border: 1px solid #e2e8f0; height: 42px;">
            </div>

            <!-- Vehicle Filter -->
            <div class="col-md-2">
                <label style="font-size: 11px; font-weight: 800; color: var(--emp-text-muted); text-transform: uppercase; margin-bottom: 8px;">Vehicle</label>
                <select id="vehicleFilter" class="form-control" style="border-radius: 10px; border: 1px solid #e2e8f0; height: 42px;">
                    <option value="">All Vehicles</option>
                    @foreach($assignments->unique('vehicle_id') as $assignment)
                        @if($assignment->vehicle)
                            <option value="{{ $assignment->vehicle->name }}">{{ $assignment->vehicle->name }}</option>
                        @endif
                    @endforeach
                </select>
            </div>

            <!-- Driver Filter -->
            <div class="col-md-2">
                <label style="font-size: 11px; font-weight: 800; color: var(--emp-text-muted); text-transform: uppercase; margin-bottom: 8px;">Driver</label>
                <select id="driverFilter" class="form-control" style="border-radius: 10px; border: 1px solid #e2e8f0; height: 42px;">
                    <option value="">All Drivers</option>
                    @foreach($assignments->unique('driver_id') as $assignment)
                        @if($assignment->driver)
                            <option value="{{ $assignment->driver->name }}">{{ $assignment->driver->name }}</option>
                        @endif
                    @endforeach
                </select>
            </div>

            <!-- Trip Status Filter -->
            <div class="col-md-2">
                <label style="font-size: 11px; font-weight: 800; color: var(--emp-text-muted); text-transform: uppercase; margin-bottom: 8px;">Trip Status</label>
                <select id="statusFilter" class="form-control" style="border-radius: 10px; border: 1px solid #e2e8f0; height: 42px;">
                    <option value="">All Statuses</option>
                    <option value="completed">Completed</option>
                    <option value="approved">In Progress</option>
                    <option value="pending">Pending</option>
                </select>
            </div>

            <!-- Approval Status Filter -->
            <div class="col-md-2">
                <label style="font-size: 11px; font-weight: 800; color: var(--emp-text-muted); text-transform: uppercase; margin-bottom: 8px;">Approval</label>
                <select id="approvalFilter" class="form-control" style="border-radius: 10px; border: 1px solid #e2e8f0; height: 42px;">
                    <option value="">All</option>
                    <option value="accepted">Accepted</option>
                    <option value="pending">Pending</option>
                </select>
            </div>

            <!-- Clear Filter Button -->
            <div class="col-md-1">
                <button id="clearFilter" class="btn btn-secondary btn-block" style="border-radius: 10px; height: 42px; font-weight: 700; font-size: 12px;">
                    <i class="zmdi zmdi-refresh"></i> Clear
                </button>
            </div>
        </div>
    </div>

    <!-- Toggle Filter Button -->
    <div style="margin-bottom: 20px;">
        <button id="toggleFilter" class="btn btn-primary" style="border-radius: 10px; padding: 10px 20px; font-weight: 700; background: #0f172a; border: none;">
            <i class="zmdi zmdi-filter-list"></i> Show Filters
        </button>
    </div>

    <!-- Export Actions -->
    <div class="export-actions">
        <a href="{{ route('director.history.export', ['type' => 'excel']) }}" class="btn-export">
            <i class="zmdi zmdi-file-text"></i> EXCEL
        </a>
        <a href="{{ route('director.history.export', ['type' => 'csv']) }}" class="btn-export">
            <i class="zmdi zmdi-format-valign-bottom"></i> CSV
        </a>
        <a href="{{ route('director.history.export', ['type' => 'pdf']) }}" class="btn-export">
            <i class="zmdi zmdi-collection-pdf"></i> PDF
        </a>
        <a href="{{ route('director.history.export', ['type' => 'html']) }}" class="btn-export">
            <i class="zmdi zmdi-code"></i> HTML
        </a>
    </div>

    <!-- Requests Table -->
    <div class="table-responsive-minimal">
        <table class="table-minimal">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Vehicle</th>
                    <th>Driver</th>
                    <th>Route</th>
                    <th>Date & Time</th>
                    <th>Trip Status</th>
                    <th>Approval Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assignments as $index => $assignment)
                <tr>
                    <td style="font-weight: 700; color: var(--emp-text-muted);">{{ $assignments->firstItem() + $index }}</td>
                    <td>
                        <div style="font-weight: 600; color: #0f172a;">{{ $assignment->vehicle->name ?? 'N/A' }}</div>
                        <div style="font-size: 11px; padding: 2px 8px; background: #f1f5f9; border-radius: 4px; display: inline-block; margin-top: 4px;">{{ $assignment->vehicle->plate_number ?? 'N/A' }}</div>
                    </td>
                    <td>
                        <div style="font-weight: 600;">{{ $assignment->driver->name ?? 'N/A' }}</div>
                    </td>
                    <td>
                        <div style="font-weight: 600;">{{ $assignment->destination ?? 'N/A' }}</div>
                        <div style="font-size: 12px; color: var(--emp-text-muted);">
                            <i class="zmdi zmdi-long-arrow-right"></i> From: {{ $assignment->start_location ?? 'Not specified' }}
                        </div>
                    </td>
                    <td>
                        <div style="font-weight: 600;">
                            @if($assignment->calendar_mode == 'ec' && $assignment->start_at_ec)
                                {{ $assignment->start_at_ec }} (EC)
                            @else
                                {{ $assignment->start_at ? \Carbon\Carbon::parse($assignment->start_at)->format('M d, Y') : 'N/A' }}
                            @endif
                        </div>
                        <div style="font-size: 12px; color: var(--emp-text-muted);">
                            {{ $assignment->start_at ? \Carbon\Carbon::parse($assignment->start_at)->format('h:i A') : '' }}
                        </div>
                    </td>
                    <td>
                        @if($assignment->status == 'completed')
                            <span class="badge-status status-completed">Completed</span>
                        @elseif($assignment->status == 'approved')
                            <span class="badge-status status-progress">In Progress</span>
                        @else
                            <span class="badge-status status-warning">{{ ucfirst($assignment->status) }}</span>
                        @endif
                    </td>
                    <td>
                        @if($assignment->director_accepted)
                            <span class="badge-status status-completed">
                                <i class="zmdi zmdi-check"></i> Accepted
                            </span>
                        @else
                            <span class="badge-status status-warning">Pending Acceptance</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 50px;">
                        <i class="zmdi zmdi-inbox" style="font-size: 48px; color: #cbd5e1; display: block; margin-bottom: 10px;"></i>
                        <p style="color: var(--emp-text-muted);">{{ __('message.no_assignments_history') ?? 'No history found' }}</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="margin-top: 25px;">
        {{ $assignments->links() }}
    </div>

</div>
@endsection

@section('javascript')
<script>
$(document).ready(function() {
    // Toggle Filter Bar
    $('#toggleFilter').on('click', function() {
        $('#filterBar').slideToggle(300);
        const icon = $(this).find('i');
        const text = $(this).contents().filter(function() {
            return this.nodeType === 3;
        }).first();
        
        if ($('#filterBar').is(':visible')) {
            icon.removeClass('zmdi-filter-list').addClass('zmdi-close');
            text.replaceWith(' Hide Filters');
        } else {
            icon.removeClass('zmdi-close').addClass('zmdi-filter-list');
            text.replaceWith(' Show Filters');
        }
    });

    // Filter Function
    function filterTable() {
        const searchTerm = $('#quickSearch').val().toLowerCase();
        const vehicleFilter = $('#vehicleFilter').val().toLowerCase();
        const driverFilter = $('#driverFilter').val().toLowerCase();
        const statusFilter = $('#statusFilter').val().toLowerCase();
        const approvalFilter = $('#approvalFilter').val().toLowerCase();

        $('.table-minimal tbody tr').each(function() {
            const row = $(this);
            
            // Skip empty state row
            if (row.find('td').length === 1) {
                return;
            }

            const vehicle = row.find('td:eq(1)').text().toLowerCase();
            const driver = row.find('td:eq(2)').text().toLowerCase();
            const route = row.find('td:eq(3)').text().toLowerCase();
            const tripStatus = row.find('td:eq(5) .badge-status').text().toLowerCase();
            const approvalStatus = row.find('td:eq(6) .badge-status').text().toLowerCase();

            let show = true;

            // Quick search
            if (searchTerm && !vehicle.includes(searchTerm) && !driver.includes(searchTerm) && !route.includes(searchTerm)) {
                show = false;
            }

            // Vehicle filter
            if (vehicleFilter && !vehicle.includes(vehicleFilter)) {
                show = false;
            }

            // Driver filter
            if (driverFilter && !driver.includes(driverFilter)) {
                show = false;
            }

            // Status filter
            if (statusFilter) {
                if (statusFilter === 'approved' && !tripStatus.includes('progress')) {
                    show = false;
                } else if (statusFilter !== 'approved' && !tripStatus.includes(statusFilter)) {
                    show = false;
                }
            }

            // Approval filter
            if (approvalFilter && !approvalStatus.includes(approvalFilter)) {
                show = false;
            }

            row.toggle(show);
        });
    }

    // Attach filter events
    $('#quickSearch, #vehicleFilter, #driverFilter, #statusFilter, #approvalFilter').on('input change', filterTable);

    // Clear filters
    $('#clearFilter').on('click', function() {
        $('#quickSearch').val('');
        $('#vehicleFilter').val('');
        $('#driverFilter').val('');
        $('#statusFilter').val('');
        $('#approvalFilter').val('');
        filterTable();
    });
});
</script>
@endsection
