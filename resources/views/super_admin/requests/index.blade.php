@extends('layouts.super')

@section('title', __('message.company_requests'))

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>{{ __('message.company_requests') }}</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('super_admin.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.company_requests') }}</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 d-flex align-items-center justify-content-md-end mt-3 mt-md-0">
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @if(session('success'))
        <div class="alert alert-success animated-alert">{{ session('success') }}</div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger animated-alert">{{ session('error') }}</div>
        @endif

        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card requests-card">
                    <div class="header">
                        <h2><strong>{{ __('message.all_bureau_registration') }}</strong> {{ __('message.requests') }}</h2>
                        <small class="text-muted">{{ __('message.manage_bureau_requests') }}</small>
                    </div>
                    <div class="body">
                        <div class="table-responsive">
                            <table class="table table-hover table-modern js-exportable">
                                <thead>
                                    <tr>
                                        <th>{{ __('message.company_name') }}</th>
                                        <th>{{ __('message.admin_name') }}</th>
                                        <th>{{ __('message.email') }}</th>
                                        <th>Auth Document</th>
                                        <th>{{ __('message.status') }}</th>
                                        <th>{{ __('message.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($requests as $req)
                                    <tr>
                                        <td>
                                            <span class="company-name fw-bold">{{ $req->company_name }}</span>
                                        </td>
                                        <td>{{ $req->admin_name }}</td>
                                        <td>{{ $req->company_email }}</td>
                                        <td>
                                            @if($req->auth_document)
                                                @php
                                                    $extension = strtolower(pathinfo($req->auth_document, PATHINFO_EXTENSION));
                                                @endphp

                                                @if($extension == 'pdf')
                                                    <a href="{{ route('request.view_doc', $req->auth_document) }}" target="_blank" class="btn btn-sm btn-icon" style="background-color: #fee2e2; color: #ef4444; border: 1px solid #fecaca; border-radius: 6px;" title="View PDF">
                                                        <i class="fas fa-file-pdf"></i> PDF
                                                    </a>
                                                @else
                                                    <img src="{{ route('request.view_doc', $req->auth_document) }}" alt="Auth Photo" class="auth-photo-thumb" onclick="openImageModal(this.src)">
                                                @endif
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($req->status === 'Approved')
                                                <span class="status-pill status-approved">Approved</span>
                                            @elseif($req->status === 'Rejected')
                                                <span class="status-pill status-rejected">Rejected</span>
                                            @elseif($req->status === 'Completed')
                                                <span class="status-pill status-completed">Completed</span>
                                            @else
                                                <span class="status-pill status-pending">Pending</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center" style="gap: 5px;">
                                                <a href="{{ route('super_admin.requests.show', $req->id) }}" class="btn btn-sm btn-icon" style="background-color: #e0f2fe; color: #0ea5e9; border: none; border-radius: 6px;" title="{{ __('message.details') }}">
                                                    <i class="zmdi zmdi-eye"></i>
                                                </a>

                                                
                                                @if($req->status === 'Pending')
                                                    <a href="#" class="btn btn-sm btn-icon" style="background-color: #dcfce7; color: #16a34a; border: none; border-radius: 6px;" onclick="event.preventDefault(); document.getElementById('approve-form-{{ $req->id }}').submit();" title="Accept">
                                                        <i class="zmdi zmdi-check"></i>
                                                    </a>
                                                    <form id="approve-form-{{ $req->id }}" action="{{ route('super_admin.requests.approve', $req->id) }}" method="POST" style="display: none;">
                                                        @csrf
                                                    </form>

                                                    <button type="button" class="btn btn-sm btn-icon" style="background-color: #fee2e2; color: #ef4444; border: none; border-radius: 6px;" onclick="handleReject({{ $req->id }}, '{{ addslashes($req->company_name) }}')" title="Reject">
                                                        <i class="zmdi zmdi-close"></i>
                                                    </button>
                                                @elseif($req->status === 'Approved')
                                                    {{-- Mark Complete button removed as requested --}}
                                                @elseif($req->status === 'Completed')
                                                    <span class="badge badge-success ml-1"><i class="zmdi zmdi-check"></i> Done</span>
                                                @endif

                                                <form action="{{ route('super_admin.requests.destroy', $req->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('message.delete_confirm') }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-icon" style="background-color: #fee2e2; color: #ef4444; border: none; border-radius: 6px;" title="{{ __('message.delete') }}">
                                                        <i class="zmdi zmdi-delete"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center empty-state-row">
                                            <div class="empty-state">
                                                <div class="empty-icon"><i class="zmdi zmdi-inbox"></i></div>
                                                <h4>No requests found</h4>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 d-flex justify-content-center">
                            {{ $requests->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Image Modal -->
    <div id="imageModal" class="image-modal" onclick="closeImageModal()">
        <span class="image-modal-close">&times;</span>
        <img class="image-modal-content" id="modalImage">
    </div>

<style>
/* Keyframe Animations */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes slideInLeft {
    from { opacity: 0; transform: translateX(-20px); }
    to { opacity: 1; translateX(0); }
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

@keyframes slideDown {
    from { opacity: 0; transform: translateY(-30px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeOut {
    from { opacity: 1; }
    to { opacity: 0; }
}

/* Animated Alert */
.animated-alert {
    animation: slideDown 0.5s ease-out, fadeOut 0.5s ease-out 4.5s forwards;
    border-radius: 8px;
    border-left: 4px solid #15803d;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    font-weight: 600;
}

/* Page Styles */
.requests-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    background: #fff;
    overflow: hidden;
    border-top: 4px solid #facc15;
    animation: fadeInUp 0.6s ease-out;
}

.requests-card .header {
    padding: 20px 30px;
    border-bottom: 1px solid #e2e8f0;
}

.requests-card .header h2 {
    color: #0f172a;
    font-size: 18px;
    font-weight: 700;
    margin: 0;
    text-transform: uppercase;
}

.requests-card .header h2 strong { color: #facc15; }

/* Table Styles */
.table-modern thead th {
    background: #1e293b;
    color: #fff;
    border: none;
    font-weight: 700;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: 16px 25px;
}

.table-modern tbody td {
    padding: 18px 25px;
    vertical-align: middle;
    border-top: 1px solid #f1f5f9;
}

/* Status Pills */
.status-pill {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
}

.status-approved { background: #dcfce7; color: #15803d; }
.status-rejected { background: #fee2e2; color: #b91c1c; }
.status-pending { background: #fefce8; color: #b45309; border: 1px solid #facc15; }
.status-completed { background: #dbeafe; color: #1e40af; }

/* Image Modal */
.image-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0; top: 0; width: 100%; height: 100%;
    background-color: rgba(0,0,0,0.9);
}

.image-modal-content {
    margin: auto;
    display: block;
    max-width: 90%;
    max-height: 90%;
    position: absolute;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
}

.image-modal-close {
    position: absolute;
    top: 15px; right: 35px;
    color: #fff; font-size: 40px; cursor: pointer;
}

.premium-textarea:focus {
    border-color: #ef4444 !important;
    box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1) !important;
    outline: none !important;
}

.auth-photo-thumb {
    width: 40px; height: 40px;
    border-radius: 6px; object-fit: cover;
    cursor: pointer; border: 1px solid #e2e8f0;
}
</style>
@endsection

@section('javascript')
<script>
function openImageModal(imageSrc) {
    document.getElementById('imageModal').style.display = 'block';
    document.getElementById('modalImage').src = imageSrc;
}

function closeImageModal() {
    document.getElementById('imageModal').style.display = 'none';
}

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') closeImageModal();
});

function handleReject(requestId, companyName) {
    var form = document.getElementById('rejectForm');
    var url = "{{ route('super_admin.requests.reject', ':id') }}";
    url = url.replace(':id', requestId);
    form.action = url;
    
    document.getElementById('reject-company-name').textContent = companyName;
    $('#rejectModal').modal('show');
    
    // Nuclear focus force
    setTimeout(function() {
        var ta = document.getElementById('rejection_text_area');
        if(ta) {
            ta.focus();
            ta.click();
            // Some themes need this
            $(ta).focus();
        }
    }, 600);
}

// Ensure backdrop doesn't block interactions
$(document).on('shown.bs.modal', '#rejectModal', function () {
    $(this).find('textarea').focus();
    // Fix for potential theme backdrop issue
    $('.modal-backdrop').css('z-index', 99998);
});
</script>
<script src="/Smart/Admin/assets/bundles/libscripts.bundle.js"></script>
<script src="/Smart/Admin/assets/bundles/vendorscripts.bundle.js"></script>
<script src="/Smart/Admin/assets/bundles/mainscripts.bundle.js"></script>
@endsection

    <!-- Reject Modal -->
    <div class="modal" id="rejectModal" role="dialog" aria-hidden="true" style="z-index: 99999;">
        <div class="modal-dialog modal-dialog-centered" role="document" style="z-index: 100000;">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px; overflow: hidden; background: #fff;">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title font-weight-bold">Reject Bureau Request</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="rejectForm" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <p class="mb-4 text-muted">Are you sure you want to reject this request from <strong id="reject-company-name" class="text-dark"></strong>?</p>
                        <div class="form-group mb-0">
                            <label class="font-weight-bold text-dark small mb-2 text-uppercase" style="letter-spacing: 1px;">Rejection Reason <span class="text-danger">*</span></label>
                            <textarea id="rejection_text_area" name="rejection_reason" class="form-control premium-textarea" rows="4" required placeholder="Enter reason for rejection..." style="border-radius: 10px; border: 2px solid #cbd5e1; padding: 12px; font-size: 14px; background-color: #fff !important; color: #000 !important; cursor: text !important;"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light p-3">
                        <button type="button" class="btn btn-secondary px-4 font-weight-bold" data-dismiss="modal" style="border-radius: 8px;">CANCEL</button>
                        <button type="submit" class="btn btn-danger px-4 font-weight-bold" style="border-radius: 8px;">CONFIRM REJECTION</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
