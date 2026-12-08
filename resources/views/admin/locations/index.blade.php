@extends('layouts.shell')

@section('title', 'Locations')
@section('subtitle', 'Campus buildings, floors and rooms.')
@section('nav', 'locations')

@section('content')
    @php
        $plural   = ['building' => 'Buildings', 'floor' => 'Floors', 'room' => 'Rooms'];
        $singular = ['building' => 'Building', 'floor' => 'Floor', 'room' => 'Room'];
        $contains = ['building' => 'Floors', 'floor' => 'Rooms'];
    @endphp

    @if (session('status'))
        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <ul class="nav nav-pills gap-1">
            @foreach ($plural as $key => $label)
                <li class="nav-item">
                    <a class="nav-link {{ $type === $key ? 'active' : '' }}"
                       href="{{ route('admin.locations.index', ['type' => $key]) }}">
                        {{ $label }} <span class="badge text-bg-light ms-1">{{ $counts[$key] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>

        <a href="{{ route('admin.locations.create', ['type' => $type]) }}"
           class="btn btn-gradient d-inline-flex align-items-center gap-2 px-3">
            <i class="bi bi-plus-lg"></i> New {{ $singular[$type] }}
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>{{ $singular[$type] }}</th>
                        @isset($contains[$type])
                            <th class="text-center">{{ $contains[$type] }}</th>
                        @endisset
                        <th class="text-center">Reports</th>
                        @if ($type === 'building')
                            <th>Coordinates</th>
                        @endif
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($locations as $location)
                        <tr>
                            <td class="fw-semibold">{{ $location->fullName() }}</td>
                            @isset($contains[$type])
                                <td class="text-center">{{ $location->children_count }}</td>
                            @endisset
                            <td class="text-center">{{ $location->reports_count }}</td>
                            @if ($type === 'building')
                                <td class="text-muted text-nowrap">
                                    {{ $location->latitude !== null ? $location->latitude.', '.$location->longitude : 'Not set' }}
                                </td>
                            @endif
                            <td>
                                @if ($location->is_active)
                                    <span class="badge text-bg-success">Active</span>
                                @else
                                    <span class="badge text-bg-secondary">Hidden</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.locations.edit', $location) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-muted">
                                No {{ strtolower($plural[$type]) }} yet.
                                @if ($type !== 'building')
                                    Create a {{ $type === 'floor' ? 'building' : 'floor' }} first.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $locations->links('pagination::bootstrap-5') }}</div>
@endsection
