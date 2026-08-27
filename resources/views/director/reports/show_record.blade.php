@extends('layouts.director')

@section('title', 'Report Details')

@section('content')
    <div class="block-header no-print">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">Report Details</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('director.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('director.reports.index') }}">{{ __('message.reports') }}</a></li>
                    <li class="breadcrumb-item active">#{{ $report->reference_no }}</li>
                </ul>
            </div>
            <div class="col-md-6 col-sm-12 text-right">
                <button type="button" onclick="window.print()" class="btn btn-outline-primary btn-round mr-2">
                    <i class="zmdi zmdi-print"></i> {{ __('message.print') }}
                </button>
                @if(!$report->is_submitted)
                    <form action="{{ route('director.reports.submit', $report->id) }}" method="POST" style="display: inline-block;">
                        @csrf
                        <button type="submit" class="btn btn-success btn-round shadow-sm">
                            <i class="zmdi zmdi-mail-send"></i> Submit to Admin
                        </button>
                    </form>
                @endif
                <a href="{{ route('director.reports.index') }}" class="btn btn-secondary btn-round btn-simple">Back</a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="zmdi zmdi-check-circle"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">
                
                <div class="paper-sheet shadow-lg" id="print-area" style="background: #fff; padding: 20mm; border-radius: 8px; position: relative; min-height: 297mm; color: #000 !important;">
                    
                    <div class="report-header d-flex justify-content-between mb-4">
                        <div class="logo-area">
                            <h1 class="company-name" style="font-size: 24px; font-weight: 700; text-transform: uppercase;">{{ __('message.vehicle_management_system') }}</h1>
                            <p class="department-name" style="font-size: 16px; color: #333;">{{ __('message.director_office_report') ?? 'Director Office Result' }}</p>
                        </div>
                        <div class="report-meta text-right">
                            <h2 style="font-size: 18px; font-weight: 600; margin-bottom: 5px;">{{ $report->title }}</h2>
                            <p style="margin: 0;">{{ __('message.generated_on') }}: {{ $report->created_at->format('F d, Y') }}</p>
                            <p style="margin: 0;">{{ __('message.reference') }}: #{{ $report->reference_no }}</p>
                            <p style="margin: 0;">{{ __('message.status') }}: {{ $report->is_submitted ? 'Submitted' : 'Draft' }}</p>
                        </div>
                    </div>

                    <hr style="border-top: 2px solid #000; margin-bottom: 30px;">

                    <div class="report-summary mb-5">
                        <h4 class="summary-title" style="font-weight: 700; border-bottom: 1px solid #000; padding-bottom: 5px; margin-bottom: 15px;">Executive Summary</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm no-border">
                                    <tr>
                                        <td class="font-weight-bold" style="width: 200px;">Total Assignments:</td>
                                        <td>{{ $report->stats['total_assignments'] ?? 0 }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Completed Trips:</td>
                                        <td>{{ $report->stats['total_completed'] ?? 0 }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm no-border">
                                    <tr>
                                        <td class="font-weight-bold" style="width: 200px;">Accepted by Director:</td>
                                        <td class="text-success">{{ $report->stats['total_accepted'] ?? 0 }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Pending Approval:</td>
                                        <td class="text-warning">{{ $report->stats['total_pending'] ?? 0 }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    @if($report->admin_remarks)
                        <div class="remarks-box mb-4 p-3 bg-light" style="border-left: 5px solid #0f172a; border-radius: 4px;">
                            <h5 style="font-size: 14px; font-weight: 800; text-transform: uppercase; color: #64748b;">Director Remarks</h5>
                            <p style="margin: 0; font-style: italic;">{{ $report->admin_remarks }}</p>
                        </div>
                    @endif

                    <div class="mt-4 text-center">
                        <p class="text-muted small">This is a saved report record. Individual line data is stored in the archives.</p>
                    </div>

                    <!-- Signatures -->
                    <div class="report-footer mt-5 pt-5">
                        <div class="row">
                            <div class="col-md-6 text-center">
                                <p style="margin-bottom: 60px;">__________________________</p>
                                <p class="font-weight-bold">{{ Auth::guard('director')->user()->director_name }}</p>
                                <p class="small">Director of Fleet Operations</p>
                            </div>
                            <div class="col-md-6 text-center">
                                <p style="margin-bottom: 60px;">__________________________</p>
                                <p class="font-weight-bold">Authorized Signature</p>
                                <p class="small">Official Stamp Area</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
