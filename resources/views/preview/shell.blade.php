@extends('layouts.shell')

@section('title', 'Dashboard')
@section('subtitle', 'Layout preview for the ' . $role . ' role. The real dashboard comes in Phase 6.')
@section('nav', 'dashboard')

@section('content')
    {{-- PLACEHOLDER numbers --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card stat-card-hero h-100">
                <div class="card-body">
                    <div>Total reports</div>
                    <div class="display-6 fw-bold">0</div>
                </div>
            </div>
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

    <div class="row g-3">
        <div class="col-12 col-xl-8">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 fw-bold">Recent reports</h2>
                    <p class="mb-1">Placeholder row one.</p>
                    <p class="mb-1">Placeholder row two.</p>
                    <p class="mb-0">Placeholder row three.</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-4">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 fw-bold">Recent notifications</h2>
                    <p class="mb-1">Placeholder line one.</p>
                    <p class="mb-0">Placeholder line two.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Extra height so you can test scrolling with the sticky header --}}
    @for ($i = 1; $i <= 4; $i++)
        <div class="card mt-3"><div class="card-body">Scroll test card {{ $i }}</div></div>
    @endfor
@endsection
