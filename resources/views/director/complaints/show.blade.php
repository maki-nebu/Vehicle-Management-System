@extends('layouts.director')

@section('title', __('message.complaint_details') ?? 'Complaint Details')

@section('styles')
<style>
    .complaint-header {
        background: #0f172a;
        color: #fff;
        padding: 40px 25px;
        border-radius: 20px 20px 0 0;
        position: relative;
    }
    .priority-indicator {
        position: absolute;
        top: 20px;
        right: 25px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        padding: 5px 15px;
        border-radius: 30px;
    }
    .priority-high { background: #ef4444; color: #fff; }
    .priority-medium { background: #f59e0b; color: #fff; }
    .priority-low { background: #10b981; color: #fff; }

    .complaint-body {
        background: #fff;
        padding: 30px;
        border-radius: 0 0 20px 20px;
        box-shadow: 0 5px 25px rgba(0,0,0,0.05);
    }
    .message-box {
        background: #f8fafc;
        padding: 20px;
        border-radius: 12px;
        border-left: 4px solid #facc15;
        margin-bottom: 30px;
        font-size: 15px;
        line-height: 1.6;
        color: #334155;
    }
    .reply-item {
        margin-bottom: 25px;
        padding-left: 40px;
        position: relative;
    }
    .reply-item::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e2e8f0;
    }
    .reply-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        padding: 15px 20px;
        border-radius: 12px;
    }
    .reply-admin {
        border-left: 4px solid #facc15;
        background: #fffbeb;
    }
    .replier-name {
        font-weight: 700;
        color: #0f172a;
        font-size: 14px;
    }
    .reply-date {
        font-size: 11px;
        color: #94a3b8;
    }
    .reply-form {
        margin-top: 40px;
        padding-top: 30px;
        border-top: 1px solid #e2e8f0;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h6 class="mb-1 font-weight-bold" style="color: #1e293b; font-size: 16px;">{{ __('message.complaint_details') }}</h6>
            <a href="{{ route('director.complaints.index') }}" class="text-muted" style="font-size: 13px;">
                <i class="zmdi zmdi-arrow-left"></i> {{ __('message.back_to_list') }}
            </a>
        </div>
        <div class="col-md-6 text-md-right mt-3 mt-md-0">
            <div class="dropdown d-inline-block">
                <button class="btn dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color: #facc15; color: #0f172a; font-weight: 700; border-radius: 30px;">
                    <i class="zmdi zmdi-download"></i> {{ __('message.export') }}
                </button>
                <div class="dropdown-menu dropdown-menu-right shadow border-0" style="min-width: 180px; border-radius: 12px; z-index: 1050;">
                    <a class="dropdown-item" href="{{ route('director.complaints.export_detail', ['id' => $complaint->id, 'type' => 'pdf']) }}">
                        <i class="zmdi zmdi-collection-pdf mr-2 text-danger"></i> PDF
                    </a>
                    <a class="dropdown-item" href="{{ route('director.complaints.export_detail', ['id' => $complaint->id, 'type' => 'doc']) }}">
                        <i class="zmdi zmdi-file-text mr-2 text-primary"></i> Word
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('director.complaints.export_detail', ['id' => $complaint->id, 'type' => 'html']) }}" target="_blank">
                        <i class="zmdi zmdi-code mr-2 text-info"></i> HTML View
                    </a>
                    <a class="dropdown-item" href="{{ route('director.complaints.export_detail', ['id' => $complaint->id, 'type' => 'print']) }}" target="_blank">
                        <i class="zmdi zmdi-print mr-2 text-success"></i> Print
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="complaint-container">
                <div class="complaint-header">
                    <div class="priority-indicator {{ 'priority-'.$complaint->priority }}">
                        {{ $complaint->priority }}
                    </div>
                    <h3 class="mb-2 font-weight-bold">{{ $complaint->subject }}</h3>
                    <div class="d-flex align-items-center opacity-75">
                        <i class="zmdi zmdi-calendar-note mr-2"></i>
                        <span>{{ $complaint->created_at->format('d M Y, h:i A') }}</span>
                    </div>
                </div>
                <div class="complaint-body">
                    <div class="message-box">
                        {{ $complaint->message }}
                    </div>

                    <h5 class="mb-4 font-weight-bold mt-5"><i class="zmdi zmdi-comments mr-2 text-warning"></i> {{ __('message.replies') }}</h5>
                    
                    <div class="replies-list">
                        @forelse($complaint->replies as $reply)
                            <div class="reply-item">
                                <div class="reply-card {{ $reply->replier_type == 'App\Models\Admin' ? 'reply-admin' : '' }}">
                                    <div class="d-flex justify-content-between mb-2">
                                        <div class="replier-name">
                                            @if($reply->replier_type == 'App\Models\Admin')
                                                <i class="zmdi zmdi-shield-security text-warning mr-1"></i> Admin Team
                                            @else
                                                <i class="zmdi zmdi-account mr-1"></i> {{ $reply->replier->name ?? $reply->replier->director_name ?? 'Me' }}
                                            @endif
                                        </div>
                                        <div class="reply-date">{{ $reply->created_at->diffForHumans() }}</div>
                                    </div>
                                    <div class="reply-text text-muted">{{ $reply->message }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted">
                                <i class="zmdi zmdi-info-outline mb-2" style="font-size: 24px;"></i>
                                <p>{{ __('message.no_replies_yet') }}</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="reply-form">
                         <form action="{{ route('director.complaints.reply', $complaint->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="font-weight-bold text-uppercase" style="font-size: 11px;">{{ __('message.add_reply') }}</label>
                                <textarea name="message" class="form-control" rows="4" placeholder="{{ __('message.type_your_reply') }}..." required style="border-radius: 12px;"></textarea>
                            </div>
                            <div class="text-right">
                                <button type="submit" class="btn btn-warning btn-round px-5 font-weight-bold">
                                    <i class="zmdi zmdi-mail-send"></i> {{ __('message.send_reply') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card" style="border-radius: 20px;">
                <div class="header">
                    <h2><strong>{{ __('message.status_info') }}</strong></h2>
                </div>
                <div class="body">
                    <div class="mb-4">
                        <label class="text-muted small text-uppercase font-weight-bold">{{ __('message.current_status') }}</label>
                        <div class="h5">
                            @if($complaint->status == 'pending')
                                <span class="badge badge-warning px-3 py-2" style="border-radius: 30px;">
                                    <i class="zmdi zmdi-time mr-1"></i> {{ strtoupper(__('message.pending')) }}
                                </span>
                            @elseif($complaint->status == 'in_progress')
                                <span class="badge badge-info px-3 py-2" style="border-radius: 30px;">
                                    <i class="zmdi zmdi-spinner mr-1"></i> {{ strtoupper(__('message.in_progress')) }}
                                </span>
                            @else
                                <span class="badge badge-success px-3 py-2" style="border-radius: 30px;">
                                    <i class="zmdi zmdi-check-circle mr-1"></i> {{ strtoupper(__('message.resolved')) }}
                                </span>
                            @endif
                        </div>
                    </div>
                    <hr>
                    <div class="mb-4">
                        <label class="text-muted small text-uppercase font-weight-bold">{{ __('message.assigned_to') }}</label>
                        <div class="d-flex align-items-center mt-2">
                             <div style="width: 40px; height: 40px; background: #facc15; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; color: #0f172a; font-weight: 800;">A</div>
                             <div>
                                 <div class="font-weight-bold">Fleet Admin</div>
                                 <small class="text-muted">Vehicle Management Dept.</small>
                             </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
