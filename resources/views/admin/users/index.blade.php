@extends('layouts.shell')

@section('title', 'Users')
@section('subtitle', 'Manage reporter and staff accounts.')
@section('nav', 'users')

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

    <ul class="nav nav-pills mb-3 gap-1">
        @foreach (['all' => 'All', 'reporter' => 'Reporters', 'staff' => 'Staff', 'admin' => 'Admins'] as $key => $label)
            <li class="nav-item">
                <a class="nav-link {{ $filter === $key ? 'active' : '' }}"
                   href="{{ route('admin.users.index', ['role' => $key]) }}">
                    {{ $label }} <span class="badge text-bg-light ms-1">{{ $counts[$key] }}</span>
                </a>
            </li>
        @endforeach
    </ul>

    @if ($users->isEmpty())
        <div class="card"><div class="card-body text-muted">No accounts found.</div></div>
    @else
        <div class="card">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Account</th>
                            <th>Registered</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            @php
                                $roleName = $user->roles->pluck('name')->first();
                                $roleLabel = ['reporter' => 'Reporter', 'staff' => 'Staff', 'admin' => 'Administrator'][$roleName] ?? 'No role';
                            @endphp
                            <tr>
                                <td class="fw-semibold">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td><span class="badge text-bg-light border">{{ $roleLabel }}</span></td>
                                <td>
                                    @if ($user->is_active)
                                        <span class="badge text-bg-success">Active</span>
                                    @else
                                        <span class="badge text-bg-secondary">Deactivated</span>
                                    @endif

                                    @if ($roleName === 'staff' && $user->registration_status !== 'approved')
                                        <span class="badge text-bg-warning">{{ ucfirst($user->registration_status) }}</span>
                                    @endif

                                    @if ($roleName === 'reporter' && ! $user->email_verified_at)
                                        <div class="small text-muted">Email not verified</div>
                                    @endif
                                </td>
                                <td class="text-nowrap">{{ $user->created_at->format('M j, Y') }}</td>
                                <td class="text-end text-nowrap">
                                    @if ($roleName !== 'admin')
                                        <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}" class="d-inline"
                                              onsubmit="return confirm(@js($user->is_active ? 'Deactivate '.$user->name.'? They will be signed out and unable to log in.' : 'Reactivate '.$user->name.'?'))">
                                            @csrf
                                            @if ($user->is_active)
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Deactivate</button>
                                            @else
                                                <button type="submit" class="btn btn-sm btn-gradient">Reactivate</button>
                                            @endif
                                        </form>
                                    @else
                                        <span class="text-muted small">&mdash;</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
    @endif
@endsection
