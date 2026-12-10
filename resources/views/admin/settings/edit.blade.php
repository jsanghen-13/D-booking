@extends('layouts.shell')

@section('title', 'Settings')
@section('subtitle', 'Target resolution times and system switches.')
@section('nav', 'settings')

@section('content')
    @if (session('status'))
        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <div class="card mb-3" style="max-width: 40rem;">
            <div class="card-body">
                <h2 class="h6 fw-bold">Target resolution time (SLA)</h2>
                <p class="small text-muted">
                    Hours allowed to resolve a report, by priority. New reports and priority changes use these
                    values. Existing deadlines are not rewritten.
                </p>

                @foreach ($priorities as $priority)
                    <div class="row g-2 align-items-center mb-2">
                        <label for="sla-{{ $priority }}" class="col-5 col-form-label">{{ ucfirst($priority) }}</label>
                        <div class="col-7">
                            <div class="input-group">
                                <input id="sla-{{ $priority }}" type="number" name="sla[{{ $priority }}]" min="1" max="8760" required
                                       class="form-control @error('sla.'.$priority) is-invalid @enderror"
                                       value="{{ old('sla.'.$priority, $sla[$priority] ?? '') }}">
                                <span class="input-group-text">hours</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card mb-3" style="max-width: 40rem;">
            <div class="card-body">
                <h2 class="h6 fw-bold">Anonymous reporting</h2>

                <input type="hidden" name="anonymous_reporting_enabled" value="0">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="anonymous_reporting_enabled"
                           name="anonymous_reporting_enabled" value="1"
                           {{ old('anonymous_reporting_enabled', $anonymous ? '1' : '0') === '1' ? 'checked' : '' }}>
                    <label class="form-check-label" for="anonymous_reporting_enabled">Allow reporters to submit anonymously</label>
                </div>
                <div class="form-text">
                    Anonymous reports hide the reporter's name from staff and other users. The system still stores who
                    submitted them, and administrators can see it, for security and audit purposes.
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-gradient px-4">Save settings</button>
    </form>
@endsection
