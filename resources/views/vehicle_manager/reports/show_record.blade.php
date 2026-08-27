@extends($layout)

@section('title', 'Report Record')

@section('content')

    <div class="block-header no-print">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Report Record</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route($guard . '.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route($routePrefix . '.index') }}">Reports</a></li>
                    <li class="breadcrumb-item active">View Record</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                <button onclick="window.print()" class="btn btn-primary btn-round">
                    <i class="zmdi zmdi-print"></i> PRINT REPORT
                </button>
                @if(!$report->is_submitted)
                    <form action="{{ route($routePrefix . '.submit', $report->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success btn-round">
                            <i class="zmdi zmdi-mail-send"></i> SEND TO SUPER ADMIN
                        </button>
                    </form>
                @else
                    <button class="btn btn-success btn-round disabled" disabled>
                        <i class="zmdi zmdi-check"></i> ALREADY SUBMITTED
                    </button>
                @endif
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="container-fluid no-print">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
    @endif

    <div class="container-fluid">
        <div class="row clearfix justify-content-center">
            <div class="col-lg-11 col-md-12">
                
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
                            <h1>{{ $brandSetting?->siteTitle ?? strtoupper($report->company_name) }}</h1>
                            <p>Bureau of Transport & Communication</p>
                            <p>Unified Vehicle Management Platform</p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-8">
                            <h4 class="summary-title">System Activity Record</h4>
                        </div>
                        <div class="col-4 text-right">
                            <div class="report-meta">
                                <h2 style="margin-bottom: 5px;">{{ strtoupper(str_replace('_', ' ', $report->report_type)) }}</h2>
                                @php
                                    $filtersData = $report->filters;
                                    if (is_string($filtersData)) {
                                        $filtersData = json_decode($filtersData, true);
                                    }
                                @endphp
                                <p><strong>Ref Code:</strong> <span class="text-primary">{{ $report->reference_no }}</span></p>
                                <p><strong>Period:</strong> {{ date('M d, Y', strtotime($filtersData['start_date'] ?? '')) }} - {{ date('M d, Y', strtotime($filtersData['end_date'] ?? '')) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Summary Statistics -->
                    <div class="report-summary mb-4">
                        <h4 class="summary-title">Executive Summary</h4>
                        <table class="summary-table">
                            <tbody>
                                @php
                                    $statsData = $report->stats;
                                    if (is_string($statsData)) {
                                        $statsData = json_decode($statsData, true);
                                    }
                                @endphp

                                @if(is_array($statsData) || is_object($statsData))
                                    @foreach($statsData as $label => $value)
                                        @if($loop->odd) <tr> @endif
                                        <td class="label">{{ ucwords(str_replace('_', ' ', $label)) }}:</td>
                                        <td class="value">{{ is_numeric($value) ? number_format($value) : $value }} {{ str_contains($label, 'fuel') || str_contains($label, 'liters') ? 'L' : '' }}</td>
                                        @if($loop->even || $loop->last) </tr> @endif
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">No summary statistics available.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    <!-- Admin Remarks -->
                    <div class="remarks-display mt-4">
                        <h4 class="section-title">Admin Remarks & Observations</h4>
                        <div class="p-3 bg-light border-left border-primary mb-4" style="font-style: italic; font-size: 15px;">
                            {{ $report->admin_remarks ?: 'No additional remarks provided by the administrator.' }}
                        </div>
                    </div>

                    <!-- Super Admin Response -->
                    @if($report->reply)
                    <div class="response-display mt-4">
                        <h4 class="section-title" style="color: #2e7d32; border-bottom: 2px solid #2e7d32;">Super Admin Response</h4>
                        <div class="p-4 rounded shadow-sm" style="background: #f1f8f1; border: 1px solid #c8e6c9;">
                            <p class="mb-3" style="font-size: 16px; color: #1b5e20; line-height: 1.6;">{{ $report->reply }}</p>
                            
                            @if($report->super_admin_file)
                            <div class="attachment-box mb-3 p-2 bg-white rounded border">
                                <span class="text-muted mr-2"><i class="zmdi zmdi-attachment-alt"></i> Attachment:</span>
                                <a href="{{ route($routePrefix . '.download_attachment', $report->id) }}" class="btn btn-sm btn-outline-success">
                                    <i class="zmdi zmdi-download"></i> Download Document
                                </a>
                            </div>
                            @endif

                            <div class="text-right">
                                <small class="text-muted">
                                    <i class="zmdi zmdi-calendar-note"></i> Replied on: {{ $report->replied_at ? $report->replied_at->format('M d, Y | h:i A') : 'N/A' }}
                                </small>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Detailed Data Snapshot -->
                    <div class="section-title mt-4 mb-2">System Record Confirmation</div>
                    <p class="text-muted" style="font-size: 12px;">This is a system-certified record of operational data. For live data retrieval, please run a new dynamic report.</p>

                    <!-- Report Footer -->
                    <div class="footer-meta">
                        <p>Saved Report Record | ID: {{ $report->id }} | Reference: {{ $report->reference_no }}</p>
                        <p>Security Hash: {{ md5($report->id . $report->reference_no) }}</p>
                    </div>

                </div>

            </div>
        </div>
    </div>

<style>
.report-page { background: #f4f7f6; min-height: 100vh; }
.paper-sheet {
    background: #fff;
    padding: 15mm !important;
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
.summary-table .label { font-weight: bold; width: 220px; color: #555; background: #fdfdfd; }
.summary-table .value { font-weight: bold; font-size: 15px; color: #000; }
.section-title { font-size: 15px; font-weight: bold; text-transform: uppercase; border-bottom: 1px solid #ddd; padding-bottom: 5px; margin-bottom: 15px; color: {{ $brandSetting?->primary_color ?? '#275449' }}; }
.signature-area { display: flex; justify-content: space-between; margin-top: 60px; padding-top: 20px; }
.signature-box { text-align: center; min-width: 200px; }
.footer-meta { text-align: center; margin-top: 50px; font-size: 11px; color: #999; border-top: 1px solid #eee; padding-top: 15px; }

@media print {
    body * { visibility: hidden; }
    .report-page, .report-page * { visibility: visible; }
    .no-print { display: none !important; }
    .paper-sheet { box-shadow: none; padding: 10mm !important; margin: 0; width: 100%; position: absolute; left: 0; top: 0; }
    @page { size: A4; margin: 0; }
}
</style>
@endsection
