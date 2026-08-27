@extends('layouts.employee')

@section('title', 'Saved History Report')

@section('content')
    <div class="block-header no-print">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">Saved History Report</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}"><i class="zmdi zmdi-home"></i> Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('employee.reports.index') }}">Reports</a></li>
                    <li class="breadcrumb-item active">#{{ $report->reference_no }}</li>
                </ul>
            </div>
            <div class="col-md-6 text-right">
                <button type="button" onclick="window.print()" class="btn btn-outline-dark btn-round mr-2"><i class="zmdi zmdi-print"></i> Print</button>
                <a href="{{ route('employee.reports.index') }}" class="btn btn-secondary btn-round ml-2">Back to List</a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">
                <div class="paper-sheet shadow-lg" id="print-area" style="background: #fff; padding: 20mm; border-radius: 4px; position: relative; min-height: 297mm; color: #000 !important;">
                    <div class="report-header d-flex justify-content-between mb-4">
                        <div class="logo-area">
                            <h1 class="company-name" style="font-size: 24px; font-weight: 700; text-transform: uppercase;">{{ __('message.vehicle_management_system') }}</h1>
                            <p class="department-name" style="font-size: 16px; color: #333;">Employee Personal Request History</p>
                        </div>
                        <div class="report-meta text-right">
                            <h2 style="font-size: 18px; font-weight: 600; margin-bottom: 5px;">{{ $report->title }}</h2>
                            <p style="margin: 0;">Date: {{ $report->created_at->format('F d, Y') }}</p>
                            <p style="margin: 0;">Ref: #{{ $report->reference_no }}</p>
                        </div>
                    </div>

                    <hr style="border-top: 2px solid #000; margin-bottom: 30px;">

                    <div class="report-summary mb-5">
                        <div class="row">
                            <div class="col-4 text-center border-right">
                                <h5 class="mb-0">{{ $report->stats['total'] ?? 0 }}</h5>
                                <p class="small text-muted text-uppercase font-weight-bold">Total Requests</p>
                            </div>
                            <div class="col-4 text-center border-right">
                                <h5 class="mb-0">{{ $report->stats['approved'] ?? 0 }}</h5>
                                <p class="small text-muted text-uppercase font-weight-bold">Approved</p>
                            </div>
                            <div class="col-4 text-center">
                                <h5 class="mb-0">{{ $report->stats['completed'] ?? 0 }}</h5>
                                <p class="small text-muted text-uppercase font-weight-bold">Completed</p>
                            </div>
                        </div>
                    </div>

                    @if($report->admin_remarks)
                        <div class="remarks-box mb-4 p-3 bg-light" style="border: 1px solid #ddd; border-top: 3px solid #111827;">
                            <h5 style="font-size: 13px; font-weight: 800; text-transform: uppercase;">Personal Remarks</h5>
                            <p style="margin: 0;">{{ $report->admin_remarks }}</p>
                        </div>
                    @endif

                    <div class="mt-5 text-center">
                        <p class="text-muted small">Generated via Employee Portal Archive.</p>
                    </div>

                    <div class="report-footer mt-5 pt-5 text-center">
                        <p style="margin-bottom: 60px;">__________________________</p>
                        <p class="font-weight-bold">{{ Auth::guard('employee')->user()->name }}</p>
                        <p class="small">Employee</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
