@extends('layouts.vehicle_manager')

@section('title', __('message.fuel_card_details'))

@section('css')
<style>
    /* Premium Design System */
    :root {
        --primary-deep: #0f172a;
        --secondary-slate: #334155;
        --accent-amber: #f59e0b;
        --accent-emerald: #10b981;
        --accent-blue: #3b82f6;
        --text-slate: #475569;
        --card-bg: #ffffff;
    }

    /* Modern Layout Header */
    .block-header {
        padding: 20px 0 !important;
        margin-bottom: 30px !important;
        position: relative;
    }

    .block-header h2 {
        color: var(--primary-deep) !important;
        font-weight: 850 !important;
        font-size: 28px !important;
        letter-spacing: -0.5px;
    }

    .block-header .breadcrumb {
        background: transparent;
        padding: 0;
        margin-top: 8px;
    }

    /* Virtual Fuel Card Visual */
    .virtual-card-container {
        perspective: 1000px;
        margin-bottom: 40px;
    }

    .fuel-card-visual {
        width: 100%;
        max-width: 450px;
        height: 260px;
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 24px;
        position: relative;
        padding: 35px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
        margin: 0 auto;
        color: white;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .fuel-card-visual::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 100%;
        height: 200%;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.1) 0%, transparent 70%);
        transform: rotate(-15deg);
    }

    .card-chip {
        width: 50px;
        height: 40px;
        background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);
        border-radius: 8px;
        margin-bottom: 30px;
        position: relative;
    }

    .card-chip::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        border: 1px solid rgba(0,0,0,0.1);
        background-image: linear-gradient(90deg, transparent 20%, rgba(0,0,0,0.1) 21%, rgba(0,0,0,0.1) 25%, transparent 26%),
                          linear-gradient(0deg, transparent 40%, rgba(0,0,0,0.1) 41%, rgba(0,0,0,0.1) 45%, transparent 46%);
        background-size: 15px 15px;
    }

    .card-number {
        font-family: 'Courier New', Courier, monospace;
        font-size: 24px;
        letter-spacing: 4px;
        margin-bottom: 40px;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }

    .card-holder-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
    }

    .card-label {
        font-size: 10px;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.5);
        letter-spacing: 1px;
        margin-bottom: 4px;
    }

    .card-amount {
        font-size: 32px;
        font-weight: 800;
        color: #fbbf24;
    }

    /* Info Sections */
    .detail-section {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border: 1px solid #f1f5f9;
        height: 100%;
    }

    .section-title-modern {
        font-size: 14px;
        font-weight: 800;
        color: var(--secondary-slate);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
    }

    .section-title-modern i {
        margin-right: 12px;
        color: var(--accent-blue);
        background: #eff6ff;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
    }

    .detail-item {
        margin-bottom: 20px;
    }

    .detail-label {
        font-size: 12px;
        color: var(--text-slate);
        font-weight: 600;
        margin-bottom: 6px;
    }

    .detail-value {
        font-size: 16px;
        color: var(--primary-deep);
        font-weight: 700;
    }

    /* Status Banner */
    .status-banner {
        padding: 15px 25px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        margin-bottom: 25px;
        font-weight: 700;
    }

    .status-banner.pending { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
    .status-banner.approved { background: #ecfdf5; color: #059669; border: 1px solid #6ee7b7; }
    .status-banner.rejected { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

    /* Action Buttons */
    .btn-action-main {
        height: 50px;
        border-radius: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-pdf { background: #10b981; color: white; }
    .btn-pdf:hover { background: #059669; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2); }
    
    .btn-delete { background: #ef4444; color: white; }
    .btn-delete:hover { background: #dc2626; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(239, 68, 68, 0.2); }

    .btn-back-modern {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }
    .btn-back-modern:hover { background: #e2e8f0; color: #1e293b; }

    /* Notes Box */
    .notes-box {
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        border-left: 4px solid var(--accent-blue);
        margin-top: 15px;
    }
</style>
@endsection

@section('content')

    <div class="block-header">
        <div class="row align-items-center">
            <div class="col-lg-7 col-md-12">
                <h2 style="color: #000 !important; font-weight: 850 !important; font-size: 28px !important;">{{ __('message.fuel_card_details') }}</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 8px;">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}" style="color: #64748b;"><i class="fas fa-home"></i> {{ __('message.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.fuel_cards.index') }}" style="color: #64748b;">Fuel Cards</a></li>
                    <li class="breadcrumb-item active" style="color: #000; font-weight: 600;">Request-{{ $fuelCard->code }}</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-12 text-right">
                <a href="{{ route('vehicle_manager.fuel_cards.index') }}" class="btn btn-action-main btn-back-modern px-4 d-inline-flex">
                    <i class="fas fa-arrow-left mr-2"></i> {{ __('message.back') }}
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <!-- Left: Card Visual & Status -->
            <div class="col-lg-5">
                <div class="virtual-card-container">
                    <div class="fuel-card-visual">
                        <div class="card-chip"></div>
                        <div class="card-number">{{ wordwrap($fuelCard->code, 4, ' ', true) }}</div>
                        <div class="card-holder-row">
                            <div>
                                <div class="card-label">Bureau Name</div>
                                <div class="font-weight-bold" style="font-size: 14px;">{{ $fuelCard->company_name }}</div>
                            </div>
                            <div class="text-right">
                                <div class="card-label">Balance</div>
                                <div class="card-amount">{{ number_format($fuelCard->card_amount, 2) }} <span style="font-size: 14px;">ETB</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($fuelCard->status === 'pending')
                    <div class="status-banner pending">
                        <i class="fas fa-clock mr-3" style="font-size: 24px;"></i>
                        <div>
                            <div style="font-size: 11px; text-transform: uppercase; opacity: 0.8;">Request Status</div>
                            <div>Awaiting Approval</div>
                        </div>
                    </div>
                @elseif($fuelCard->status === 'approved')
                    <div class="status-banner approved">
                        <i class="fas fa-check-circle mr-3" style="font-size: 24px;"></i>
                        <div>
                            <div style="font-size: 11px; text-transform: uppercase; opacity: 0.8;">Request Status</div>
                            <div>Verified & Active</div>
                        </div>
                    </div>
                @else
                    <div class="status-banner rejected">
                        <i class="fas fa-times-circle mr-3" style="font-size: 24px;"></i>
                        <div>
                            <div style="font-size: 11px; text-transform: uppercase; opacity: 0.8;">Request Status</div>
                            <div>Transaction Rejected</div>
                        </div>
                    </div>
                @endif

                <div class="detail-section mb-4">
                    <h5 class="section-title-modern"><i class="fas fa-bolt"></i> Quick Actions</h5>
                    <div class="row">
                        <div class="col-6">
                            <a href="{{ route('vehicle_manager.fuel_cards.pdf', $fuelCard->id) }}" class="btn btn-action-main btn-pdf btn-block">
                                <i class="fas fa-file-pdf mr-2"></i> PDF
                            </a>
                        </div>
                        <div class="col-6">
                            <form action="{{ route('vehicle_manager.fuel_cards.destroy', $fuelCard->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-action-main btn-delete btn-block" onclick="return confirm('{{ __('message.are_you_sure') }}')">
                                    <i class="fas fa-trash-alt mr-2"></i> DELETE
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Details Panels -->
            <div class="col-lg-7">
                <div class="row">
                    <!-- Request Identity -->
                    <div class="col-md-12 mb-4">
                        <div class="detail-section">
                            <h5 class="section-title-modern"><i class="fas fa-fingerprint"></i> Request Identity</h5>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="detail-item">
                                        <div class="detail-label">System Code</div>
                                        <div class="detail-value text-primary">#{{ $fuelCard->code }}</div>
                                    </div>
                                    <div class="detail-item">
                                        <div class="detail-label">Bureau Name</div>
                                        <div class="detail-value">{{ $fuelCard->company_name }}</div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="detail-item">
                                        <div class="detail-label">Created At</div>
                                        <div class="detail-value">{{ $fuelCard->created_at->format('d M Y, h:i A') }}</div>
                                    </div>
                                    <div class="detail-item">
                                        <div class="detail-label">Submission IP</div>
                                        <div class="detail-value text-muted" style="font-size: 14px;">Logged & Verified</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Stakeholders -->
                    <div class="col-md-12 mb-4">
                        <div class="detail-section">
                            <h5 class="section-title-modern"><i class="fas fa-users-cog"></i> Stakeholders</h5>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="detail-item">
                                        <div class="detail-label">Originating Manager</div>
                                        <div class="detail-value">
                                            @if($fuelCard->vehicleManager)
                                                {{ $fuelCard->vehicleManager->name }}
                                                <div class="small text-muted font-weight-normal">(Vehicle Manager)</div>
                                            @else
                                                {{ $fuelCard->admin->name ?? 'System Admin' }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="detail-item">
                                        <div class="detail-label">Assigned Reviewer</div>
                                        <div class="detail-value">
                                            @if($fuelCard->director)
                                                {{ $fuelCard->director->director_name }}
                                                <div class="small text-muted font-weight-normal">(Executive Director)</div>
                                            @else
                                                <span class="text-muted italic">Awaiting Director Assignment</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Management Notes -->
                    <div class="col-md-12">
                        <div class="detail-section">
                            <h5 class="section-title-modern"><i class="fas fa-comment-dots"></i> Executive Remarks</h5>
                            @if($fuelCard->director_notes)
                                <div class="notes-box">
                                    <p class="mb-0 text-dark" style="line-height: 1.6;">"{{ $fuelCard->director_notes }}"</p>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-comment-slash text-muted mb-2 d-block" style="font-size: 30px; opacity: 0.3;"></i>
                                    <p class="text-muted small">No director remarks have been added to this request yet.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
