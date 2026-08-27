@extends('layouts.fuel_actor')

@section('title', 'My Complaints')

@section('css')
<style>
    .header-icon {
        width: 45px; height: 45px;
        background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        margin-right: 15px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.2);
    }
    .header-icon i { font-size: 24px; color: #facc15; }

    .compact-stat-box {
        padding: 12px 15px; border-radius: 12px; color: #fff;
        display: flex; align-items: center; gap: 12px;
        transition: transform 0.2s; box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        height: 75px; border: none;
    }
    .compact-stat-box:hover { transform: translateY(-3px); }
    .compact-stat-box .icon { font-size: 26px; opacity: 0.9; }
    .compact-stat-box .content .number { font-size: 22px; font-weight: 800; line-height: 1; }
    .compact-stat-box .content .label { font-size: 10px; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase; }

    .bg-premium-dark { background: linear-gradient(135deg, #0f172a, #1e293b); }
    .bg-premium-amber { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .bg-premium-green { background: linear-gradient(135deg, #10b981, #059669); }

    .table-custom thead th {
        background: #0f172a !important; color: #facc15 !important;
        text-transform: uppercase; font-size: 11px; letter-spacing: 1px;
        border: none !important; padding: 15px !important;
    }

    .badge-premium {
        padding: 4px 10px; border-radius: 12px; font-weight: 700; font-size: 10px;
        text-transform: uppercase; display: inline-flex; align-items: center; gap: 5px;
    }
    .badge-status-pending { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
    .badge-status-resolved { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
    .btn-premium {
        background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
        color: #fff !important; border: none; box-shadow: 0 4px 15px rgba(15,23,42,0.2);
        transition: all 0.3s;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a;">{{ __('message.complaints') }}</h2>
            <p class="text-muted small">Report issues or provide feedback to management</p>
        </div>
        <div class="col-md-6 text-md-right">
            <button class="btn btn-premium btn-round px-4" data-toggle="modal" data-target="#newComplaintModal">
                <i class="zmdi zmdi-plus"></i> {{ __('message.submit_complaint') }}
            </button>
        </div>
    </div>



    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px;">
            <i class="zmdi zmdi-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-weight-bold">My Complaints History</h5>
            <div class="dropdown">
                <button class="btn btn-outline-dark btn-sm dropdown-toggle btn-round px-3" type="button" data-toggle="dropdown">
                    <i class="zmdi zmdi-download mr-1"></i> {{ __('message.export') }}
                </button>
                <div class="dropdown-menu dropdown-menu-right shadow border-0" style="border-radius: 12px;">
                    <a class="dropdown-item" href="{{ route('fuel.complaints.export_list', ['type' => 'pdf']) }}">
                        <i class="zmdi zmdi-collection-pdf mr-2 text-danger"></i> PDF Document
                    </a>
                    <a class="dropdown-item" href="{{ route('fuel.complaints.export_list', ['type' => 'excel']) }}">
                        <i class="zmdi zmdi-file-text mr-2 text-success"></i> Excel SpreadSheet
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('fuel.complaints.export_list', ['type' => 'html']) }}" target="_blank">
                        <i class="zmdi zmdi-code mr-2 text-info"></i> HTML View
                    </a>
                    <a class="dropdown-item" href="{{ route('fuel.complaints.export_list', ['type' => 'print']) }}" target="_blank">
                        <i class="zmdi zmdi-print mr-2 text-dark"></i> Print Directly
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-custom mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($complaints as $complaint)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ Str::limit($complaint->subject, 50) }}</div>
                                <small class="text-muted">{{ Str::limit($complaint->message, 80) }}</small>
                            </td>
                            <td>
                                @if($complaint->status == 'pending')
                                    <span class="badge-premium badge-status-pending">Pending</span>
                                @else
                                    <span class="badge-premium badge-status-resolved">Resolved</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ $complaint->priority == 'high' ? 'danger' : ($complaint->priority == 'medium' ? 'warning' : 'success') }}">
                                    {{ ucfirst($complaint->priority) }}
                                </span>
                            </td>
                            <td>{{ $complaint->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('fuel.complaints.show', $complaint->id) }}" class="btn btn-sm btn-outline-info btn-round">
                                    <i class="zmdi zmdi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">No complaints submitted yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4">
                {{ $complaints->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="newComplaintModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header" style="background: #0f172a; color: #fff;">
                <h5 class="modal-title">Submit New Complaint</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('fuel.complaints.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label>Subject</label>
                        <input type="text" name="subject" class="form-control" required placeholder="What is this about?">
                    </div>
                    <div class="form-group mb-3">
                        <label>Priority</label>
                        <select name="priority" class="form-control" required>
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" class="form-control" rows="5" required placeholder="Describe your issue..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-premium btn-round px-4">Submit Complaint</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
