@extends('layouts.super')

@section('title', __('message.company_information'))

@section('breadcrumb')
    <span class="bc-active">{{ __('message.information') }}</span>
@endsection

@section('content')
<div class="container-fluid" style="padding-top: 10px;">
    @if(isset($inactiveBureaus) && $inactiveBureaus->isNotEmpty())
        <div class="alert border-0 shadow-sm mb-4" style="background: #fffbeb; border-left: 4px solid #f59e0b !important; border-radius: 14px; padding: 18px 22px;">
            <div class="d-flex align-items-start justify-content-between flex-wrap" style="gap: 12px;">
                <div class="d-flex align-items-start" style="gap: 14px;">
                    <div style="width: 42px; height: 42px; border-radius: 12px; background: rgba(245, 158, 11, 0.16); color: #b45309; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div>
                        <h6 class="font-weight-bold mb-1" style="color: #92400e;">
                            Automatic 3-Week Inactivity Alert ({{ $inactiveBureaus->count() }} {{ Str::plural('Bureau', $inactiveBureaus->count()) }})
                        </h6>
                        <p class="mb-2 small" style="color: #78350f;">
                            The following bureaus have not used the system for 21+ days (3 weeks) and were automatically notified:
                        </p>
                        <div class="d-flex flex-wrap" style="gap: 8px;">
                            @foreach($inactiveBureaus as $ib)
                                <a href="{{ route('super_admin.information.show', $ib->company_name) }}"
                                   class="badge px-3 py-2"
                                   style="background: #ffffff; color: #92400e; border: 1px solid #fcd34d; border-radius: 999px; font-weight: 700; text-decoration: none;">
                                    <i class="fas fa-building mr-1"></i> {{ $ib->company_name }} ({{ $ib->days_inactive }}d)
                                    @if($ib->inactivity_alert && $ib->inactivity_alert->status === 'responded')
                                        &bull; <span class="text-success">Responded</span>
                                    @else
                                        &bull; <span class="text-danger">No Reason Yet</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row clearfix">
        @forelse($companies as $company)
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="card project_widget h-100">
                    @if($company->is_inactive)
                        <span class="inactivity-flag-pill" title="Inactive for {{ $company->days_inactive }} days">
                            <i class="fas fa-clock mr-1"></i> {{ $company->days_inactive }}d Inactive
                        </span>
                    @else
                        <span class="active-flag-pill" title="Active within last 3 weeks">
                            <i class="fas fa-check-circle mr-1"></i> Active
                        </span>
                    @endif

                    <div class="pw_icon {{ $company->logo_url ? 'has-logo' : '' }}">
                        @if($company->logo_url)
                            <img src="{{ $company->logo_url }}" alt="{{ $company->company_name }}">
                        @else
                            <i class="fas fa-building"></i>
                        @endif
                    </div>

                    <div class="pw_content">
                        <div class="pw_header">
                            <h6>{{ $company->company_name }}</h6>
                            <small class="text-muted">{{ $company->admin_name }}</small>
                            @if($company->last_activity_at)
                                <div class="mt-1 small" style="color: #64748b; font-size: 11.5px;">
                                    Last active: {{ $company->last_activity_at->diffForHumans() }}
                                </div>
                            @endif
                        </div>

                        @if($company->inactivity_alert && $company->inactivity_alert->status === 'responded' && $company->inactivity_alert->response_reason)
                            <div class="mb-3 p-2 text-left rounded" style="background: rgba(255,255,255,0.75); border: 1px solid #cbd5e1; font-size: 12px;">
                                <div class="font-weight-bold text-primary mb-1"><i class="fas fa-comment-dots mr-1"></i> Bureau Reason:</div>
                                <div class="text-dark">{{ Str::limit($company->inactivity_alert->response_reason, 85) }}</div>
                            </div>
                        @endif

                        <div class="pw_meta mt-2">
                            <a href="{{ route('super_admin.information.show', $company->company_name) }}" class="btn btn-premium btn-sm">{{ __('message.view') }} {{ __('message.detail') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="body text-center py-5">
                        <i class="fas fa-building fa-2x text-muted mb-2"></i>
                        <h5 class="mb-0">No bureaus registered yet.</h5>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection

@push('css')
<style>
    .project_widget {
        border: none;
        border-radius: 18px;
        transition: all 0.3s ease;
        overflow: hidden;
        background: #E8DCCA;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        align-items: center;
        padding-top: 34px;
        position: relative;
    }

    .project_widget:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.12);
    }

    .inactivity-flag-pill,
    .active-flag-pill {
        position: absolute;
        top: 14px;
        right: 14px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }

    .inactivity-flag-pill {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .active-flag-pill {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .pw_icon {
        width: 84px;
        height: 84px;
        background: rgba(255,255,255,0.65);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        overflow: hidden;
        border: 2px solid rgba(255,255,255,0.9);
        box-shadow: 0 6px 15px rgba(0,0,0,0.08);
    }

    .pw_icon.has-logo {
        background: #ffffff;
        padding: 8px;
    }

    .pw_icon img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .pw_icon i {
        font-size: 30px;
        color: #5D4037;
    }

    .project_widget:hover .pw_icon {
        background: #fff;
        transform: scale(1.06);
    }

    .pw_content {
        padding: 22px 24px 26px;
        text-align: center;
        width: 100%;
    }

    .pw_header {
        margin-bottom: 16px;
    }

    .pw_header h6 {
        font-size: 18px;
        font-weight: 800;
        color: #3E2723;
        margin-bottom: 4px;
        text-transform: capitalize;
    }

    .pw_header small {
        font-size: 13px;
        color: #5D4037;
        font-weight: 600;
    }

    .pw_meta .btn {
        padding: 10px 24px !important;
        border-radius: 30px !important;
        font-weight: 700 !important;
        font-size: 12.5px !important;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }
</style>
@endpush
