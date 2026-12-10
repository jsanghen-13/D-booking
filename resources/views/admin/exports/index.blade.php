@extends('layouts.shell')

@section('title', 'Export Reports')
@section('subtitle', 'Summaries for a chosen period, as CSV or a printable page.')
@section('nav', 'exports')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="GET" action="{{ route('admin.exports.index') }}" class="card mb-3">
        <div class="card-body">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-3">
                    <label for="period" class="form-label small mb-1">Period</label>
                    <select id="period" name="period" class="form-select">
                        @foreach ($periods as $key => $label)
                            <option value="{{ $key }}" @selected($period === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="from" class="form-label small mb-1">From (custom)</label>
                    <input id="from" type="date" name="from" class="form-control" value="{{ request('from', $from->format('Y-m-d')) }}">
                </div>
                <div class="col-6 col-md-2">
                    <label for="to" class="form-label small mb-1">To (custom)</label>
                    <input id="to" type="date" name="to" class="form-control" value="{{ request('to', $to->format('Y-m-d')) }}">
                </div>
                <div class="col-12 col-md-5">
                    <button type="submit" class="btn btn-gradient btn-sm px-3">Show summary</button>
                    <button type="submit" formaction="{{ route('admin.exports.csv') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-download me-1"></i>Download CSV
                    </button>
                    <button type="submit" formaction="{{ route('admin.exports.print') }}" formtarget="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-printer me-1"></i>Print / PDF
                    </button>
                </div>
            </div>
            <div class="small text-muted mt-2">
                Showing {{ $from->format('M j, Y') }} to {{ $to->format('M j, Y') }}. CSV files open in Excel.
                In the print page, choose "Save as PDF" as the destination. Anonymous reporters stay anonymous in exports.
            </div>
        </div>
    </form>

    @include('admin.exports._summary', ['summary' => $summary])
@endsection
