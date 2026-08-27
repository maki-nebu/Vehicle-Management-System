@extends('layouts.department_head')

@section('title', 'Complaint Details')

@section('content')
<div class="block-header">
    <div class="row align-items-center mb-0">
        <div class="col-md-6">
            <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">Complaint Details</h2>
            <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                <li class="breadcrumb-item"><a href="{{ route('department.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('department.complaints.index') }}">Complaints</a></li>
                <li class="breadcrumb-item active">Details #{{ $complaint->id }}</li>
            </ul>
        </div>
        <div class="col-md-6 text-md-right mt-3 mt-md-0">
            <a href="{{ route('department.complaints.index') }}" class="btn btn-outline-secondary btn-round">
                <i class="zmdi zmdi-arrow-left"></i> Back to History
            </a>
            <div class="dropdown d-inline-block ml-2">
                <button class="btn dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color: #facc15; color: #0f172a; font-weight: 700; border-radius: 30px;">
                    <i class="zmdi zmdi-download"></i> {{ __('message.export') }}
                </button>
                <div class="dropdown-menu dropdown-menu-right shadow border-0" style="min-width: 180px; border-radius: 12px; z-index: 1050;">
                    <a class="dropdown-item" href="{{ route('department.complaints.export_detail', ['id' => $complaint->id, 'type' => 'pdf']) }}">
                        <i class="zmdi zmdi-collection-pdf mr-2 text-danger"></i> PDF
                    </a>
                    <a class="dropdown-item" href="{{ route('department.complaints.export_detail', ['id' => $complaint->id, 'type' => 'doc']) }}">
                        <i class="zmdi zmdi-file-text mr-2 text-primary"></i> Word
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('department.complaints.export_detail', ['id' => $complaint->id, 'type' => 'html']) }}" target="_blank">
                        <i class="zmdi zmdi-code mr-2 text-info"></i> HTML View
                    </a>
                    <a class="dropdown-item" href="{{ route('department.complaints.export_detail', ['id' => $complaint->id, 'type' => 'print']) }}" target="_blank">
                        <i class="zmdi zmdi-print mr-2 text-success"></i> Print
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid" style="padding-top: 0 !important;">
    <div class="row clearfix">
        <div class="col-lg-12">
            <div class="card main-info-card shadow-sm border-0" style="border-radius: 20px; overflow: hidden;">
                <div class="card-header d-flex justify-content-between align-items-center" style="background: #000; color: #fff; padding: 25px;">
                    <div>
                        <h4 class="mb-1 font-weight-bold" style="color: #fff !important;">{{ $complaint->subject }}</h4>
                        <span class="badge badge-warning text-dark font-weight-bold px-3 py-1" style="border-radius: 30px; font-size: 10px; text-transform: uppercase;">
                            {{ $complaint->status }}
                        </span>
                    </div>
                    <div class="text-right">
                        <small class="d-block text-uppercase font-weight-bold" style="opacity: 0.7; font-size: 10px;">Submitted On</small>
                        <span class="font-weight-bold">{{ $complaint->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
                <div class="card-body p-5">
                    <div class="complaint-content p-4 bg-light rounded-lg mb-5" style="border-left: 5px solid #000; font-size: 15px; line-height: 1.8; color: #334155;">
                        {{ $complaint->message }}
                    </div>

                    <h5 class="section-title mb-4 font-weight-bold text-uppercase" style="font-size: 13px; letter-spacing: 1px; color: #64748b;">
                        <i class="zmdi zmdi-comments mr-2"></i> Communication Thread
                    </h5>

                    <div class="chat-container">
                        <ul class="chat-list list-unstyled mb-0">
                            <!-- Original Message as first entry -->
                            <li class="clearfix mb-4">
                                <div class="chat-item own p-4" style="background: #f8fafc; border-radius: 15px; border: 1px solid #e2e8f0;">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <strong class="text-dark">{{ $complaint->complainer->name ?? 'You' }}</strong>
                                        <small class="text-muted"><i class="zmdi zmdi-time"></i> {{ $complaint->created_at->format('h:i A') }}</small>
                                    </div>
                                    <p class="mb-0 text-muted">{{ $complaint->message }}</p>
                                </div>
                            </li>

                            <!-- Replies -->
                            @foreach($complaint->replies as $reply)
                            <li class="clearfix mb-4">
                                <div class="chat-item {{ $reply->replier_id == Auth::guard('department_head')->id() ? 'own' : 'other' }} p-4" 
                                     style="border-radius: 20px; {{ $reply->replier_id == Auth::guard('department_head')->id() ? 'background: #f1f5f9; border-left: 4px solid #000;' : 'background: #fff; border: 1px solid #f1f5f9; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border-left: 4px solid #facc15;' }}">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="d-flex align-items-center">
                                            <strong class="text-dark">{{ $reply->replier->name ?? 'User' }}</strong>
                                            @if(str_contains($reply->replier_type, 'Admin') || str_contains($reply->replier_type, 'SuperAdmin'))
                                                <span class="badge badge-danger ml-2 px-2" style="font-size: 9px;">OFFICIAL RESPONSE</span>
                                            @endif
                                        </div>
                                        <small class="text-muted"><i class="zmdi zmdi-time"></i> {{ $reply->created_at->format('M d, h:i A') }}</small>
                                    </div>
                                    <p class="mb-0" style="color: #475569;">{{ $reply->message }}</p>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    @if($complaint->status != 'resolved')
                    <div class="reply-section mt-5 pt-4 border-top">
                        <h6 class="mb-3 font-weight-bold text-uppercase" style="font-size: 11px;">Add a Follow-up Message</h6>
                        <form action="{{ route('department.complaints.reply', $complaint->id) }}" method="POST">
                            @csrf
                            <div class="form-group mb-3">
                                <textarea name="message" class="form-control" rows="4" placeholder="Type your message here..." required 
                                          style="border-radius: 15px; padding: 15px; border: 1px solid #e2e8f0; background: #fafafa;"></textarea>
                            </div>
                            <div class="text-right">
                                <button type="submit" class="btn btn-dark btn-round px-5 py-2 font-weight-bold" style="background: #000; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                                    <i class="zmdi zmdi-mail-send mr-2"></i> Send Reply
                                </button>
                            </div>
                        </form>
                    </div>
                    @else
                    <div class="alert alert-success mt-5 bg-soft-success border-0 p-4" style="border-radius: 15px;">
                        <div class="d-flex">
                            <i class="zmdi zmdi-check-circle mr-3 mt-1" style="font-size: 24px;"></i>
                            <div>
                                <h6 class="font-weight-bold mb-1">Issue Resolved</h6>
                                <p class="mb-0 opacity-8">This complaint thread is now closed as it has been marked as resolved by the administration.</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Spacing Fix */
    .block-header { padding: 0 !important; margin-bottom: 20px !important; }
    .bg-soft-success { background-color: #d1fae5; color: #065f46; }
</style>
@endsection
