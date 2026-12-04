@extends('layouts.reporter')

@section('title', 'Home')
@section('nav', 'home')

@section('content')
    <h1 class="h4 fw-bold mb-1">Hello, {{ Auth::user()->name ?? 'Reporter' }}</h1>
    <p class="text-muted">Layout preview. The real dashboard comes in Phase 6.</p>

    {{-- PLACEHOLDER numbers --}}
    <div class="row g-2 mb-3">
        <div class="col-6"><div class="card"><div class="card-body"><div class="h3 mb-0">0</div><small class="text-muted">Submitted</small></div></div></div>
        <div class="col-6"><div class="card"><div class="card-body"><div class="h3 mb-0">0</div><small class="text-muted">Pending</small></div></div></div>
        <div class="col-6"><div class="card"><div class="card-body"><div class="h3 mb-0">0</div><small class="text-muted">In progress</small></div></div></div>
        <div class="col-6"><div class="card"><div class="card-body"><div class="h3 mb-0">0</div><small class="text-muted">Resolved</small></div></div></div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <h2 class="h6 fw-bold">Recent notifications</h2>
            <p class="mb-1">Placeholder line one.</p>
            <p class="mb-1">Placeholder line two.</p>
            <p class="mb-0">Placeholder line three.</p>
        </div>
    </div>

    {{-- Extra height so you can test scrolling behind the fixed bars --}}
    @for ($i = 1; $i <= 4; $i++)
        <div class="card mb-3"><div class="card-body">Scroll test card {{ $i }}</div></div>
    @endfor
@endsection
