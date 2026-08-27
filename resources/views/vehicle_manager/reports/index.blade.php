@extends($layout)

@section('title', 'Report History')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    section.content {
        background-color: #ffffff !important;
        padding: 30px 40px !important;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Header Section */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .page-title h1 {
        font-size: 28px;
        font-weight: 800;
        color: #1a1d23;
        margin: 0 0 5px 0;
    }

    .breadcrumb {
        background: transparent;
        padding: 0;
        margin: 0;
        font-size: 13px;
    }

    .breadcrumb-item a {
        color: #6b7280;
        text-decoration: none;
    }

    .breadcrumb-item.active {
        color: #1a1d23;
        font-weight: 600;
    }

    /* Statistics Cards */
    .stat-card {
        border-radius: 16px;
        padding: 24px;
        color: white;
        margin-bottom: 30px;
        transition: transform 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-4px);
    }

    .stat-card h3 {
        font-size: 32px;
        font-weight: 800;
        margin: 0 0 5px 0;
    }

    .stat-card p {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin: 0;
        opacity: 0.9;
    }

    .stat-card i {
        font-size: 24px;
        opacity: 0.3;
    }

    .stat-primary { background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%); }
    .stat-warning { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    .stat-info { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); }
    .stat-success { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }

    /* Filter Section */
    .filter-section {
        background: #f8f9fb;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 30px;
    }

    .filter-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: #6b7280;
        margin-bottom: 8px;
    }

    .form-control {
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        padding: 10px 15px;
        font-size: 14px;
    }

    /* Table Section */
    .table-container {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .table-header {
        background: #1e293b;
        color: white;
        padding: 20px 25px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .table-header i {
        font-size: 24px;
    }

    .table-header h2 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
    }

    .table-header small {
        font-size: 12px;
        opacity: 0.7;
        display: block;
    }

    .table {
        margin: 0;
    }

    .table thead th {
        background: #1e293b;
        color: white;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        border: none;
        padding: 15px 20px;
    }

    .table tbody td {
        padding: 15px 20px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }

    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .badge-success {
        background: rgba(16, 185, 129, 0.1);
        color: #059669;
    }

    .badge-warning {
        background: rgba(245, 158, 11, 0.1);
        color: #d97706;
    }

    .btn-action {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: all 0.2s;
    }

    .btn-view {
        background: #e0f2fe;
        color: #0ea5e9;
    }

    .btn-download {
        background: #f0fdf4;
        color: #16a34a;
    }

    .pulse-animation {
        animation: pulse-red 2s infinite;
    }

    @keyframes pulse-red {
        0%, 100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
    }
</style>

<div class="container-fluid">
    <!-- Header -->
    <div class="page-header">
        <div class="page-title">
            <h1>Reports</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route($guard . '.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Reports</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route($routePrefix . '.create') }}" class="btn btn-warning btn-round px-4" style="font-weight: 700;">
            <i class="fas fa-plus-circle mr-2"></i> Generate New Report
        </a>
    </div>

    <!-- Filters -->
    <div class="filter-section">
        <form method="GET" action="{{ route($routePrefix . '.index') }}" id="filterForm">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <label class="filter-label">Report Type</label>
                    <select name="report_type" class="form-control">
                        <option value="">All Categories</option>
                        <option value="vehicle_allocation" {{ request('report_type') == 'vehicle_allocation' ? 'selected' : '' }}>Vehicle Allocation</option>
                        <option value="fuel_consumption" {{ request('report_type') == 'fuel_consumption' ? 'selected' : '' }}>Fuel Consumption</option>
                        <option value="complaints" {{ request('report_type') == 'complaints' ? 'selected' : '' }}>Complaints</option>
                        <option value="overall_summary" {{ request('report_type') == 'overall_summary' ? 'selected' : '' }}>Overall Summary</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-6">
                    <label class="filter-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-lg-2 col-md-6">
                    <label class="filter-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-lg-3 col-md-12 d-flex align-items-end" style="gap: 10px;">
                    <button type="submit" class="btn btn-warning btn-block" style="border-radius: 10px; font-weight: 700; height: 44px;">
                        <i class="fas fa-filter mr-2"></i> Filter
                    </button>
                    @if(request()->hasAny(['report_type', 'start_date', 'end_date']))
                        <a href="{{ route($routePrefix . '.index') }}" class="btn btn-secondary" style="border-radius: 10px; height: 44px; width: 44px; padding: 0; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="table-container">
        <div class="table-header">
            <i class="fas fa-history"></i>
            <div>
                <h2>Generated Report History</h2>
                <small>Manage and view previously exported system data</small>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table js-exportable">
                <thead>
                    <tr>
                        <th>Ref No</th>
                        <th>Report Type</th>
                        <th>Reporting Period</th>
                        <th>Created Date</th>
                        <th>Status</th>
                        <th>Reply Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                        <tr>
                            <td><strong>#{{ $report->reference_no }}</strong></td>
                            <td>{{ ucwords(str_replace('_', ' ', $report->report_type)) }}</td>
                            <td>
                                <small class="text-muted">
                                    <i class="far fa-clock mr-1"></i>
                                    @if(isset($report->filters['start_date']) && isset($report->filters['end_date']))
                                        {{ date('M d', strtotime($report->filters['start_date'])) }} - 
                                        {{ date('M d, Y', strtotime($report->filters['end_date'])) }}
                                    @else
                                        N/A
                                    @endif
                                </small>
                            </td>
                            <td><span class="text-muted">{{ $report->created_at->format('M d, Y') }}</span></td>
                            <td>
                                @if($report->is_submitted)
                                    <span class="badge badge-success">Submitted</span>
                                @else
                                    <span class="badge badge-warning">Draft</span>
                                @endif
                            </td>
                            <td>
                                @if($report->reply)
                                    <div class="d-flex align-items-center">
                                        <span class="badge badge-success">REPLIED</span>
                                        @if(!$report->reply_read)
                                            <span class="badge badge-danger ml-1 pulse-animation" style="font-size: 9px;">NEW</span>
                                        @endif
                                    </div>
                                    <small class="text-muted d-block mt-1" style="font-size: 11px;">
                                        <i class="fas fa-reply-all mr-1"></i> {{ \Illuminate\Support\Str::limit($report->reply, 25) }}
                                    </small>
                                @elseif($report->is_submitted)
                                    <span class="text-muted small"><i class="fas fa-hourglass-half mr-1"></i> Waiting...</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center" style="gap: 8px;">
                                    <a href="{{ route($routePrefix . '.show', $report->id) }}" class="btn-action btn-view" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route($routePrefix . '.export', ['id' => $report->id]) }}" class="btn-action btn-download" title="Download">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-file-invoice fa-3x mb-3 opacity-50"></i>
                                    <p class="font-weight-bold">No reports found.</p>
                                    <a href="{{ route($routePrefix . '.create') }}" class="btn btn-warning btn-round btn-sm mt-3">Generate Your First Report</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $reports->links() }}
        </div>
    </div>
</div>
</section>

@section('javascript')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        if(filterForm) {
            const inputs = filterForm.querySelectorAll('input, select');
            inputs.forEach(input => {
                input.addEventListener('change', function() {
                    filterForm.submit();
                });
            });
        }
    });
</script>
@endsection
@endsection
