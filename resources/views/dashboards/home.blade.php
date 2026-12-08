@extends('layouts.shell')

@section('title', 'Dashboard')
@section('subtitle', 'Placeholder dashboard for the ' . $role . ' role. Real data comes with the next modules.')
@section('nav', 'dashboard')

@section('content')
    {{-- PLACEHOLDER numbers --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card stat-card-hero h-100"><div class="card-body"><div>Total reports</div><div class="display-6 fw-bold">0</div></div></div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100"><div class="card-body"><div class="text-muted">Pending</div><div class="display-6 fw-bold">0</div></div></div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100"><div class="card-body"><div class="text-muted">In progress</div><div class="display-6 fw-bold">0</div></div></div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100"><div class="card-body"><div class="text-muted">Resolved</div><div class="display-6 fw-bold">0</div></div></div>
        </div>
    </div>
@endsection
