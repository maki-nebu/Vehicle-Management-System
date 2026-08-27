@extends($layout)

@section('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.0/css/buttons.bootstrap4.min.css">
<style>
.report-page { background: #f4f7f6; min-height: 100vh; }
.paper-sheet {
    background: #fff;
    padding: 15mm;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
    min-height: 297mm;
    font-family: 'Times New Roman', serif;
}
.report-letterhead {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: {{ $brandSetting?->primary_color ?? '#275449' }};
    color: #ffffff;
    padding: 25px 35px;
    margin: -15mm -15mm 30px -15mm;
    border-bottom: 5px solid {{ $brandSetting?->secondary_color ?? '#f1c40f' }};
}
.report-letterhead .logo-img { height: 60px; width: auto; max-width: 250px; object-fit: contain; }
.report-letterhead .company-info h1 { font-size: 24px; font-weight: 800; margin: 0; text-transform: uppercase; letter-spacing: 1px; }
.report-letterhead .company-info p { margin: 0; font-size: 13px; opacity: 0.9; }

.report-meta { padding: 0 10px; }
.report-meta h2 { font-size: 20px; font-weight: bold; color: {{ $brandSetting?->primary_color ?? '#275449' }}; border-bottom: 2px solid {{ $brandSetting?->secondary_color ?? '#f1c40f' }}; display: inline-block; padding-bottom: 5px; margin-bottom: 15px; }
.report-meta p { font-size: 13px; margin: 2px 0; }
.summary-title { font-size: 16px; font-weight: bold; border-left: 5px solid {{ $brandSetting?->secondary_color ?? '#f1c40f' }}; padding-left: 10px; margin-bottom: 15px; text-transform: uppercase; color: #333; }
.summary-table { width: 100%; margin-bottom: 25px; border: 1px solid #eee; }
.summary-table td { padding: 12px; font-size: 14px; border: 1px solid #eee; }
.summary-table .label { font-weight: bold; width: 180px; color: #555; background: #fdfdfd; }
.summary-table .value { font-weight: bold; font-size: 15px; color: #000; }
.section-title { font-size: 15px; font-weight: bold; text-transform: uppercase; border-bottom: 1px solid #ddd; padding-bottom: 5px; margin-bottom: 15px; color: {{ $brandSetting?->primary_color ?? '#275449' }}; }
.report-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
.report-table th { background: #f4f4f4 !important; border: 1px solid #ddd !important; padding: 10px !important; font-size: 11px !important; text-transform: uppercase !important; text-align: left !important; color: #333 !important; }
.report-table td { border: 1px solid #eee !important; padding: 10px !important; font-size: 12px !important; color: #333 !important; }
.signature-area { display: flex; justify-content: space-between; margin-top: 60px; padding-top: 20px; }
.signature-box { text-align: center; min-width: 200px; }
.footer-meta { text-align: center; margin-top: 50px; font-size: 11px; color: #999; border-top: 1px solid #eee; padding-top: 15px; }

/* Custom DataTable Buttons Style */
.dt-buttons { margin-bottom: 15px; }
.btn-secondary.buttons-csv { background: #6c757d; border: none; }
.btn-secondary.buttons-excel { background: #28a745; border: none; }
.btn-secondary.buttons-pdf { background: #dc3545; border: none; }
.btn-secondary.buttons-print { background: #17a2b8; border: none; }

@media print {
    body * { visibility: hidden; }
    .report-page, .report-page * { visibility: visible; }
    .no-print { display: none !important; }
    .paper-sheet { box-shadow: none; padding: 10mm; margin: 0; width: 100%; position: absolute; left: 0; top: 0; }
    @page { size: A4; margin: 0; }
}
</style>
@endsection

@section('javascript')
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
    $('#report-table').DataTable({
        dom: 'Bfrtip',
        buttons: [
            { extend: 'csv', className: 'btn btn-sm btn-secondary btn-round mr-1', text: '<i class="fas fa-file-csv mr-1"></i> CSV' },
            { extend: 'excel', className: 'btn btn-sm btn-success btn-round mr-1', text: '<i class="fas fa-file-excel mr-1"></i> EXCEL' },
            { extend: 'pdf', className: 'btn btn-sm btn-danger btn-round mr-1', text: '<i class="fas fa-file-pdf mr-1"></i> PDF' },
            { 
               extend: 'print', 
               className: 'btn btn-sm btn-info btn-round', 
               text: '<i class="fas fa-print mr-1"></i> PRINT',
               customize: function (win) {
                   $(win.document.body).find('table').addClass('compact').css('font-size', 'inherit');
               }
            }
        ],
        pageLength: 50,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search records..."
        }
    });
});
</script>
@endsection

@section('content')

    <div class="block-header no-print">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Generated Report Preview</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route($guard . '.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route($routePrefix . '.index') }}">Reports</a></li>
                    <li class="breadcrumb-item active">Preview</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                <a href="{{ route($routePrefix . '.create') }}" class="btn btn-secondary btn-round mr-1">
                    <i class="zmdi zmdi-arrow-left"></i> BACK TO FILTERS
                </a>
                <a href="{{ route($routePrefix . '.index') }}" class="btn btn-default btn-round btn-simple">
                     CANCEL
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix justify-content-center">
            <div class="col-lg-11 col-md-12">
                
                <form action="{{ route($routePrefix . '.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="reference_no" value="{{ $reference_no }}">
                    <input type="hidden" name="report_type" value="{{ $type }}">
                    <input type="hidden" name="start_date" value="{{ $start }}">
                    <input type="hidden" name="end_date" value="{{ $end }}">
                    <input type="hidden" name="filters" value="{{ json_encode($filters) }}">
                    <input type="hidden" name="stats" value="{{ json_encode($stats) }}">

                    <!-- Paper Format Container -->
                    <div class="paper-sheet" id="print-area">
                        
                        <!-- NEW Professional Letterhead Header -->
                        <div class="report-letterhead">
                            <div class="logo-side">
                                @if($brandSetting && $brandSetting->logo_transparent)
                                    <img src="{{ asset('uploads/Setting/'.$brandSetting->logo_transparent) }}" alt="Bureau Logo" class="logo-img">
                                @elseif($brandSetting && $brandSetting->logo_white)
                                    <img src="{{ asset('uploads/Setting/'.$brandSetting->logo_white) }}" alt="Bureau Logo" class="logo-img">
                                @else
                                    <i class="fa fa-car-side fa-3x text-white"></i>
                                @endif
                            </div>
                            <div class="company-info text-right">
                                <h1>{{ $brandSetting?->siteTitle ?? strtoupper(Auth::user()->company_name) }}</h1>
                                <p>Bureau of Transport & Communication</p>
                                <p>Unified Vehicle Management Platform</p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-8">
                                <h4 class="summary-title">System Activity Report</h4>
                            </div>
                            <div class="col-4 text-right">
                                <div class="report-meta">
                                    <h2 style="margin-bottom: 5px;">{{ strtoupper(str_replace('_', ' ', $type)) }}</h2>
                                    <p><strong>Ref Code:</strong> <span class="text-primary">{{ $reference_no }}</span></p>
                                    <p><strong>Period:</strong> {{ ($start && $end) ? date('M d, Y', strtotime($start)) . ' - ' . date('M d, Y', strtotime($end)) : 'All Time' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Summary Statistics Section -->
                        <div class="report-summary mb-4">
                            <h4 class="summary-title" style="color: #4338ca;">Executive Summary</h4>
                            <table class="summary-table">
                                <tbody>
                                    @if($type == 'vehicle_allocation' || $type == 'vehicle_request')
                                        <tr>
                                            <td class="label">Total Requests:</td>
                                            <td class="value">{{ $stats['total_requests'] }}</td>
                                            <td class="label">Approved:</td>
                                            <td class="value text-success">{{ $stats['approved'] }}</td>
                                        </tr>
                                        <tr>
                                            <td class="label">Completed:</td>
                                            <td class="value text-info">{{ $stats['completed'] }}</td>
                                            <td class="label">Rejected:</td>
                                            <td class="value text-danger">{{ $stats['rejected'] }}</td>
                                        </tr>
                                        <tr>
                                            <td class="label">Pending:</td>
                                            <td class="value text-warning">{{ $stats['pending'] }}</td>
                                            <td class="label"></td>
                                            <td class="value"></td>
                                        </tr>
                                    @elseif($type == 'driver_assignment')
                                        <tr>
                                            <td class="label">Total Assignments:</td>
                                            <td class="value">{{ $stats['total_assignments'] }}</td>
                                            <td class="label">Unique Drivers:</td>
                                            <td class="value">{{ $stats['unique_drivers'] }}</td>
                                        </tr>
                                        <tr>
                                            <td class="label">Unique Vehicles:</td>
                                            <td class="value">{{ $stats['unique_vehicles'] }}</td>
                                            <td class="label"></td>
                                            <td class="value"></td>
                                        </tr>
                                    @elseif($type == 'fuel_consumption')
                                        <tr>
                                            <td class="label">Total Requests:</td>
                                            <td class="value">{{ $stats['total_requests'] }}</td>
                                            <td class="label">Total Liters:</td>
                                            <td class="value">{{ $stats['total_liters'] }} L</td>
                                        </tr>
                                        <tr>
                                            <td class="label">Avg per Request:</td>
                                            <td class="value">{{ $stats['avg_liters'] }} L</td>
                                            <td class="label">Estimated Cost:</td>
                                            <td class="value">ETB {{ $stats['estimated_cost'] }}</td>
                                        </tr>
                                    @elseif($type == 'overall_summary')
                                        <tr>
                                            <td class="label">Vehicle Requests:</td>
                                            <td class="value text-primary">{{ $stats['vehicle_requests'] }}</td>
                                            <td class="label">Total Fuel:</td>
                                            <td class="value text-success">{{ number_format($stats['fuel_liters'], 2) }} L</td>
                                        </tr>
                                        <tr>
                                            <td class="label">Complaints:</td>
                                            <td class="value text-warning">{{ $stats['complaints'] }}</td>
                                            <td class="label">Active Fleet:</td>
                                            <td class="value text-info">{{ $stats['active_vehicles'] }} Vehicles</td>
                                        </tr>
                                        <tr>
                                            <td class="label">Total Drivers:</td>
                                            <td class="value">{{ $stats['total_drivers'] }}</td>
                                            <td class="label">Total Employees:</td>
                                            <td class="value">{{ $stats['total_employees'] }}</td>
                                        </tr>
                                    @elseif($type == 'complaints')
                                        <tr>
                                            <td class="label">Total Complaints:</td>
                                            <td class="value text-primary">{{ $stats['total_complaints'] }}</td>
                                            <td class="label">Resolved:</td>
                                            <td class="value text-success">{{ $stats['resolved'] }}</td>
                                        </tr>
                                        <tr>
                                            <td class="label">Pending:</td>
                                            <td class="value text-warning">{{ $stats['pending'] }}</td>
                                            <td class="label"></td>
                                            <td class="value"></td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <!-- Report Data Section -->
                        <div class="section-title mt-4 mb-3" style="color: #4338ca;">Detailed Data Records</div>
                        <div class="report-body">
                            <table class="report-table table-sm" id="report-table">
                                <thead>
                                    @if($type == 'vehicle_allocation' || $type == 'vehicle_request' || $type == 'driver_assignment')
                                        <tr>
                                            <th>ID</th>
                                            <th>Requester / Employee</th>
                                            <th>Department</th>
                                            <th>Vehicle / Plate</th>
                                            <th>Driver</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                        </tr>
                                    @elseif($type == 'fuel_consumption')
                                        <tr>
                                            <th>ID</th>
                                            <th>Driver</th>
                                            <th>Vehicle</th>
                                            <th>Liters</th>
                                            <th>Current Level</th>
                                            <th>Date</th>
                                        </tr>
                                    @elseif($type == 'complaints')
                                        <tr>
                                            <th>ID</th>
                                            <th>Subject</th>
                                            <th>Submitter</th>
                                            <th>Priority</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                        </tr>
                                    @endif
                                </thead>
                                <tbody>
                                    @forelse($results as $res)
                                        @if($type == 'vehicle_allocation' || $type == 'vehicle_request' || $type == 'driver_assignment')
                                            <tr>
                                                <td class="col-id">#{{ $res->id }}</td>
                                                <td>{{ $res->departmentHead?->name ?? $res->employee?->name ?? 'N/A' }}</td>
                                                <td style="font-size: 11px;">{{ $res->departmentHead?->department ?? $res->employee?->department ?? 'N/A' }}</td>
                                                <td>{{ $res->vehicle ? $res->vehicle->plate_number : 'Not Assigned' }}</td>
                                                <td>{{ $res->driver?->name ?? 'N/A' }}</td>
                                                <td>{{ $res->created_at->format('Y-m-d') }}</td>
                                                <td>
                                                    <span class="badge {{ $res->status == 'approved' ? 'badge-success' : ($res->status == 'pending' ? 'badge-warning' : 'badge-danger') }}">
                                                        {{ strtoupper($res->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @elseif($type == 'fuel_consumption')
                                            <tr>
                                                <td class="col-id">#{{ $res->id }}</td>
                                                <td>{{ $res->driver?->name ?? 'N/A' }}</td>
                                                <td>{{ $res->car?->plate_number ?? 'N/A' }}</td>
                                                <td class="font-weight-bold">{{ $res->liters_given }} L</td>
                                                <td>{{ $res->current_fuel_level }}%</td>
                                                <td>{{ $res->created_at->format('Y-m-d') }}</td>
                                            </tr>
                                        @elseif($type == 'complaints')
                                            <tr>
                                                <td class="col-id">#{{ $res->id }}</td>
                                                <td>{{ $res->subject }}</td>
                                                <td>{{ $res->complainer?->name ?? 'N/A' }}</td>
                                                <td>{{ ucfirst($res->priority) }}</td>
                                                <td>
                                                    <span class="badge {{ $res->status == 'resolved' ? 'badge-success' : 'badge-warning' }}">
                                                        {{ strtoupper($res->status) }}
                                                    </span>
                                                </td>
                                                <td>{{ $res->created_at->format('Y-m-d') }}</td>
                                            </tr>
                                        @endif
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">No records found for the selected period.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Admin Remarks Section (Manual Input) -->
                        <div class="remarks-section mt-5 no-print">
                            <h4 class="section-title" style="color: #4338ca;">Admin Remarks / Observations</h4>
                            <div class="form-group">
                                <textarea name="admin_remarks" class="form-control" rows="4" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; font-family: sans-serif;" placeholder="Add your professional comments, observations, or recommendations here..."></textarea>
                                <small class="text-muted">These remarks will be saved with the report and visible to the Super Admin.</small>
                            </div>
                        </div>

                        <!-- Report Footer -->
                        <div class="report-footer mt-5">
                            <div class="signature-area">
                                <div class="signature-box">
                                    <p>__________________________</p>
                                    <p style="font-size: 13px; font-weight: bold;">Prepared By ({{ Auth::user()->name }})</p>
                                    <p style="font-size: 11px; color: #666;">Date: {{ date('F d, Y') }}</p>
                                </div>
                                <div class="signature-box">
                                    <p>__________________________</p>
                                    <p style="font-size: 13px; font-weight: bold;">Authorized Signature</p>
                                    <p style="font-size: 11px; color: #666;">Stamp Area</p>
                                </div>
                            </div>
                            <div class="footer-meta">
                                <p>This is a computer-generated report and does not require a physical stamp unless specified by policy.</p>
                                <p>System ID: {{ $reference_no }} | Page 1 of 1</p>
                            </div>
                        </div>

                    </div>

                    <!-- Final Action Buttons -->
                    <div class="row mt-4 mb-5 no-print">
                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-primary btn-round btn-lg shadow-lg px-5">
                                <i class="zmdi zmdi-check-all mr-2"></i> SAVE & ARCHIVE REPORT
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</section>
@endsection
