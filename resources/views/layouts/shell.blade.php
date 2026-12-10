@php
    // $role is passed by the page ('reporter', 'staff' or 'admin').
    $role = $role ?? 'reporter';
    // Which menu item is highlighted. Pages set it with @section('nav', 'dashboard').
    $nav = trim($__env->yieldContent('nav', 'dashboard'));

    // PLACEHOLDER fallbacks so the layout can be previewed without logging in.
    $userName  = Auth::user()->name ?? 'Preview User';
    $userEmail = Auth::user()->email ?? 'preview@example.com';
    $initial   = mb_strtoupper(mb_substr($userName, 0, 1));
    $roleLabel = ['reporter' => 'Reporter', 'staff' => 'Maintenance Staff', 'admin' => 'Administrator'][$role] ?? 'User';
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    {{-- viewport-fit=cover lets the bars sit correctly around phone notches --}}
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | {{ config('app.name', 'CIRMS') }}</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,800" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="shell-body">
<div class="shell">

    {{-- Sidebar: a fixed column on desktop, a slide-in drawer (offcanvas) below 992px --}}
    <aside class="offcanvas-lg offcanvas-start shell-sidebar" tabindex="-1" id="shellSidebar" aria-label="Sidebar">
        <div class="offcanvas-header">
            <a href="#" class="shell-brand">
                <span class="shell-logo">C</span>
                <span>
                    <span class="shell-brand-name">{{ config('app.name', 'CIRMS') }}</span>
                    <span class="shell-brand-role">{{ $roleLabel }}</span>
                </span>
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#shellSidebar" aria-label="Close menu"></button>
        </div>

        <div class="offcanvas-body">
            <div class="shell-panel">
                <a href="#" class="shell-brand d-none d-lg-flex mb-3">
                    <span class="shell-logo">C</span>
                    <span>
                        <span class="shell-brand-name">{{ config('app.name', 'CIRMS') }}</span>
                        <span class="shell-brand-role">{{ $roleLabel }}</span>
                    </span>
                </a>

                @include('layouts.partials.shell-menu', ['role' => $role, 'nav' => $nav])
            </div>
        </div>
    </aside>

    <div class="shell-main">
        <header class="shell-header">
            <div class="shell-header-inner">
                {{-- Hamburger: phones and tablets only --}}
                <button class="shell-icon-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#shellSidebar" aria-controls="shellSidebar" aria-label="Open menu">
                    <i class="bi bi-list"></i>
                </button>

                <div class="shell-heading">
                    <h1 class="shell-title">@yield('title', 'Dashboard')</h1>
                    @hasSection('subtitle')
                        <p class="shell-subtitle d-none d-md-block">@yield('subtitle')</p>
                    @endif
                </div>

                <div class="ms-auto d-flex align-items-center gap-2">
                    {{-- PLACEHOLDER link: becomes the real "new report" route in Phase 6 --}}
                    @if ($role === 'reporter')
                        <a href="{{ route('reporter.reports.create') }}" class="btn btn-gradient d-none d-lg-inline-flex align-items-center gap-2 px-3">
                            <i class="bi bi-plus-lg"></i> New Report
                        </a>
                    @endif

                    @php $unread = auth()->user()->unreadNotifications()->count(); @endphp
                    <a href="{{ route('notifications.index') }}" class="shell-icon-btn" aria-label="Notifications ({{ $unread }} unread)">
                        <i class="bi bi-bell"></i>
                        @if ($unread > 0)<span class="shell-dot"></span>@endif
                    </a>

                    <div class="dropdown">
                        <button class="shell-avatar dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
                            {{ $initial }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li class="px-3 py-2">
                                <div class="fw-bold">{{ $userName }}</div>
                                <div class="small text-muted">{{ $userEmail }}</div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Log out</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </header>

        <main class="shell-content">
            @yield('content')
        </main>
    </div>
</div>

{{-- Floating "New Report" button: phones and tablets only, reporters only --}}
@if ($role === 'reporter')
    <a href="{{ route('reporter.reports.create') }}" class="shell-fab d-lg-none" aria-label="New report"><i class="bi bi-plus-lg"></i></a>
@endif

@stack('scripts')
</body>
</html>
