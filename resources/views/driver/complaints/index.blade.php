@extends('layouts.driver')

@section('title', __('message.complaints') ?? 'Complaints')

@section('content')
    <div class="block-header" style="background: #0f172a; color: #ffffff;">
    <div class="row align-items-center">
        <div class="col-md-6 col-sm-12">
            <h2 class="mb-0 font-weight-bold">{{ __('message.complaints') ?? 'Complaints' }}</h2>
            <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                <li class="breadcrumb-item"><a href="{{ route('driver.dashboard') }}" style="color:#ffffff;"><i class="zmdi zmdi-home" style="color:#ffffff;"></i> {{ __('message.home') }}</a></li>
                <li class="breadcrumb-item active" style="color:#ffffff;">{{ __('message.complaints') ?? 'Complaints' }}</li>
            </ul>
        </div>
    </div>
</div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @include('layouts.msg')

    <div class="row clearfix">
        <div class="col-lg-12">
            <div class="card">
                <div class="header" style="display: flex; justify-content: space-between; align-items: center;">
                    <h2>
                        <div class="header-icon"><i class="zmdi zmdi-info-outline"></i></div>
                        <div>
                            <strong>{{ __('message.complaints') }}</strong>
                            <small>{{ __('message.track_manage_complaints') ?? 'Track and manage your feedback' }}</small>
                        </div>
                    </h2>
                    
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-primary btn-sm" style="border-radius: 6px;" data-toggle="modal" data-target="#newComplaintModal" id="submitComplaintBtn">
                            <i class="zmdi zmdi-plus"></i> {{ __('message.submit_complaint') }}
                        </button>

                    </div>
                </div>

                <div class="body pb-2">
                    <form action="{{ route('driver.complaints.index') }}" method="GET" id="filterForm">
                        <div class="row">
                            <div class="col-md-3">
                                <label class="font-weight-bold small text-muted">{{ __('message.case_status') }}</label>
                                <select name="status" class="form-control form-control-sm">
                                    <option value="">{{ __('message.all_status') }}</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('message.pending') }}</option>
                                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>{{ __('message.in_progress') }}</option>
                                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>{{ __('message.resolved') }}</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="font-weight-bold small text-muted">{{ __('message.priority') }}</label>
                                <select name="priority" class="form-control form-control-sm">
                                    <option value="">{{ __('message.all_priorities') }}</option>
                                    <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>{{ __('message.high') }}</option>
                                    <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>{{ __('message.medium') }}</option>
                                    <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>{{ __('message.low') }}</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="font-weight-bold small text-muted">{{ __('message.date') }}</label>
                                <input type="date" name="date" value="{{ request('date') }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-3">
                                <label class="font-weight-bold small text-muted">{{ __('message.search_keyword') }}</label>
                                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="{{ __('message.subject_details') }}">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary btn-sm btn-block" style="border-radius: 6px;">
                                    <i class="fas fa-search"></i> {{ __('message.filter') }}
                                </button>
                                @if(request()->hasAny(['status', 'priority', 'date', 'search']))
                                    <a href="{{ route('driver.complaints.index') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;" title="Clear Filters">
                                        <i class="fas fa-redo"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>

                <div class="body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover js-exportable">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">#</th>
                                    <th style="width: 15%;">{{ __('message.date') }}</th>
                                    <th style="width: 40%;">{{ __('message.subject_context') }}</th>
                                    <th style="width: 10%;">{{ __('message.priority') }}</th>
                                    <th style="width: 15%;">{{ __('message.status') }}</th>
                                    <th style="width: 15%;">{{ __('message.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($complaints as $complaint)
                                <tr>
                                    <td><strong>{{ $complaint->id }}</strong></td>
                                    <td>
                                        <strong>{{ $complaint->created_at->format('d M Y') }}</strong><br>
                                        <small class="text-muted">{{ $complaint->created_at->format('h:i A') }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ Str::limit($complaint->subject, 50) }}</strong><br>
                                        <small class="text-muted">{{ Str::limit($complaint->message, 80) }}</small>
                                    </td>
                                    <td>
                                        @if($complaint->priority == 'high')
                                            <span class="status-pill-admin spa-danger"><i class="zmdi zmdi-alert-circle"></i> {{ __('message.high') }}</span>
                                        @elseif($complaint->priority == 'medium')
                                            <span class="status-pill-admin spa-warning"><i class="zmdi zmdi-alert-polygon"></i> {{ __('message.medium') }}</span>
                                        @else
                                            <span class="status-pill-admin spa-info" style="background: #ecfdf5 !important; color: #10b981 !important; border-color: #d1fae5 !important;"><i class="zmdi zmdi-info"></i> {{ __('message.low') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($complaint->status == 'pending')
                                            <span class="status-pill-admin spa-pending"><i class="zmdi zmdi-time"></i> {{ __('message.pending') }}</span>
                                        @elseif($complaint->status == 'in_progress')
                                            <span class="status-pill-admin spa-info"><i class="zmdi zmdi-spinner"></i> {{ __('message.in_progress') }}</span>
                                        @else
                                            <span class="status-pill-admin spa-approved"><i class="zmdi zmdi-check-circle"></i> {{ __('message.resolved') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gx-2 align-items-center">
                                            <a href="{{ route('driver.complaints.show', $complaint->id) }}" class="btn-action-admin btn-admin-info mr-1" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <form action="{{ route('driver.complaints.destroy', $complaint->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this complaint?');" style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-admin btn-admin-danger" title="Delete">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="zmdi zmdi-inbox text-muted mb-3" style="font-size: 64px; opacity: 0.2;"></i>
                                        <h6 class="text-muted">{{ __('message.no_records') }}</h6>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($complaints->hasPages())
                    <div class="d-flex justify-content-center mt-3">
                        {{ $complaints->appends(request()->query())->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- New Complaint Modal --}}
<div class="modal fade" id="newComplaintModal" tabindex="-1" role="dialog" style="z-index: 1050;">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 15px; border: none; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: #fff; padding: 25px;">
                <h5 class="modal-title font-weight-bold"><i class="zmdi zmdi-comment-alert mr-2" style="color: #facc15;"></i> {{ strtoupper(__('message.submit_complaint')) }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('driver.complaints.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger" style="border-radius: 12px;">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="font-weight-bold text-uppercase" style="font-size: 11px;">{{ __('message.subject') }}</label>
                                <input type="text" name="subject" class="form-control" placeholder="{{ __('message.enter_subject') }}" required value="{{ old('subject') }}" style="border-radius: 10px; height: 50px;">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="font-weight-bold text-uppercase" style="font-size: 11px;">{{ __('message.priority') }}</label>
                                <select name="priority" class="form-control" style="border-radius: 10px; height: 50px;">
                                    <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>{{ __('message.low') }}</option>
                                    <option value="medium" {{ old('priority') == 'medium' || !old('priority') ? 'selected' : '' }}>{{ __('message.medium') }}</option>
                                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>{{ __('message.high') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold text-uppercase" style="font-size: 11px;">{{ __('message.message') }}</label>
                        <textarea name="message" class="form-control" rows="6" placeholder="{{ __('message.describe_complaint') }}" required style="border-radius: 12px; resize: none;">{{ old('message') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light">
                    <button type="button" class="btn btn-secondary btn-round" data-dismiss="modal">{{ __('message.cancel') }}</button>
                    <button type="submit" class="btn btn-primary btn-round" style="background: #facc15; color: #0f172a; border: none;">
                        <i class="zmdi zmdi-mail-send"></i> {{ __('message.submit') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script>
    let formTimeout = null;

    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        if(filterForm) {
            const inputs = filterForm.querySelectorAll('input:not([type="hidden"]), select');
            inputs.forEach(input => {
                if(input.type === 'text' || input.type === 'date') {
                    input.addEventListener('input', function() {
                         clearTimeout(formTimeout);
                         formTimeout = setTimeout(() => {
                             filterForm.submit();
                         }, 700);
                    });
                } else {
                    input.addEventListener('change', function() {
                        filterForm.submit();
                    });
                }
            });
        }
    });

    $(document).ready(function() {
        // Auto-open modal if there are validation errors
        @if($errors->any())
            $('#newComplaintModal').modal('show');
        @endif
    });
</script>
@endsection
