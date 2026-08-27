@extends('layouts.director')

@section('title', __('message.fuel_card_details'))

@section('styles')
<style>
    /* Premium Design System */
    :root {
        --primary-dark: #0f172a;
        --secondary-dark: #1e293b;
        --accent-gold: #facc15;
        --accent-gold-hover: #eab308;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --bg-light: #f8fafc;
        --glass-bg: rgba(255, 255, 255, 0.95);
    }

    /* Simplified Header (Removed dark card background) */
    .block-header {
        padding: 15px 0 !important;
        margin-bottom: 25px !important;
        border-left: 4px solid var(--accent-gold) !important;
        position: relative;
    }

    .block-header h2 {
        color: #000 !important;
        font-weight: 800 !important;
        font-size: 24px !important;
    }

    .block-header small {
        color: var(--text-muted) !important;
        font-weight: 400;
        display: block;
        margin-top: 5px;
    }

    .block-header .breadcrumb-item a {
        color: var(--text-muted) !important;
    }

    .block-header .breadcrumb-item.active {
        color: var(--accent-gold) !important;
    }

    /* Custom Cards */
    .premium-card {
        background: var(--glass-bg);
        border-radius: 20px;
        border: 1px solid rgba(226, 232, 240, 0.8);
        box-shadow: 0 10px 25px rgba(0,0,0,0.03);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }

    .premium-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.06);
    }

    .premium-card .header {
        background: linear-gradient(to right, var(--primary-dark), #334155) !important;
        padding: 22px 28px !important;
        border-bottom: 3px solid var(--accent-gold) !important;
    }

    .premium-card .header h2 {
        color: #fff !important;
        font-weight: 700 !important;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 16px !important;
        display: flex;
        align-items: center;
        margin: 0 !important;
    }

    .header-icon-main {
        background: rgba(250, 204, 21, 0.15);
        color: var(--accent-gold);
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 18px;
    }

    /* Detail Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
        padding: 10px;
    }

    .info-tile {
        background: #fcfdfe;
        padding: 20px;
        border-radius: 15px;
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
    }

    .info-tile:hover {
        background: #fff;
        border-color: var(--accent-gold);
        box-shadow: 0 5px 15px rgba(250, 204, 21, 0.05);
    }

    .info-label {
        font-size: 11px;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
        display: block;
    }

    .info-value {
        font-size: 17px;
        font-weight: 700;
        color: var(--primary-dark);
    }

    .code-badge-premium {
        background: var(--primary-dark);
        color: var(--accent-gold);
        padding: 8px 18px;
        border-radius: 10px;
        font-family: 'JetBrains Mono', 'Courier New', monospace;
        font-weight: 800;
        font-size: 20px;
        display: inline-block;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.1);
    }

    .amount-display {
        font-size: 26px;
        font-weight: 800;
        color: var(--primary-dark);
        display: flex;
        align-items: baseline;
        gap: 5px;
    }

    .amount-display .currency {
        font-size: 14px;
        color: var(--text-muted);
        font-weight: 600;
    }

    /* Status Badges */
    .badge-premium {
        padding: 10px 20px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .badge-premium.pending { background: linear-gradient(135deg, #f59e0b, #fbbf24); color: #fff; }
    .badge-premium.approved { background: linear-gradient(135deg, #10b981, #34d399); color: #fff; }
    .badge-premium.rejected { background: linear-gradient(135deg, #ef4444, #f87171); color: #fff; }

    /* Side Analytics Boxes */
    .mini-stat-card {
        display: flex;
        align-items: center;
        padding: 20px;
        background: #fff;
        border-radius: 18px;
        margin-bottom: 20px;
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
    }

    .mini-stat-card:hover {
        border-color: var(--accent-gold);
        transform: scale(1.02);
    }

    .mini-stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        background: var(--primary-dark);
        color: var(--accent-gold);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-right: 18px;
        box-shadow: 0 8px 15px rgba(15, 23, 42, 0.1);
    }

    .mini-stat-label {
        font-size: 11px;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
    }

    .mini-stat-value {
        font-size: 16px;
        font-weight: 700;
        color: var(--primary-dark);
    }

    /* Action Buttons */
    .btn-premium {
        background: linear-gradient(135deg, var(--primary-dark) 0%, #334155 100%);
        color: var(--accent-gold) !important;
        border: none;
        padding: 14px 25px;
        border-radius: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.1);
    }

    .btn-premium:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 25px rgba(15, 23, 42, 0.15);
        color: #fff !important;
    }

    .btn-outline-premium {
        background: transparent;
        color: var(--primary-dark) !important;
        border: 2px solid var(--primary-dark);
        padding: 12px 25px;
        border-radius: 12px;
        font-weight: 700;
        text-transform: uppercase;
        transition: all 0.3s ease;
    }

    .btn-outline-premium:hover {
        background: var(--primary-dark);
        color: var(--accent-gold) !important;
    }

    .section-divider {
        height: 3px;
        background: linear-gradient(to right, var(--accent-gold), transparent);
        margin: 25px 0;
        border-radius: 10px;
    }

    /* Modal Styling */
    .modal-content {
        border-radius: 20px;
        overflow: hidden;
        border: none;
        box-shadow: 0 25px 50px rgba(0,0,0,0.2);
    }

    .modal-header {
        background: var(--primary-dark);
        color: #fff;
        padding: 20px 30px;
        border-bottom: 3px solid var(--accent-gold);
    }

    .modal-body {
        padding: 30px;
    }

    .form-control-premium {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 12px 15px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .form-control-premium:focus {
        border-color: var(--accent-gold);
        box-shadow: 0 0 0 4px rgba(250, 204, 21, 0.1);
    }
</style>
@endsection

@section('content')

    <div class="block-header">
        <div class="row align-items-center">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>{{ __('message.fuel_card_details') }}
                    <small>Review and process fuel card collection request</small>
                </h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('director.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('director.fuel-cards.index') }}">{{ __('message.fuel_card_requests') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.details') }}</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                <a href="{{ route('director.fuel-cards.index') }}" class="btn btn-outline-dark btn-round px-4">
                    <i class="zmdi zmdi-arrow-left mr-2"></i> {{ __('message.back_to_requests') }}
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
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

        <div class="row">
            <!-- Left Side: Main Info -->
            <div class="col-lg-8 col-md-12">
                <div class="premium-card mb-4">
                    <div class="header">
                        <h2>
                            <div class="header-icon-main">
                                <i class="zmdi zmdi-info-outline"></i>
                            </div>
                            {{ __('message.request_information') }}
                        </h2>
                    </div>
                    <div class="body p-4">
                        <div class="row">
                            <div class="col-12">
                                <h5 class="font-weight-bold mb-4" style="color: var(--primary-dark); font-size: 18px;">
                                    {{ __('message.core_details') }}
                                </h5>
                                <div class="info-grid">
                                    <div class="info-tile">
                                        <span class="info-label">{{ __('message.code') }}</span>
                                        <div class="code-badge-premium">
                                            {{ $fuelCard->code }}
                                        </div>
                                    </div>
                                    <div class="info-tile">
                                        <span class="info-label">{{ __('message.card_amount') }}</span>
                                        <div class="amount-display">
                                            {{ number_format($fuelCard->card_amount, 2) }}
                                            <span class="currency">{{ __('message.birr') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="section-divider"></div>

                        <div class="row mt-2">
                            <div class="col-12">
                                <h5 class="font-weight-bold mb-4" style="color: var(--primary-dark); font-size: 18px;">
                                    {{ __('message.verification') }}
                                </h5>
                                <div class="info-grid">
                                    <div class="info-tile">
                                        <span class="info-label">{{ __('message.submitter_name') }}</span>
                                        <div class="info-value">{{ $fuelCard->submitter_name }}</div>
                                    </div>
                                    <div class="info-tile">
                                        <span class="info-label">{{ __('message.received_confirmation') }}</span>
                                        <div class="info-value">
                                            @if($fuelCard->received_confirmation)
                                                <span class="text-success font-weight-bold">
                                                    <i class="zmdi zmdi-check-circle"></i> {{ __('message.confirmed') }}
                                                </span>
                                            @else
                                                <span class="text-danger font-weight-bold">
                                                    <i class="zmdi zmdi-close-circle"></i> {{ __('message.not_confirmed') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="info-tile">
                                        <span class="info-label">{{ __('message.company_name') }}</span>
                                        <div class="info-value">{{ $fuelCard->company_name ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($fuelCard->director_notes)
                        <div class="section-divider"></div>
                        <div class="mt-2">
                            <h5 class="font-weight-bold mb-3" style="color: var(--primary-dark); font-size: 18px;">
                                {{ __('message.processing_notes') }}
                            </h5>
                            <div class="p-4 rounded-lg" style="background: #fffbeb; border-left: 5px solid #f59e0b;">
                                <p class="mb-0 text-dark font-italic">"{{ $fuelCard->director_notes }}"</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Side: Status & Meta -->
            <div class="col-lg-4 col-md-12">
                <div class="premium-card mb-4">
                    <div class="header">
                        <h2>
                            <div class="header-icon-main">
                                <i class="zmdi zmdi-notifications-active"></i>
                            </div>
                            {{ __('message.status') }}
                        </h2>
                    </div>
                    <div class="body p-4 text-center">
                        <div class="mb-4">
                            @if($fuelCard->status === 'pending')
                                <span class="badge-premium pending">{{ __('message.pending') }}</span>
                            @elseif($fuelCard->status === 'approved')
                                <span class="badge-premium approved">{{ __('message.approved') }}</span>
                            @else
                                <span class="badge-premium rejected">{{ __('message.rejected') }}</span>
                            @endif
                        </div>

                        @if($fuelCard->status === 'pending')
                            <div class="action-zone mt-4">
                                <form action="{{ route('director.fuel-cards.approve', $fuelCard->id) }}" method="POST">
                                    @csrf
                                    <div class="form-group text-left">
                                        <label class="small font-weight-bold text-uppercase text-muted">{{ __('message.notes') }} ({{ __('message.optional') }})</label>
                                        <textarea name="notes" class="form-control form-control-premium" rows="3" placeholder="{{ __('message.add_approval_notes') }}"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-premium btn-block mt-3">
                                        <i class="zmdi zmdi-check-circle mr-2"></i> {{ __('message.approve') }}
                                    </button>
                                </form>
                                
                                <div class="d-flex mt-4 gap-2">
                                    <button type="button" class="btn btn-outline-danger btn-round flex-grow-1 mr-2" data-toggle="modal" data-target="#rejectModal">
                                        <i class="zmdi zmdi-close-circle mr-1"></i> {{ __('message.reject') }}
                                    </button>
                                    <a href="{{ route('director.fuel-cards.pdf', $fuelCard->id) }}" class="btn btn-outline-warning btn-round flex-grow-1">
                                        <i class="zmdi zmdi-file-text mr-1"></i> PDF
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="mt-4 pt-3 border-top">
                                <a href="{{ route('director.fuel-cards.pdf', $fuelCard->id) }}" class="btn btn-premium btn-block">
                                    <i class="zmdi zmdi-download mr-2"></i> {{ __('message.download_pdf') }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Meta Boxes -->
                <div class="mini-stat-card">
                    <div class="mini-stat-icon"><i class="zmdi zmdi-account"></i></div>
                    <div class="mini-stat-content">
                        <div class="mini-stat-label">{{ __('message.created_by') }}</div>
                        <div class="mini-stat-value">{{ $fuelCard->admin->name ?? 'N/A' }}</div>
                    </div>
                </div>

                <div class="mini-stat-card">
                    <div class="mini-stat-icon"><i class="zmdi zmdi-calendar-note"></i></div>
                    <div class="mini-stat-content">
                        <div class="mini-stat-label">{{ __('message.created_date') }}</div>
                        <div class="mini-stat-value">{{ $fuelCard->created_at->format('M d, Y') }}</div>
                    </div>
                </div>

                @if($fuelCard->status === 'approved' && $fuelCard->updated_at)
                <div class="mini-stat-card">
                    <div class="mini-stat-icon" style="background: #10b981;"><i class="zmdi zmdi-check-all"></i></div>
                    <div class="mini-stat-content">
                        <div class="mini-stat-label">{{ __('message.processed_date') }}</div>
                        <div class="mini-stat-value">{{ $fuelCard->updated_at->format('M d, Y') }}</div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold text-uppercase">
                        <i class="zmdi zmdi-alert-triangle mr-2 text-warning"></i>{{ __('message.reject_request') }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" style="color: #fff;">
                        <span>&times;</span>
                    </button>
                </div>
                <form action="{{ route('director.fuel-cards.reject', $fuelCard->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="font-weight-bold text-dark text-uppercase small">{{ __('message.rejection_reason') }} <span class="text-danger">*</span></label>
                            <textarea name="notes" class="form-control form-control-premium" rows="5" required placeholder="{{ __('message.explain_rejection_reason') }}"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-link text-muted" data-dismiss="modal">{{ __('message.cancel') }}</button>
                        <button type="submit" class="btn btn-premium px-4">{{ __('message.confirm_reject') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
