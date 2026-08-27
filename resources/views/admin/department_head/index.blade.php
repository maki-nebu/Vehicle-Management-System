@extends('layouts.admin')

@section('title', 'Department Heads')

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-accounts"></i></div>
                            <div>
                                <strong>{{ __('message.department_head') }}</strong> List
                                <small>Manage administrative leaders and assistants for each department</small>
                            </div>
                        </h2>
                    </div>
                    <!-- Column-Specific Filters -->
                    <div class="body pb-2">
                        <form method="GET" action="{{ route('admin.department_head.index') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">NAME</label>
                                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Filter by name..." value="{{ request('name') }}">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">DEPARTMENT</label>
                                    <input type="text" name="department" class="form-control form-control-sm" placeholder="Filter by department..." value="{{ request('department') }}">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">EMAIL</label>
                                    <input type="text" name="email" class="form-control form-control-sm" placeholder="Filter by email..." value="{{ request('email') }}">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">PHONE</label>
                                    <input type="text" name="phone" class="form-control form-control-sm" placeholder="Filter by phone..." value="{{ request('phone') }}">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">START DATE</label>
                                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">END DATE</label>
                                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
                                </div>
                                <div class="col-md-3 mb-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm btn-block" style="border-radius: 6px;"><i class="fas fa-search"></i> FILTER</button>
                                    @if(request()->hasAny(['name', 'email', 'department', 'phone', 'start_date', 'end_date']))
                                        <a href="{{ route('admin.department_head.index') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;" title="Clear Filters"><i class="fas fa-redo"></i></a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                            </div>
                        @endif
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-exportable">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">#</th>
                                        <th style="width: 10%;">Photo</th>
                                        <th style="width: 15%;">Name</th>
                                        <th style="width: 15%;">Department</th>
                                        <th style="width: 15%;">Email</th>
                                        <th style="width: 12%;">Phone</th>
                                        <th style="width: 13%;">Gender</th>
                                        <th style="width: 15%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($heads as $index => $head)
                                    <tr>
                                        <td>{{ $loop->iteration + ($heads->currentPage() - 1) * $heads->perPage() }}</td>
                                        <td>
                                            <div style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; background: #e9ecef; display: flex; align-items: center; justify-content: center;">
                                                @if($head->profile_photo)
                                                    <img src="{{ asset('storage/' . $head->profile_photo) }}" alt="{{ $head->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                @else
                                                    <span style="font-weight: bold; color: #6c757d; font-size: 18px;">{{ strtoupper(substr($head->name, 0, 1)) }}</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ $head->name }}</td>
                                        <td>{{ $head->department ?? '-' }}</td>
                                        <td>{{ $head->email }}</td>
                                        <td>
                                            @if($head->phone_numbers && count($head->phone_numbers) > 0)
                                                {{ $head->phone_numbers[0] }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $head->gender }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                                                <!-- View Button -->
                                                <button type="button" class="btn-action-admin btn-admin-view view-head-btn" 
                                                    data-toggle="modal" data-target="#viewModal"
                                                    data-name="{{ $head->name }}"
                                                    data-email="{{ $head->email }}"
                                                    data-gender="{{ $head->gender }}"
                                                    data-department="{{ $head->department }}"
                                                    data-phones='@json($head->phone_numbers)'
                                                    data-joined="{{ $head->created_at->format('d M Y') }}"
                                                    data-photo="{{ $head->profile_photo ? asset('storage/' . $head->profile_photo) : '' }}"
                                                    title="View">
                                                    <i class="fas fa-eye"></i>
                                                </button>

                                                <!-- Edit Button -->
                                                <a href="{{ route('admin.department_head.edit', $head->id) }}" class="btn-action-admin btn-admin-edit" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <!-- Delete Button -->
                                                <button type="button" class="btn-action-admin btn-admin-danger" title="Delete" onclick="if(confirm('Are you sure you want to delete this department head?')) { document.getElementById('delete-form-{{ $head->id }}').submit(); }">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                                <form id="delete-form-{{ $head->id }}" action="{{ route('admin.department_head.destroy', $head->id) }}" method="POST" style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $heads->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View Modal -->
    <div class="modal fade" id="viewModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document" style="max-width: 900px;">
            <div class="modal-content" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.3);">
                <div style="background: white; padding: 0;">
                    <div style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); padding: 30px; border-bottom: 5px solid #f1c40f;">
                         <button type="button" class="btn btn-secondary" data-dismiss="modal" style="background-color: #95a5a6; border: none; padding: 8px 25px; font-weight: 600;">
                            <i class="zmdi zmdi-close mr-1"></i>
                        </button>
                        <div class="text-center">
                            <h2 style="color: #f1c40f; margin: 0; font-weight: bold; text-transform: uppercase; letter-spacing: 2px;">
                                <i class="zmdi zmdi-accounts mr-2"></i>Department Head Information
                            </h2>
                            <p style="color: #ecf0f1; margin-top: 5px; font-size: 14px;">Official Personnel Record</p>
                        </div>
                    </div>

                    <div style="padding: 40px; background: #ffffff;">
                        <div class="row mb-4">
                            <div class="col-md-3 text-center">
                                <div style="border: 3px solid #f1c40f; padding: 5px; background: white; display: inline-block; width: 160px; height: 160px; overflow: hidden;">
                                    <img id="modal-photo" src="" alt="Profile" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                                    <div id="modal-photo-placeholder" class="d-flex align-items-center justify-content-center" style="width: 100%; height: 100%; background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); color: #f1c40f; font-size: 4rem; display: none; font-weight: bold;">
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <small style="color: #7f8c8d; font-style: italic;">Official Photo</small>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div style="border-left: 4px solid #f1c40f; padding-left: 20px; margin-bottom: 25px;">
                                    <h3 id="modal-name-header" style="color: #1a1a2e; margin: 0; font-weight: bold; font-size: 28px;"></h3>
                                    <p style="margin: 5px 0 0 0;">
                                        <span style="background: #f1c40f; color: #1a1a2e; padding: 5px 15px; font-weight: bold; border-radius: 3px; font-size: 14px;" id="modal-department-header"></span>
                                    </p>
                                </div>

                                <table style="width: 100%; border-collapse: collapse; font-size: 15px;">
                                    <tr style="border-bottom: 1px solid #ecf0f1;">
                                        <td style="padding: 12px 0; width: 35%; color: #7f8c8d; font-weight: 600;">
                                            <i class="zmdi zmdi-male-female" style="color: #f1c40f; margin-right: 8px;"></i>Gender
                                        </td>
                                        <td id="modal-gender" style="padding: 12px 0; color: #2c3e50; font-weight: 500;"></td>
                                    </tr>
                                    <tr style="border-bottom: 1px solid #ecf0f1;">
                                        <td style="padding: 12px 0; color: #7f8c8d; font-weight: 600;">
                                            <i class="zmdi zmdi-email" style="color: #f1c40f; margin-right: 8px;"></i>Email Address
                                        </td>
                                        <td id="modal-email" style="padding: 12px 0; color: #2c3e50; font-weight: 500;"></td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 12px 0; color: #7f8c8d; font-weight: 600;">
                                            <i class="zmdi zmdi-calendar" style="color: #f1c40f; margin-right: 8px;"></i>Date Joined
                                        </td>
                                        <td id="modal-joined" style="padding: 12px 0; color: #2c3e50; font-weight: 500;"></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div style="border-top: 2px solid #f1c40f; padding-top: 25px; margin-top: 25px;">
                            <h5 style="color: #1a1a2e; font-weight: bold; margin-bottom: 20px; font-size: 18px;">
                                <i class="zmdi zmdi-phone" style="color: #f1c40f; margin-right: 10px;"></i>Contact Information
                            </h5>
                            <div style="background: #f8f9fa; padding: 20px; border-left: 4px solid #f1c40f;">
                                <p style="margin: 0 0 10px 0; color: #7f8c8d; font-weight: 600; font-size: 13px;">REGISTERED PHONE NUMBERS</p>
                                <ul id="modal-phones" style="list-style: none; padding: 0; margin: 0;"></ul>
                            </div>
                        </div>

                        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px dashed #bdc3c7; text-align: center;">
                            <p style="color: #95a5a6; font-size: 12px; margin: 0; font-style: italic;">
                                Generated on <span id="modal-generated-date"></span>
                            </p>
                        </div>
                    </div>

                    <div style="background: #ecf0f1; padding: 15px 40px; border-top: 1px solid #bdc3c7; text-align: right;">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" style="background-color: #95a5a6; border: none; padding: 8px 25px; font-weight: 600;">
                            <i class="zmdi zmdi-close mr-1"></i>Close
                        </button>
                        @include('admin.partials._modal_export', ['title' => 'Department_Head_Information'])
                    </div>
                </div>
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
            const inputs = filterForm.querySelectorAll('input, select');
            inputs.forEach(input => {
                if(input.type === 'text') {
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
// Script removed

        $(document).on('click', '.view-head-btn', function() {
            var button = $(this);
            var name = button.data('name');
            var email = button.data('email');
            var gender = button.data('gender');
            var department = button.data('department');
            var phones = button.data('phones');
            var joined = button.data('joined');
            var photo = button.data('photo');

            $('#modal-name-header').text(name);
            $('#modal-department-header').text(department || 'Department Head');
            $('#modal-email').text(email);
            $('#modal-gender').text(gender || '-');
            $('#modal-joined').text(joined);

            var today = new Date();
            var dateStr = today.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' });
            $('#modal-generated-date').text(dateStr);

            var phonesList = $('#modal-phones');
            phonesList.empty();
            if (phones && phones.length > 0) {
                if (typeof phones === 'string') { try { phones = JSON.parse(phones); } catch(e) {} }
                if (Array.isArray(phones)) {
                    phones.forEach(function(phone) {
                        phonesList.append('<li style="padding: 8px 0; border-bottom: 1px solid #e0e0e0; color: #2c3e50; font-weight: 500;"><i class="zmdi zmdi-phone" style="color: #f1c40f; margin-right: 10px;"></i>' + phone + '</li>');
                    });
                } else {
                    phonesList.append('<li style="padding: 8px 0; color: #2c3e50; font-weight: 500;"><i class="zmdi zmdi-phone" style="color: #f1c40f; margin-right: 10px;"></i>' + phones + '</li>');
                }
            } else {
                phonesList.append('<li style="padding: 8px 0; color: #95a5a6; font-style: italic;">No phone numbers registered</li>');
            }

            if (photo) {
                $('#modal-photo').attr('src', photo).show();
                $('#modal-photo-placeholder').hide();
            } else {
                $('#modal-photo').hide();
                $('#modal-photo-placeholder').text(name.charAt(0).toUpperCase()).show();
            }
        });
    });
</script>
@endsection
