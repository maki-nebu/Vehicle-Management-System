@extends('layouts.department_head')

@section('title', __('message.reports'))

@section('content')
    <div class="block-header no-print">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">{{ __('message.reports') }}</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('department.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.reports') }}</li>
                </ul>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="d-flex align-items-center justify-content-end gap-3">
                    {{-- Export Options --}}
                    <div class="dropdown mr-2">
                        <button class="btn btn-premium dropdown-toggle btn-round" type="button" id="exportDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-download"></i> {{ __('message.export') ?? 'Export' }}
                        </button>
                        <div class="dropdown-menu dropdown-menu-right shadow-lg border-0" aria-labelledby="exportDropdown" style="border-radius: 12px; min-width: 200px;">
                            <a class="dropdown-item py-3" href="{{ route('department.reports.export', ['company_name' => auth()->guard('department_head')->user()->company_name, 'type' => 'excel']) }}">
                                <i class="fas fa-file-excel text-success mr-3"></i> {{ __('message.excel_format') ?? 'Excel Format' }}
                            </a>
                            <a class="dropdown-item py-3" href="{{ route('department.reports.export', ['company_name' => auth()->guard('department_head')->user()->company_name, 'type' => 'pdf']) }}">
                                <i class="fas fa-file-pdf text-danger mr-3"></i> {{ __('message.pdf_format') ?? 'PDF Format' }}
                            </a>
                            <a class="dropdown-item py-3" href="{{ route('department.reports.export', ['company_name' => auth()->guard('department_head')->user()->company_name, 'type' => 'csv']) }}">
                                <i class="fas fa-file-csv text-info mr-3"></i> {{ __('message.csv_format') ?? 'CSV Format' }}
                            </a>
                            <a class="dropdown-item py-3" href="{{ route('department.reports.export', ['company_name' => auth()->guard('department_head')->user()->company_name, 'type' => 'html']) }}">
                                <i class="fas fa-print text-primary mr-3"></i> {{ __('message.print_format') ?? 'Print Format' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <!-- Alert Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="zmdi zmdi-check-circle"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="zmdi zmdi-alert-triangle"></i> {{ session('warning') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <!-- Filter Bar (No Print) -->
        <div class="filter-card no-print mb-4">
            <form action="{{ route('department.reports') }}" method="GET" class="d-flex w-100 align-items-end gap-3" style="flex-wrap: wrap;">
                <div class="filter-field">
                    <label>{{ __('message.date_from') }}</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="filter-control">
                </div>
                
                <div class="filter-field">
                    <label>{{ __('message.date_to') }}</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="filter-control">
                </div>

                <div class="filter-field">
                    <label>{{ __('message.employee_name') }}</label>
                    <input type="text" name="employee_name" value="{{ request('employee_name') }}" class="filter-control" placeholder="Search by employee name...">
                </div>
                
                <div class="filter-field">
                    <label>{{ __('message.status') }}</label>
                    <select name="status" class="filter-control">
                        <option value="">{{ __('message.all_statuses') }}</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('message.pending') }}</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ __('message.approved') }}</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ __('message.rejected') }}</option>
                    </select>
                </div>

                <button type="submit" class="btn-filter">
                    <i class="zmdi zmdi-filter-list"></i> {{ __('message.filter') }}
                </button>

                <a href="{{ route('department.reports') }}" class="btn-clear-filter" title="Clear All">
                    <i class="zmdi zmdi-close"></i>
                </a>
            </form>
        </div>

        <!-- Export Buttons Area -->
        <div class="d-flex align-items-center mb-4 no-print" style="position: relative; z-index: 1050;">
            <button type="button" id="btnSendToAdmin" class="btn btn-primary btn-round mr-3">
                <i class="zmdi zmdi-email"></i> {{ __('message.send_to_admin') }}
            </button>
        </div>

        <div class="row clearfix justify-content-center">
            <div class="col-lg-10 col-md-12">
                
                <!-- Paper Format Container -->
                <div class="paper-sheet" id="print-area">
                    
                    <!-- Report Header -->
                    <div class="report-header">
                        <div class="logo-area">
                            <h1 class="company-name">{{ __('message.vehicle_management_system') }}</h1>
                            <p class="department-name">{{ __('message.department_head_office') }}</p>
                        </div>
                        <div class="report-meta">
                            <h2>{{ __('message.department_vehicle_request_report') }}</h2>
                            <p>{{ __('message.generated_on') }}: {{ date('F d, Y') }}</p>
                            <p>{{ __('message.generated_by') }}: {{ Auth::guard('department_head')->user()->name }}</p>
                        </div>
                    </div>

                    <hr class="header-divider">

                    <!-- Summary Statistics Section -->
                    <div class="report-summary mb-4">
                        <h4 class="summary-title">{{ __('message.department_summary') }}</h4>
                        <table class="summary-table">
                            <tbody>
                                <tr>
                                    <td class="label">{{ __('message.department_head') }}:</td>
                                    <td class="value">{{ $stats['head_name'] }}</td>
                                    <td class="label">{{ __('message.department') }}:</td>
                                    <td class="value">{{ $stats['department_name'] }}</td>
                                </tr>
                                <tr>
                                    <td class="label">{{ __('message.total_employees') }}:</td>
                                    <td class="value">{{ $stats['total_employees'] }}</td>
                                    <td class="label">{{ __('message.total_requests') }}:</td>
                                    <td class="value">{{ $stats['total_requests'] }}</td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="stats-boxes mt-3">
                            <div class="stat-box">
                                <span class="stat-label">{{ __('message.approved') }}</span>
                                <span class="stat-value text-success">{{ $stats['approved'] }}</span>
                            </div>
                            <div class="stat-box">
                                <span class="stat-label">{{ __('message.rejected') }}</span>
                                <span class="stat-value text-danger">{{ $stats['rejected'] }}</span>
                            </div>
                            <div class="stat-box">
                                <span class="stat-label">{{ __('message.pending') }}</span>
                                <span class="stat-value text-warning">{{ $stats['pending'] }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="section-title mt-4 mb-2">{{ __('message.request_details') }}</div>

                    <!-- Report Body -->
                    <div class="report-body">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th>{{ __('message.id') }}</th>
                                    <th>{{ __('message.employee') }}</th>
                                    <th>{{ __('message.route_details') }}</th>
                                    <th>{{ __('message.date') }}</th>
                                    <th>{{ __('message.purpose') }}</th>
                                    <th>{{ __('message.status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $request)
                                <tr>
                                    <td class="col-id">#{{ $request->id }}</td>
                                    <td class="col-employee">
                                        <span class="fw-bold">{{ $request->employee->name ?? 'Unknown' }}</span>
                                    </td>
                                    <td class="col-route">
                                        <div class="route-line">{{ __('message.to') }}: {{ $request->end_location ?? $request->destination ?? 'N/A' }}</div>
                                        <div class="route-line small">{{ __('message.from') }}: {{ $request->start_location ?? 'N/A' }}</div>
                                    </td>
                                    <td class="col-date">
                                        {{ $request->start_at ? \Carbon\Carbon::parse($request->start_at)->format('M d, Y') : '-' }}
                                    </td>
                                    <td class="col-purpose">
                                        {{ Str::limit($request->purpose, 40) }}
                                    </td>
                                    <td class="col-status">
                                        @if($request->dept_head_status == 'approved')
                                            <span class="status-text success">{{ __('message.approved') }}</span>
                                        @elseif($request->dept_head_status == 'rejected')
                                            <span class="status-text danger">{{ __('message.rejected') }}</span>
                                        @else
                                            <span class="status-text warning">{{ __('message.pending') }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">{{ __('message.no_data_found') }}</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Report Footer -->
                    <div class="report-footer">
                        <div class="page-number">{{ __('message.page_of') }}</div>
                    </div>

                </div>
                <!-- End Paper Sheet -->

            </div>
        </div>
    </div>

<style>
/* Paper Sheet Styling */
.paper-sheet {
    background: #ffffff;
    width: 100%;
    min-height: 297mm; /* A4 Height */
    margin: 0 auto 30px auto;
    padding: 20mm;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    position: relative;
    border-radius: 8px;
}

/* Header */
.report-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
}

.company-name {
    font-size: 24px;
    font-weight: 700;
    color: #1a1a2e;
    margin: 0;
    text-transform: uppercase;
}

.department-name {
    font-size: 14px;
    color: #666;
    margin: 5px 0 0;
}

.report-meta {
    text-align: right;
}

.report-meta h2 {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin: 0 0 10px;
}

.report-meta p {
    font-size: 13px;
    color: #555;
    margin: 2px 0;
}

.header-divider {
    border: 0;
    border-top: 2px solid #1a1a2e;
    margin: 20px 0 30px;
}

/* Report Table */
.report-table {
    width: 100%;
    border-collapse: collapse;
    font-family: 'Times New Roman', serif; /* Classic document font */
}

.report-table th {
    text-align: left;
    background: #f8f9fa;
    color: #000;
    font-weight: 700;
    text-transform: uppercase;
    font-size: 12px;
    padding: 10px 15px;
    border-bottom: 2px solid #000;
}

.report-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
    color: #333;
    vertical-align: top;
}

.report-table tr:last-child td {
    border-bottom: 2px solid #000;
}

/* Column Specifics */
.col-id { font-family: monospace; font-weight: bold; width: 60px; }
.col-employee { width: 180px; }
.col-route { width: 250px; }
.col-date { width: 120px; white-space: nowrap; }
.col-purpose { color: #555; font-style: italic; }
.col-status { width: 100px; text-align: right; }

.status-text {
    font-weight: bold;
    font-size: 12px;
    text-transform: uppercase;
}

.status-text.success { color: #2e7d32; }
.status-text.danger { color: #c62828; }
.status-text.warning { color: #f57f17; }

/* Footer */
.report-footer {
    margin-top: 50px;
    padding-top: 20px;
    border-top: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: #999;
}

/* Filter Bar Styles */
.filter-card {
    background: #fff;
    padding: 25px;
    border-radius: 20px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
    margin-bottom: 25px;
    border: 1px solid #f1f5f9;
    display: flex;
    align-items: flex-end;
    gap: 15px;
    flex-wrap: nowrap;
}

.filter-field {
    flex: 1;
    min-width: 0;
}

.filter-field label {
    font-size: 11px;
    font-weight: 800;
    color: #64748b;
    text-transform: uppercase;
    margin-bottom: 10px;
    display: block;
    letter-spacing: 0.5px;
}

.filter-control {
    width: 100%;
    height: 48px;
    padding: 10px 18px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    font-size: 14px;
    color: #1e293b;
    background-color: #fff;
    transition: all 0.2s;
}

.filter-control:focus {
    border-color: #f59e0b;
    box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    outline: none;
}

.action-toolbar {
    gap: 10px; /* Custom gap for flex container */
}

/* Ensure gap works or fall back to margins if needed */
.action-toolbar .btn {
    margin-left: 5px;
}
.action-toolbar .btn:first-child {
    margin-left: 0;
}

.btn-filter {
    height: 48px;
    padding: 0 30px;
    border-radius: 12px;
    background: linear-gradient(135deg, #facc15 0%, #f59e0b 100%);
    color: #0f172a !important;
    font-weight: 800;
    font-size: 14px;
    border: none;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
    transition: all 0.3s;
    cursor: pointer;
}
.btn-filter:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(245, 158, 11, 0.3);
}

.btn-clear-filter {
    height: 48px;
    width: 48px;
    border-radius: 12px;
    background: #8e8e93;
    color: #fff !important;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    transition: all 0.2s;
    text-decoration: none !important;
}
.btn-clear-filter:hover { background: #636366; }

/* Summary Section */
.summary-title {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 10px;
    color: #1a1a2e;
    text-transform: uppercase;
    border-bottom: 1px solid #eee;
    padding-bottom: 5px;
}

.summary-table {
    width: 100%;
    margin-bottom: 15px;
}

.summary-table td {
    padding: 5px 10px;
    font-size: 14px;
}

.summary-table .label {
    font-weight: 600;
    color: #555;
    width: 150px;
}

.summary-table .value {
    color: #000;
    font-weight: 600;
}

.stats-boxes {
    display: flex;
    gap: 20px;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #eee;
}

.stat-box {
    flex: 1;
    background: #f8f9fa;
    padding: 10px;
    text-align: center;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.stat-box .stat-label {
    display: block;
    font-size: 12px;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-box .stat-value {
    display: block;
    font-size: 20px;
    font-weight: 700;
    margin-top: 4px;
}

.section-title {
    font-size: 15px;
    font-weight: 700;
    text-transform: uppercase;
    color: #333;
    padding-bottom: 5px;
    border-bottom: 2px solid #ccc;
}

/* Fix Dropdown Clipping */
.dropdown-menu {
    z-index: 9999 !important;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
}
.btn-group { position: relative !important; }

/* Spacing */
section.content { overflow: visible !important; }

/* Print Styles */
@media print {
    body * {
        visibility: hidden;
    }
    
    .paper-sheet, .paper-sheet * {
        visibility: visible;
    }

    .paper-sheet {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        margin: 0;
        padding: 15mm;
        box-shadow: none;
    }

    .no-print {
        display: none !important;
    }

    .sidebar, .navbar {
        display: none;
    }

    @page {
        size: A4;
        margin: 0;
    }
}
</style>

{{-- Send Report to Admin Modal --}}
<div class="modal fade" id="sendReportModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content premium-card border-0">
            <div class="modal-header bg-dark text-white p-4">
                <h5 class="modal-title font-weight-bold" style="color: #fff !important;">
                    <i class="zmdi zmdi-email mr-2" style="color: #facc15;"></i> {{ __('message.send_report_to_admin') }}
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('department.reports.send') }}" method="POST">
                @csrf
                <input type="hidden" name="filters" value="{{ json_encode(request()->query()) }}">
                <div class="modal-body p-4">
                    <div class="form-group">
                        <label class="font-weight-bold">{{ __('message.message_to_admin') }}</label>
                        <textarea name="message" class="form-control" rows="4" placeholder="{{ __('message.add_message_placeholder') }}" style="border-radius: 12px; border: 1px solid #e2e8f0;"></textarea>
                        <small class="text-muted">{{ __('message.optional_message_note') }}</small>
                    </div>
                    <div class="alert alert-info" style="border-radius: 12px;">
                        <i class="zmdi zmdi-info-outline"></i> {{ __('message.report_will_be_sent_info') }}
                    </div>
                </div>
                <div class="modal-footer border-0 p-3">
                    <button type="button" class="btn btn-secondary btn-round" data-dismiss="modal">{{ __('message.cancel') }}</button>
                    <button type="submit" class="btn btn-primary btn-round">
                        <i class="zmdi zmdi-mail-send"></i> {{ __('message.send_report') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Manual trigger for send report modal
    $('#btnSendToAdmin').on('click', function() {
        $('#sendReportModal').modal('show');
    });

    // Ensure close buttons work properly
    $('#sendReportModal .close, #sendReportModal button[data-dismiss="modal"]').on('click', function() {
        $('#sendReportModal').modal('hide');
    });

    // Quick Search Filter (Client-side)
    const filterInput = document.getElementById('page-quick-filter');
    if (filterInput) {
        filterInput.addEventListener('keyup', function() {
            const value = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('.report-table tbody tr');
            
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.indexOf(value) > -1 ? '' : 'none';
            });
        });
    }
});
</script>
@endsection
