@extends('layouts.director')

@section('title', __('message.reports'))

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');

    :root {
        --dash-bg: #f4f7fe;
        --accent-blue: #435ebe;
        --card-white: #ffffff;
        --text-main: #2d3748;
        --text-muted: #718096;
    }

    section.content {
        background-color: var(--dash-bg) !important;
        font-family: 'Outfit', sans-serif !important;
        padding: 30px !important;
    }

    .premium-page-header {
        margin-bottom: 40px;
    }

    .btn-create-premium {
        background: #facc15;
        color: #0f172a !important;
        border: none;
        border-radius: 16px;
        padding: 14px 30px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 15px rgba(250, 204, 21, 0.2);
        transition: all 0.3s;
    }

    .btn-create-premium:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(250, 204, 21, 0.3);
        background: #eab308;
    }

    .card-glass {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    }

    .table thead th {
        background: rgba(0,0,0,0.02);
        border: none;
        text-transform: uppercase;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
        color: var(--text-muted);
        padding: 18px 25px;
    }

    .table td {
        padding: 20px 25px;
        vertical-align: middle;
        border-top: 1px solid rgba(0,0,0,0.03);
    }

    .badge-status {
        padding: 8px 16px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 11px;
        text-transform: uppercase;
    }

    .btn-view-premium {
        background: rgba(67, 94, 190, 0.1);
        color: var(--accent-blue);
        border-radius: 10px;
        padding: 8px 16px;
        font-weight: 700;
        font-size: 13px;
        transition: all 0.2s;
        border: none;
    }

    .btn-view-premium:hover {
        background: var(--accent-blue);
        color: #fff !important;
        transform: scale(1.05);
    }
</style>
@stop

@section('content')
    <div class="premium-page-header">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h2 class="font-weight-800" style="font-size: 32px; color: #1a202c; letter-spacing: -1px; margin: 0;">{{ __('message.reports') }}</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb p-0 bg-transparent mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('director.dashboard') }}" style="color: var(--text-muted); font-weight: 600;"><i class="zmdi zmdi-home mr-1"></i> {{ __('message.home') }}</a></li>
                        <li class="breadcrumb-item active font-weight-bold" style="color: var(--accent-blue);">{{ __('message.reports') }}</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-5 text-right">
                <a href="{{ route('director.reports.create') }}" class="btn-create-premium">
                    <i class="zmdi zmdi-plus-circle" style="font-size: 18px;"></i>
                    {{ __('message.generate_report') }}
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 15px; background: #dcfce7; color: #166534;">
                <div class="d-flex align-items-center">
                    <i class="zmdi zmdi-check-circle mr-3" style="font-size: 24px;"></i>
                    <span class="font-weight-bold">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <div class="card card-glass border-0 overflow-hidden">
            <div class="card-header bg-transparent border-0 px-4 pt-4 pb-2">
                <h4 class="font-weight-700 mb-0" style="color: #1e293b;"><i class="zmdi zmdi-storage mr-2 text-warning"></i> {{ __('message.saved_reports') }}</h4>
            </div>
            <div class="body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('message.report_name') }}</th>
                                <th>{{ __('message.reference_no') }}</th>
                                <th>{{ __('message.date') }}</th>
                                <th>{{ __('message.status') }}</th>
                                <th class="text-right">{{ __('message.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reports as $report)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="mr-3" style="width: 40px; height: 40px; background: rgba(0,0,0,0.03); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                                <i class="zmdi zmdi-file-text text-muted"></i>
                                            </div>
                                            <span class="font-weight-800" style="color: #1e293b; font-size: 15px;">{{ $report->title }}</span>
                                        </div>
                                    </td>
                                    <td><code class="px-2 py-1 rounded" style="background: rgba(0,0,0,0.04); color: #475569;">#{{ $report->reference_no }}</code></td>
                                    <td><span class="text-muted font-weight-600">{{ $report->created_at->format('M d, Y') }}</span></td>
                                    <td>
                                        @if($report->is_submitted)
                                            <span class="badge-status" style="background: #dcfce7; color: #166534;">{{ __('message.approved') }}</span>
                                        @else
                                            <span class="badge-status" style="background: #fef9c3; color: #854d0e;">{{ __('message.pending') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('director.reports.show', $report->id) }}" class="btn-view-premium">
                                            <i class="zmdi zmdi-eye mr-2"></i> {{ __('message.view') }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="py-4">
                                            <i class="zmdi zmdi-file-text text-muted mb-3" style="font-size: 60px; opacity: 0.2;"></i>
                                            <h5 class="text-muted">{{ __('message.no_saved_reports') }}</h5>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
