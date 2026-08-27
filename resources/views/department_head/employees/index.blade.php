@extends('layouts.department_head')

@section('title', 'Manage Employees')

@section('css')
<style>
/* Premium Action Buttons */
.btn-action {
    width: 35px; height: 35px;
    display: inline-flex; align-items: center; justify-content: center;
    border-radius: 10px; font-size: 16px;
    transition: all 0.2s; border: 1px solid transparent;
    margin: 0 2px;
}
.btn-action-view { background: #eff6ff; color: #3b82f6; border-color: #dbeafe; }
.btn-action-view:hover { background: #3b82f6; color: #fff; }
.btn-action-edit { background: #fffbeb; color: #d97706; border-color: #fef3c7; }
.btn-action-edit:hover { background: #d97706; color: #fff; }
.btn-action-download { background: #e0e7ff; color: #4f46e5; border-color: #c7d2fe; }
.btn-action-download:hover { background: #4f46e5; color: #fff; }
.btn-action-delete { background: #fef2f2; color: #dc2626; border-color: #fee2e2; }
.btn-action-delete:hover { background: #dc2626; color: #fff; }

/* Avatar Styles */
.avtar-pic {
    width: 35px;
    height: 35px;
    min-width: 35px;
    border-radius: 50%;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: bold;
    color: #fff;
}

.avtar-pic img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Premium Card */
.premium-card {
    border-radius: 20px;
    border: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    overflow: hidden;
}

.premium-header {
    background: #0f172a;
    padding: 25px 30px;
    border-bottom: 1px solid #1e293b;
}

.table-custom thead th {
    background: #0f172a !important;
    color: #facc15 !important;
    text-transform: uppercase;
    font-size: 11px;
    letter-spacing: 1px;
    padding: 15px !important;
    border: none !important;
}

.table-custom tbody tr:hover {
    background: #f8fafc;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

.rounded-lg { border-radius: 15px !important; }
</style>
@endsection

@section('content')

    <div class="block-header">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">{{ __('message.manage_employees') ?? 'Manage Employees' }}</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('department.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.employees') }}</li>
                </ul>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="d-flex align-items-center justify-content-end gap-3">
                    <a href="{{ route('department.employees.create') }}" class="btn btn-primary btn-round px-4" style="background: #0f172a; border: none; font-weight: 700; height: 45px; display: flex; align-items: center; gap: 8px;">
                        <i class="zmdi zmdi-account-add"></i> {{ __('message.add_employee') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @include('layouts.msg')
        
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card premium-card">
                    <div class="premium-header">
                        <div>
                            <h5 class="mb-0 font-weight-bold" style="color: #facc15;">Employee Management</h5>
                            <small class="text-white-50">Manage employees within your department</small>
                        </div>
                    </div>
                    <div class="body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-custom mb-0">
                                <thead>
                                    <tr>
                                        <th width="50">#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Position</th>
                                        <th class="text-center" width="160">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($employees as $employee)
                                    <tr>
                                        <td><strong>{{ $employees->firstItem() + $loop->index }}</strong></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avtar-pic w35 bg-blue" data-toggle="tooltip" data-placement="top" title="{{ $employee->name }}">
                                                    @if($employee->profile_photo)
                                                        <img src="{{ asset('storage/' . $employee->profile_photo) }}" alt="" class="rounded-circle w35">
                                                    @else
                                                        <span>{{ strtoupper(substr($employee->name, 0, 1)) }}</span>
                                                    @endif
                                                </div>
                                                <div class="ml-3">
                                                    <p class="mb-0 font-weight-bold">{{ $employee->name }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $employee->email }}</td>
                                        <td>{{ $employee->position ?? 'N/A' }}</td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center">
                                                <button type="button" class="btn-action btn-action-view view-employee-btn" data-id="{{ $employee->id }}" title="{{ __('message.details') }}">
                                                    <i class="zmdi zmdi-eye"></i>
                                                </button>
                                                <a href="{{ route('department.employees.edit', $employee->id) }}" class="btn-action btn-action-edit" title="{{ __('message.edit') }}">
                                                    <i class="zmdi zmdi-edit"></i>
                                                </a>
                                                <a href="{{ route('department.employees.pdf', $employee->id) }}" class="btn-action btn-action-download" title="{{ __('message.download') ?? 'Download' }}">
                                                    <i class="zmdi zmdi-download"></i>
                                                </a>
                                                <form action="{{ route('department.employees.destroy', $employee->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action btn-action-delete" title="{{ __('message.delete') }}">
                                                        <i class="zmdi zmdi-delete"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <i class="zmdi zmdi-inbox text-muted mb-3" style="font-size: 64px; opacity: 0.1;"></i>
                                            <h6 class="text-muted">{{ __('message.no_records') }}</h6>
                                            <a href="{{ route('department.employees.create') }}" class="btn btn-sm btn-outline-primary mt-2">Add New Employee</a>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($employees->hasPages())
                        <div class="pagination-wrapper p-4 border-top">
                            {{ $employees->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Employee Detail Modals --}}
    @foreach($employees as $employee)
        <div class="modal fade" id="viewModal{{ $employee->id }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content premium-card border-0">
                    <div class="modal-header bg-dark text-white p-4">
                        <h5 class="modal-title font-weight-bold" style="color: #fff !important;"><i class="zmdi zmdi-account mr-2" style="color: #facc15;"></i> Employee Details</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="text-center mb-4">
                            @if($employee->profile_photo)
                                <img src="{{ asset('storage/' . $employee->profile_photo) }}" alt="{{ $employee->name }}" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover; border: 4px solid #f1f5f9;">
                            @else
                                <div class="avtar-pic bg-blue mx-auto" style="width: 100px; height: 100px; font-size: 36px;">
                                    <span>{{ strtoupper(substr($employee->name, 0, 1)) }}</span>
                                </div>
                            @endif
                            <h5 class="mt-3 mb-1 font-weight-bold">{{ $employee->name }}</h5>
                            <p class="text-muted small">{{ $employee->position ?? 'No Position' }}</p>
                        </div>

                        <div class="bg-light p-3 rounded-lg mb-3" style="border-left: 4px solid #facc15;">
                            <div class="row">
                                <div class="col-12 mb-2">
                                    <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 9px;">Email Address</small>
                                    <div class="text-dark">{{ $employee->email }}</div>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 9px;">Phone</small>
                                    <div>{{ $employee->phone ?? 'N/A' }}</div>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 9px;">Department</small>
                                    <div>{{ $employee->department }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-light p-3 rounded-lg mb-3">
                            <div class="row">
                                <div class="col-12">
                                    <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 9px;">Company</small>
                                    <div>{{ $employee->company_name }}</div>
                                </div>
                            </div>
                        </div>

                        @if($employee->address)
                        <div class="bg-light p-3 rounded-lg">
                            <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 9px;">Address</small>
                            <div>{{ $employee->address }}</div>
                        </div>
                        @endif
                    </div>
                    <div class="modal-footer border-0 p-3 pt-0">
                        <div class="w-100 px-3 pb-3">
                            <a href="{{ route('department.employees.pdf', $employee->id) }}" class="btn btn-primary btn-round btn-block mb-2">
                                <i class="zmdi zmdi-collection-pdf"></i> DOWNLOAD PDF REPORT
                            </a>
                            <button type="button" class="btn btn-secondary btn-round btn-block" data-dismiss="modal">{{ __('message.close') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Manual trigger for view modals
        $('.view-employee-btn').on('click', function() {
            const employeeId = $(this).data('id');
            $('#viewModal' + employeeId).modal('show');
        });

        // Ensure close buttons work properly
        $('[data-dismiss="modal"]').on('click', function() {
            $(this).closest('.modal').modal('hide');
        });

        // Ensure X button works
        $('.modal .close').on('click', function() {
            $(this).closest('.modal').modal('hide');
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
