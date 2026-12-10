@extends('layouts.shell')

@section('title', 'Notifications')
@section('nav', 'notifications')

@section('content')
    @php $unread = auth()->user()->unreadNotifications()->count(); @endphp

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="text-muted small">{{ $unread }} unread</div>
        @if ($unread > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-primary">Mark all as read</button>
            </form>
        @endif
    </div>

    @forelse ($notifications as $notification)
        <a href="{{ route('notifications.open', $notification->id) }}"
           class="card text-decoration-none text-reset mb-2 {{ $notification->read_at ? '' : 'border-primary' }}">
            <div class="card-body py-2">
                <div class="{{ $notification->read_at ? '' : 'fw-bold' }}">{{ $notification->data['message'] ?? 'Notification' }}</div>
                <div class="small text-muted">{{ $notification->created_at->diffForHumans() }}</div>
            </div>
        </a>
    @empty
        <div class="card"><div class="card-body text-center text-muted py-5">No notifications yet.</div></div>
    @endforelse

    <div class="mt-3">{{ $notifications->links('pagination::bootstrap-5') }}</div>
@endsection
