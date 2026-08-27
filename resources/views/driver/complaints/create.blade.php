@extends('layouts.driver')

@section('title', __('message.new_complaint'))

@section('content')
<section class="content" style="margin-left: 0; padding: 0;">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>{{ __('message.new_complaint') }}</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('driver.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('driver.complaints.index') }}">{{ __('message.complaints') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.new_complaint') }}</li>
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
                        <form action="{{ route('driver.complaints.store') }}" method="POST">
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
                                <button type="submit" class="btn btn-primary mr-2">
                                    <i class="zmdi zmdi-mail-send"></i> {{ __('message.submit') }}
                                </button>
                                <a href="{{ route('driver.complaints.index') }}" class="btn btn-default btn-round btn-simple">{{ __('message.cancel') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection


