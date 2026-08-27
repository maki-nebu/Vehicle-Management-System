@extends('layouts.department_head')

@section('title', 'Manage Staff')

@section('content')

    <div class="block-header">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">{{ __('message.manage_staff') ?? 'Manage Staff' }}</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('department.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.staff') }}</li>
                </ul>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="d-flex align-items-center justify-content-end gap-3">
                    <a href="{{ route('department.staff.create') }}" class="btn btn-premium btn-round" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #facc15; border: none; box-shadow: 0 4px 15px rgba(15, 23, 42, 0.3); height: 45px; display: flex; align-items: center; gap: 8px;">
                        <i class="zmdi zmdi-account-add"></i> {{ __('message.add_new_staff') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @include('layouts.msg')
        
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-accounts-list"></i></div>
                            <div>
                                <strong>Staff</strong> Management
                                <small>Manage your department assistants and their roles</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <div class="table-responsive">
                            <table class="table table-hover table-custom spacing5">
                                <thead>
                                    <tr>
                                        <th>{{ __('message.name') }}</th>
                                        <th>{{ __('message.email') }}</th>
                                        <th>{{ __('message.role') }}</th>
                                        <th>{{ __('message.joined_date') }}</th>
                                        <th>{{ __('message.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($staff as $member)
                                    <tr>
                                        <td>
                                            <p class="mb-0 font-weight-bold text-dark">{{ $member->name }}</p>
                                        </td>
                                        <td><span class="text-muted">{{ $member->email }}</span></td>
                                        <td>
                                            @foreach($member->roles as $role)
                                                <span class="badge-premium badge-info">{{ $role->name }}</span>
                                            @endforeach
                                            @if($member->roles->isEmpty())
                                                <span class="badge-warning px-2 py-1 rounded small">No Role</span>
                                            @endif
                                        </td>
                                        <td>{{ $member->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-1" style="gap: 4px;">
                                                <button type="button" class="btn btn-action btn-view-staff" 
                                                        data-name="{{ $member->name }}"
                                                        data-email="{{ $member->email }}"
                                                        data-role="{{ $member->roles->pluck('name')->implode(', ') }}"
                                                        data-joined="{{ $member->created_at->format('F d, Y') }}"
                                                        title="{{ __('message.view') }}">
                                                    <i class="zmdi zmdi-eye"></i>
                                                </button>
                                                <a href="{{ route('department.staff.edit', $member->id) }}" class="btn btn-action btn-edit-role" title="{{ __('message.edit') }}">
                                                    <i class="zmdi zmdi-edit"></i>
                                                </a>
                                                <form action="{{ route('department.staff.destroy', $member->id) }}" method="POST" class="d-inline-flex m-0 align-items-center">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-action btn-delete-role" title="{{ __('message.delete') }}" onclick="return confirm('{{ __('message.confirm_delete') }}')">
                                                        <i class="zmdi zmdi-delete"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <div class="empty-state">
                                                <i class="zmdi zmdi-accounts-outline zmdi-hc-3x mb-3"></i>
                                                <p>No assistant accounts found. Start by adding a new staff member.</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($staff->hasPages())
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $staff->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
    {{-- View Staff Modal --}}
    <div class="modal fade" id="viewStaffModal" tabindex="-1" role="dialog" aria-hidden="true" style="z-index: 10000 !important;">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0" style="border-radius: 16px;">
                <div class="modal-header bg-dark text-white p-4" style="border-radius: 16px 16px 0 0;">
                    <h5 class="modal-title font-weight-bold" style="color: #facc15 !important;">
                        <i class="zmdi zmdi-account-box mr-2"></i> {{ __('message.staff_details') }}
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <div class="avtar-pic mx-auto mb-3" style="width: 80px; height: 80px; line-height: 80px; font-size: 32px;">
                            <span id="modalStaffAvatar">A</span>
                        </div>
                        <h4 id="modalStaffName" class="font-weight-bold text-dark mb-1"></h4>
                        <span id="modalStaffRole" class="badge badge-premium badge-info"></span>
                    </div>
                    <div class="border-top pt-3">
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted d-block">{{ __('message.email') }}</small>
                                <p class="font-weight-bold text-dark" id="modalStaffEmail"></p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Joined Date</small>
                                <p class="font-weight-bold text-dark" id="modalStaffJoined"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3">
                    <button type="button" class="btn btn-secondary btn-round" data-dismiss="modal">{{ __('message.close') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
<style>
    /* Table Enhancements */
    .table-custom {
        border-collapse: separate;
        border-spacing: 0 10px;
    }
    .table-custom thead th {
        border: none;
        color: #64748b;
        font-weight: 800;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 1px;
        padding-bottom: 20px;
    }
    .table-custom tbody tr {
        background: #fff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        transition: all 0.3s ease;
        border-radius: 12px;
        position: relative;
        border: 1px solid #f1f5f9;
        cursor: pointer;
    }
    .table-custom tbody tr:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        background: #fff !important;
        z-index: 99;
        border-color: #facc15;
    }
    .table-custom tbody td {
        padding: 20px 15px;
        border: none;
        vertical-align: middle;
    }
    .table-custom tbody td:first-child { border-radius: 12px 0 0 12px; }
    .table-custom tbody td:last-child { border-radius: 0 12px 12px 0; }

    /* Avatar */
    .avtar-pic {
        width: 45px;
        height: 45px;
        line-height: 45px;
        border-radius: 12px;
        font-weight: 800;
        color: #facc15;
        text-align: center;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.3);
        font-size: 18px;
    }

    /* Actions */
    .btn-action {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border-radius: 8px;
        line-height: 1;
        border: none;
        outline: none;
        transition: all 0.3s;
    }

    .btn-action i {
        font-size: 18px;
        line-height: 1;
    }

    /* Colors: Blue (View), Amber (Edit), Red (Delete) */
    .btn-view-staff {
        background: #dbeafe; /* Light Blue */
        color: #1d4ed8;      /* Deep Blue */
    }

    .btn-edit-role {
        background: #fef3c7; /* Light Amber */
        color: #b45309;      /* Deep Amber */
    }

    .btn-delete-role {
        background: #fee2e2; /* Light Red */
        color: #b91c1c;      /* Deep Red */
    }

    /* Hovers - Go solid */
    .btn-view-staff:hover { background: #2563eb; color: #ffffff; transform: translateY(-2px); box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2); }
    .btn-edit-role:hover { background: #d97706; color: #ffffff; transform: translateY(-2px); box-shadow: 0 4px 6px rgba(217, 119, 6, 0.2); }
    .btn-delete-role:hover { background: #dc2626; color: #ffffff; transform: translateY(-2px); box-shadow: 0 4px 6px rgba(220, 38, 38, 0.2); }

    /* Badge Label */
    .badge-premium {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .header-icon {
        float: left;
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #facc15;
        text-align: center;
        line-height: 45px;
        border-radius: 14px;
        margin-right: 15px;
        font-size: 22px;
        box-shadow: 0 8px 15px rgba(15, 23, 42, 0.2);
    }
</style>
@endsection


@section('javascript')
<script>
$(document).ready(function() {
    // Use delegated event binding for reliability
    $(document).on('click', '.btn-view-staff', function(e) {
        e.preventDefault();
        var button = $(this);
        var name = button.data('name');
        var email = button.data('email');
        var role = button.data('role');
        var joined = button.data('joined');
        
        var modal = $('#viewStaffModal');
        modal.find('#modalStaffName').text(name);
        modal.find('#modalStaffAvatar').text(name.charAt(0).toUpperCase());
        modal.find('#modalStaffEmail').text(email);
        modal.find('#modalStaffRole').text(role || 'No Role');
        modal.find('#modalStaffJoined').text(joined);
        
        // Manually show the modal
        modal.modal('show');
    });

    // Quick Search Filter
    const filterInput = document.getElementById('page-quick-filter');
    if (filterInput) {
        filterInput.addEventListener('keyup', function() {
            const value = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('.table-custom tbody tr');
            
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.indexOf(value) > -1 ? '' : 'none';
            });
        });
    }
});
</script>
@endsection
