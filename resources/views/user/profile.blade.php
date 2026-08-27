@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">{{ __('message.my_profile') }}</h4>
                </div>
                <div class="card-body">
                    @include('layouts.msg')

                    <form action="{{ route('user.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">{{ __('message.name') }}</label>
                            <input type="text" class="form-control" name="name" value="{{ $user->name }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('message.email') }}</label>
                            <input type="email" class="form-control" name="email" value="{{ $user->email }}" required>
                        </div>

                        <hr>
                        <h5 class="mb-3">{{ __('message.change_password_optional') }}</h5>

                        <div class="mb-3">
                            <label class="form-label">{{ __('message.new_password') }}</label>
                            <input type="password" class="form-control" name="password">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('message.confirm_password') }}</label>
                            <input type="password" class="form-control" name="password_confirmation">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">{{ __('message.update_profile') }}</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Security Question Card -->
            <div class="card shadow mt-4">
                <div class="card-header bg-secondary text-white">
                    <h4 class="mb-0">{{ __('message.security_question') }} <small class="fs-6">{{ __('message.forgot_password_usage') }}</small></h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('user.profile.security.update') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">{{ __('message.security_question') }}</label>
                            <select class="form-select" name="security_question" required>
                                <option value="">{{ __('message.select_question') }}</option>
                                <option value="What is your pet's name?" {{ $user->security_question == "What is your pet's name?" ? 'selected' : '' }}>What is your pet's name?</option>
                                <option value="What is your mother's maiden name?" {{ $user->security_question == "What is your mother's maiden name?" ? 'selected' : '' }}>What is your mother's maiden name?</option>
                                <option value="What was the name of your first school?" {{ $user->security_question == "What was the name of your first school?" ? 'selected' : '' }}>What was the name of your first school?</option>
                                <option value="What represents your favorite color?" {{ $user->security_question == "What represents your favorite color?" ? 'selected' : '' }}>What represents your favorite color?</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('message.security_answer') }}</label>
                            <input type="text" class="form-control" name="security_answer" placeholder="{{ __('message.enter_answer') }}" required>
                            <small class="text-muted">{{ __('message.answer_hashed_warning') }}</small>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-secondary">{{ __('message.update_security_question') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
