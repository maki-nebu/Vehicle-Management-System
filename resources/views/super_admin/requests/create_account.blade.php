@extends('layouts.super')

@section('title', __('message.create_bureau_account'))

@section('breadcrumb')
    <a href="{{ route('super_admin.requests.index') }}" class="bc-home">{{ __('Company Requests') }}</a>
    <i class="fas fa-chevron-right bc-sep"></i>
    <a href="{{ route('super_admin.requests.show', $request->id) }}" class="bc-home">{{ $request->company_name }}</a>
    <i class="fas fa-chevron-right bc-sep"></i>
    <span class="bc-active">{{ __('message.create_bureau_account') }}</span>
@endsection

@push('css')
<style>
    .create-bureau-container {
        max-width: 820px;
        margin: 10px auto 30px;
    }

    .create-bureau-card {
        overflow: hidden !important;
    }

    .bureau-summary-strip {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .bureau-summary-badge {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
        border-radius: 999px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 700;
    }

    .form-label-bureau {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #334155;
        margin-bottom: 8px;
        display: block;
    }

    .input-wrap-bureau {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-icon-left {
        position: absolute;
        left: 15px;
        color: #64748b;
        font-size: 15px;
        pointer-events: none;
        z-index: 3;
    }

    .textarea-icon-left {
        position: absolute;
        left: 15px;
        top: 15px;
        color: #64748b;
        font-size: 15px;
        pointer-events: none;
        z-index: 3;
    }

    .input-bureau-control {
        width: 100%;
        padding: 12px 14px 12px 42px;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 600;
        color: #0f172a;
        background: #ffffff;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .input-bureau-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.14);
        outline: none;
    }

    .input-bureau-control[readonly] {
        background: #f1f5f9;
        color: #475569;
        cursor: not-allowed;
    }

    .password-tools-group {
        position: absolute;
        right: 8px;
        display: flex;
        gap: 6px;
        z-index: 4;
    }

    .btn-pwd-tool {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 5px 10px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .btn-pwd-tool:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .email-notice-box {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-left: 4px solid #2563eb;
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 24px;
        font-size: 13px;
        color: #1e3a8a;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-cancel-bureau {
        background: #f1f5f9 !important;
        color: #475569 !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 12px !important;
        padding: 11px 22px !important;
        font-weight: 700 !important;
        font-size: 13.5px !important;
    }

    .btn-cancel-bureau:hover {
        background: #e2e8f0 !important;
        color: #0f172a !important;
    }

    .btn-create-send-bureau {
        background: linear-gradient(135deg, #facc15 0%, #f59e0b 100%) !important;
        color: #0f172a !important;
        border: none !important;
        border-radius: 12px !important;
        padding: 11px 26px !important;
        font-weight: 800 !important;
        font-size: 13.5px !important;
        box-shadow: 0 6px 18px rgba(245, 158, 11, 0.28) !important;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-create-send-bureau:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 22px rgba(245, 158, 11, 0.38) !important;
    }
</style>
@endpush

@section('content')
<div class="container-fluid" style="padding-top: 10px;">
    <div class="create-bureau-container">
        <div class="card create-bureau-card">
            <div class="header">
                <h2>
                    <div class="header-icon"><i class="fas fa-user-shield"></i></div>
                    <div>
                        <strong>{{ __('message.create_bureau_account') }}</strong>
                        <small>Provision bureau admin credentials and deliver login details by email</small>
                    </div>
                </h2>
                <a href="{{ route('super_admin.requests.show', $request->id) }}" class="btn btn-sm btn-outline-light" style="border-radius: 10px; font-weight: 600;">
                    <i class="fas fa-arrow-left mr-1"></i> {{ __('message.back') }}
                </a>
            </div>

            <div class="body">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0 pl-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                @endif

                <div class="bureau-summary-strip">
                    <div>
                        <small class="text-muted text-uppercase font-weight-bold d-block">Approved Request</small>
                        <strong class="text-dark" style="font-size: 16px;">{{ $request->company_name }}</strong>
                    </div>
                    <span class="bureau-summary-badge">
                        <i class="fas fa-check-circle mr-1"></i> {{ $request->status }}
                    </span>
                </div>

                <form method="POST" action="{{ route('super_admin.requests.storeAccount', ['id' => $request->id]) }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label-bureau">{{ __('message.bureau_name') }}</label>
                            <div class="input-wrap-bureau">
                                <span class="input-icon-left"><i class="fas fa-building"></i></span>
                                <input type="text" class="input-bureau-control" value="{{ $request->company_name }}" readonly>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label-bureau">{{ __('message.admin_name') }}</label>
                            <div class="input-wrap-bureau">
                                <span class="input-icon-left"><i class="fas fa-user"></i></span>
                                <input type="text" name="name" class="input-bureau-control" value="{{ old('name', $request->admin_name) }}" required>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label-bureau">{{ __('message.login_id_email') }}</label>
                            <div class="input-wrap-bureau">
                                <span class="input-icon-left"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="input-bureau-control" value="{{ $request->company_email }}" readonly>
                                <input type="hidden" name="email" value="{{ $request->company_email }}">
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label-bureau">{{ __('message.password') }}</label>
                            <div class="input-wrap-bureau">
                                <span class="input-icon-left"><i class="fas fa-lock"></i></span>
                                <input type="text" id="bureauAccountPassword" name="password" class="input-bureau-control" style="padding-right: 112px;" value="{{ old('password', \Illuminate\Support\Str::random(10)) }}" required minlength="6">
                                <div class="password-tools-group">
                                    <button type="button" class="btn-pwd-tool" onclick="regenerateBureauPassword()" title="Generate new password">
                                        <i class="fas fa-random"></i> New
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mb-4">
                            <label class="form-label-bureau">{{ __('Welcome Message to Bureau') }}</label>
                            <div class="input-wrap-bureau">
                                <span class="textarea-icon-left"><i class="fas fa-comment-alt"></i></span>
                                <textarea name="message" class="input-bureau-control" rows="4" placeholder="Write a welcome message to send to the bureau...">{{ old('message', 'Welcome to the Vehicle Management System! Your bureau account has been successfully created. Please use the provided credentials to log in and manage your fleet operations. We recommend changing your password after your first login for security purposes.') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="email-notice-box">
                        <i class="fas fa-paper-plane fa-lg"></i>
                        <div>
                            Login credentials and portal link will be emailed automatically to <strong>{{ $request->company_email }}</strong> via SMTP (<code>{{ config('mail.from.address') }}</code>).
                        </div>
                    </div>

                    <div class="d-flex justify-content-end align-items-center flex-wrap" style="gap: 12px;">
                        <a href="{{ route('super_admin.requests.index') }}" class="btn btn-cancel-bureau">
                            {{ __('message.cancel') }}
                        </a>
                        <button type="submit" name="action" value="create_and_send" class="btn btn-create-send-bureau">
                            <i class="fas fa-paper-plane"></i> Create Account &amp; Send Login Details
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script>
function regenerateBureauPassword() {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789@#';
    let pwd = '';
    for (let i = 0; i < 10; i++) {
        pwd += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    const input = document.getElementById('bureauAccountPassword');
    if (input) input.value = pwd;
}
</script>
@endsection
