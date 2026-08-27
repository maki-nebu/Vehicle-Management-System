@extends('layouts.admin')

@section('title', 'Notifictations')

@section('content')
<section class="content">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Notifications</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item active">Operational Alerts</li>
                </ul>
                <button class="btn btn-primary btn-icon mobile_menu" type="button"><i class="zmdi zmdi-sort-amount-desc"></i></button>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                <a href="{{ route('admin.notifications.markAllRead') }}" class="btn btn-primary btn-round">
                    <i class="zmdi zmdi-check-all"></i> Mark All as Read
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-notifications"></i></div>
                            <div>
                                <strong>System</strong> Notifications
                                <small>Stay updated with the latest activity and mission status changes</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div class="list-group">
                            @forelse($notifications as $notification)
                                <a href="{{ route('admin.notifications.read', $notification->id) }}" class="list-group-item list-group-item-action flex-column align-items-start {{ !$notification->is_read ? 'active-notification' : '' }}">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h5 class="mb-1">
                                            @if(!$notification->is_read)
                                                <i class="zmdi zmdi-circle text-danger" style="font-size: 10px; vertical-align: middle;"></i>
                                            @endif
                                            {{ ucfirst(str_replace('_', ' ', $notification->type)) }}
                                        </h5>
                                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-1">{{ $notification->message }}</p>
                                </a>
                            @empty
                                <div class="text-center py-5">
                                    <i class="zmdi zmdi-notifications-none" style="font-size: 48px; color: #ccc;"></i>
                                    <p class="mt-3 text-muted">No notifications found.</p>
                                </div>
                            @endforelse
                        </div>

                        <div class="mt-4">
                            {{ $notifications->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .active-notification {
        background-color: #f8f9fa;
        border-left: 4px solid #007bff;
    }
</style>
@endsection
