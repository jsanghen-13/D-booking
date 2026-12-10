@extends('layouts.shell')

@section('title', 'Recurring Issues')
@section('subtitle', 'Problems reported again and again at the same place.')
@section('nav', 'recurring')

@section('content')
    <form method="GET" action="{{ route('admin.recurring.index') }}" class="card mb-3">
        <div class="card-body">
            <div class="row g-2 align-items-end">
                <div class="col-6 col-md-3">
                    <label for="days" class="form-label small mb-1">Period</label>
                    <select id="days" name="days" class="form-select">
                        @foreach ([30 => 'Last 30 days', 90 => 'Last 90 days', 365 => 'Last year', 0 => 'All time'] as $value => $label)
                            <option value="{{ $value }}" @selected($days === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label for="min" class="form-label small mb-1">At least this many reports</label>
                    <input id="min" type="number" name="min" min="2" max="50" class="form-control" value="{{ $min }}">
                </div>
                <div class="col-12 col-md-3">
                    <button type="submit" class="btn btn-gradient btn-sm px-3">Apply</button>
                </div>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr><th>Category</th><th>Location</th><th class="text-center">Reports</th><th>Last reported</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        <tr>
                            <td class="fw-semibold">{{ $row->category->name }}</td>
                            <td>{{ $row->location->fullName() }}</td>
                            <td class="text-center"><span class="badge text-bg-danger">{{ $row->total }}</span></td>
                            <td class="small text-nowrap">{{ \Illuminate\Support\Carbon::parse($row->last_reported)->format('M j, Y') }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.reports.index', ['category_id' => $row->category_id]) }}">View reports</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted">Nothing is being reported repeatedly with these settings.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
