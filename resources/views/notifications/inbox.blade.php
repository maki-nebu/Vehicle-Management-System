@extends($layout)

@section('title', __('message.notifications'))

@section('content')
<div class="container-fluid" style="padding: 24px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;gap:12px;flex-wrap:wrap;">
        <h2 style="margin:0;">{{ __('message.notifications') }}</h2>
        <form action="{{ route('notifications.inbox.read_all') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-warning">{{ __('message.mark_all_read') }}</button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div style="display:grid;gap:12px;">
        @forelse($notifications as $notification)
            <a href="{{ route('notification.open', $notification->id) }}" style="display:block;text-decoration:none;color:inherit;background:#fff;border:1px solid #e2e8f0;border-left:4px solid {{ $notification->is_read ? '#e2e8f0' : '#facc15' }};border-radius:12px;padding:16px 18px;">
                <strong>{{ \App\Services\JsonTranslation::translate($notification->title ?: 'System Notification') }}</strong>
                <p style="margin:6px 0 0;color:#475569;">{{ \App\Services\JsonTranslation::translate($notification->message) }}</p>
                <small style="color:#94a3b8;">{{ $notification->created_at?->diffForHumans() }}</small>
            </a>
        @empty
            <div style="padding:28px;text-align:center;background:#fff;border-radius:12px;border:1px solid #e2e8f0;">
                {{ __('No active alerts') }}
            </div>
        @endforelse
    </div>

    <div style="margin-top:18px;">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
