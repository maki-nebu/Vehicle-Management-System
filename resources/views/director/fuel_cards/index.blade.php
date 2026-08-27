@extends('layouts.director')

@section('title', 'Fuel Card Requests')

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

    /* Card Styles adapted for Premium Grid */
    .request-card {
        transition: all 0.3s ease;
        border: none;
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .request-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px -5px rgba(0, 0, 0, 0.1);
    }
    
    .card-header-premium {
        background: linear-gradient(135deg, #0f172a, #334155);
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .request-details {
        flex: 1;
    }

    .request-details .text-muted {
        color: var(--emp-text-muted) !important;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
        margin-bottom: 4px;
        display: block;
    }

    .request-details h5 {
        color: var(--emp-text-main);
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 0;
    }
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
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>{{ __('message.fuel_card_requests') }}</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('director.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.pending') }}</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                <a href="{{ route('director.fuel-cards.history') }}" class="btn btn-outline-dark btn-round px-4">
                    <i class="zmdi zmdi-time-restore mr-2"></i> {{ __('message.history') }}
                </a>
            </div>
        </div>
    </div>



    <div class="row clearfix">
        @forelse($pendingRequests as $request)
        <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
            <div class="request-card">
                <div class="card-header-premium">
                    <span class="badge badge-warning" style="background: rgba(250, 204, 21, 0.2); color: #facc15; border: 1px solid rgba(250, 204, 21, 0.3);">
                        {{ $request->code }}
                    </span>
                    <small style="color: rgba(255,255,255,0.7);">{{ $request->created_at->diffForHumans() }}</small>
                </div>
                <div class="body p-4 d-flex flex-column h-100">
                    <div class="row mb-3">
                        <div class="col-6 request-details">
                            <span class="text-muted">{{ __('message.amount') }}</span>
                            <h5>{{ number_format($request->card_amount, 2) }} <small>ETB</small></h5>
                        </div>
                        <div class="col-6 request-details text-right">
                             <span class="text-muted">{{ __('message.confirmation') }}</span>
                             @if($request->received_confirmation)
                                <i class="zmdi zmdi-check-circle text-success" style="font-size: 20px;"></i>
                             @else
                                <i class="zmdi zmdi-circle-o text-warning" style="font-size: 20px;"></i>
                             @endif
                        </div>
                    </div>
                    
                    <div class="mb-3 request-details">
                        <span class="text-muted">{{ __('message.company') }}</span>
                        <h5>{{ $request->company_name ?? 'N/A' }}</h5>
                    </div>

                    <div class="mb-4 request-details">
                        <span class="text-muted">{{ __('message.submitted_by') }}</span>
                        <h5>{{ $request->admin->name ?? 'N/A' }}</h5>
                    </div>
                    
                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                         <a href="{{ route('director.fuel-cards.pdf', $request->id) }}" class="btn btn-warning btn-icon btn-icon-mini btn-round" title="PDF">
                            <i class="zmdi zmdi-file-text"></i>
                        </a>
                        <a href="{{ route('director.fuel-cards.show', $request->id) }}" class="btn btn-primary" style="border-radius: 8px; padding: 8px 20px; background: #0f172a; border: none; font-weight: 600;">
                            {{ __('message.view_details') }} <i class="zmdi zmdi-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center" style="background: #fff; border: 1px solid #e2e8f0; color: var(--emp-text-muted); padding: 50px; border-radius: 16px;">
                <i class="zmdi zmdi-card-off" style="font-size: 48px; color: #cbd5e1; margin-bottom: 20px;"></i>
                <h5 style="color: var(--emp-text-main); font-weight: 700;">{{ __('message.no_pending_requests') }}</h5>
                <p>{{ __('message.all_caught_up') }}</p>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $pendingRequests->links() }}
    </div>
</div>
@endsection

@section('javascript')
<script src="/Smart/Admin/assets/bundles/datatablescripts.bundle.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/dataTables.buttons.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.bootstrap4.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.colVis.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.flash.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.html5.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.print.min.js"></script>
<script src="/Smart/Admin/assets/js/pages/tables/jquery-datatable.js"></script>
@endsection
