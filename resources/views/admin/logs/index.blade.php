@extends('layouts.shell')

@section('title', 'Activity Logs')
@section('subtitle', 'A record of who did what, and when.')
@section('nav', 'logs')

@section('content')
    <form method="GET" action="{{ route('admin.logs.index') }}" class="card mb-3">
        <div class="card-body">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="action" class="form-label small mb-1">Action</label>
                    <select id="action" name="action" class="form-select">
                        <option value="">All</option>
                        @foreach ($actions as $action)
                            <option value="{{ $action }}" @selected(($filters['action'] ?? '') === $action)>{{ $action }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label for="user_id" class="form-label small mb-1">User</label>
                    <select id="user_id" name="user_id" class="form-select">
                        <option value="">Everyone</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected((string) ($filters['user_id'] ?? '') === (string) $user->id)>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <button type="submit" class="btn btn-gradient btn-sm px-3">Filter</button>
                    <a href="{{ route('admin.logs.index') }}" class="btn btn-link btn-sm">Reset</a>
                </div>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr><th>When</th><th>User</th><th>Action</th><th>Subject</th><th>Details</th></tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="small text-nowrap">{{ $log->created_at->format('M j, Y g:i:s A') }}</td>
                            <td class="small">{{ $log->user?->name ?? 'System' }}</td>
                            <td><code>{{ $log->action }}</code></td>
                            <td class="small text-nowrap">{{ $log->subject_type ? class_basename($log->subject_type).' #'.$log->subject_id : '—' }}</td>
                            <td class="small text-muted" style="min-width: 14rem;">
                                @if ($log->properties)
                                    {{ json_encode($log->properties, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}
                                @endif
                                @if ($log->ip_address)
                                    <div>IP {{ $log->ip_address }}</div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted">No activity matches these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $logs->links('pagination::bootstrap-5') }}</div>
@endsection
