@extends('layouts.employee')

@section('title', __('message.create_complaint'))

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>{{ __('message.create_complaint') }}</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('employee.complaints.index') }}">{{ __('message.complaints') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.create_complaint') }}</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @include('layouts.msg')

        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2><strong>{{ __('message.create') }}</strong> {{ __('message.new_complaint') ?? 'New Complaint' }}</h2>
                    </div>
                    <div class="body">
                        <form action="{{ route('employee.complaints.store') }}" method="POST">
                            @csrf
                            
                            <div class="form-group">
                                <label>{{ __('message.subject') }} *</label>
                                <input type="text" name="subject" class="form-control" required placeholder="{{ __('message.subject') }}">
                            </div>

                            <div class="form-group">
                                <label>{{ __('message.priority') }} *</label>
                                <select name="priority" class="form-control" required>
                                    <option value="low">{{ __('message.low') }}</option>
                                    <option value="medium" selected>{{ __('message.medium') }}</option>
                                    <option value="high">{{ __('message.high') }}</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>{{ __('message.message_body') }} *</label>
                                <textarea name="message" class="form-control" rows="5" required placeholder="{{ __('message.message_body') }}..."></textarea>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary btn-round">
                                    <i class="zmdi zmdi-check"></i> {{ __('message.submit') }}
                                </button>
                                <a href="{{ route('employee.complaints.index') }}" class="btn btn-default btn-round btn-simple">{{ __('message.cancel') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
<style>
    /* Card Header */
    .card .header {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        padding: 20px !important;
        border-radius: 0.55rem 0.55rem 0 0;
        margin-bottom: 0 !important;
    }
    .card .header h2 strong, .card .header h2 {
        color: #fff !important;
    }
    .card .body { padding: 30px; }
    
    .form-group label { font-weight: 600; color: #333; margin-bottom: 8px; }
    .form-control { border-radius: 8px; border: 1px solid #ddd; padding: 10px 15px; }
    .form-control:focus { border-color: #4facfe; box-shadow: 0 0 0 0.2rem rgba(79, 172, 254, 0.25); }
    
    .btn-primary { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border: none; padding: 10px 25px; }
    .btn-primary:hover { background: linear-gradient(135deg, #3a9bef 0%, #00d9ef 100%); transform: translateY(-2px); }
</style>
@endsection
