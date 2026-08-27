@extends('layouts.department_head')

@section('title', 'New Complaint')

@section('content')
<section class="content">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>New Complaint</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('department.dashboard') }}"><i class="zmdi zmdi-home"></i> Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('department.complaints.index') }}">Complaints</a></li>
                    <li class="breadcrumb-item active">New</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2><strong>{{ __('message.new_complaint') }}</strong></h2>
                    </div>
                    <div class="body">
                        <form action="{{ route('department.complaints.store') }}" method="POST">
                            @csrf
                            <div class="form-group mb-4">
                                <label class="form-label font-weight-bold">{{ __('message.subject') }}</label>
                                <input type="text" name="subject" class="form-control" required placeholder="{{ __('message.enter_subject') }}">
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-label font-weight-bold">{{ __('message.priority') }}</label>
                                <select name="priority" class="form-control" required>
                                    <option value="low">{{ __('message.low') }}</option>
                                    <option value="medium" selected>{{ __('message.medium') }}</option>
                                    <option value="high">{{ __('message.high') }}</option>
                                </select>
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-label font-weight-bold">{{ __('message.message') }}</label>
                                <textarea name="message" class="form-control" rows="6" required placeholder="{{ __('message.describe_complaint') }}"></textarea>
                            </div>

                            <div class="mt-5">
                                <button type="submit" class="btn btn-primary btn-round mr-2">
                                    <i class="zmdi zmdi-mail-send"></i> {{ __('message.submit') }}
                                </button>
                                <a href="{{ route('department.complaints.index') }}" class="btn btn-default btn-round btn-simple">{{ __('message.cancel') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

<style>
/* Premium Department Head Styling */
.card .header {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    padding: 20px !important;
    border-radius: 0.55rem 0.55rem 0 0;
    margin-bottom: 0 !important;
}

.card .header h2 strong, .card .header h2 {
    color: #fff !important;
    font-size: 18px;
    margin: 0;
}

.body {
    padding: 30px !important;
}

.form-control {
    border: 1px solid #e1e8ed;
    border-radius: 6px;
    padding: 10px 15px;
    transition: all 0.3s;
}

.form-control:focus {
    border-color: #4facfe;
    box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.2);
}

.btn-primary {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
    border: none !important;
    padding: 10px 25px;
    font-weight: 600;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(79, 172, 254, 0.4);
}
</style>
