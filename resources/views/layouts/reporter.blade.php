@php
    // Which tab is highlighted. Each page sets it with @section('nav', 'home').
    $nav = trim($__env->yieldContent('nav', 'home'));
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    {{-- viewport-fit=cover lets the bars sit correctly around phone notches --}}
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'CIRMS')) | {{ config('app.name', 'CIRMS') }}</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,800" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="app-body">
    <header class="app-topbar">
        <div class="app-topbar-inner">
            <a class="app-topbar-brand" href="#">{{ config('app.name', 'CIRMS') }}</a>

            {{--
                One navigation block, two looks:
                - phones: CSS pins it to the bottom of the screen as a tab bar
                - desktop: CSS shows it inline in the top bar as links
                PLACEHOLDER: the "#" links become real routes in Phase 6.
            --}}
            <nav class="app-tabbar" aria-label="Main navigation">
                <div class="app-tabbar-inner">
                    <a class="app-tab {{ $nav === 'home' ? 'is-active' : '' }}" href="#" @if ($nav === 'home') aria-current="page" @endif>
                        <span class="app-tab-icon"><i class="bi bi-house-door"></i></span>
                        <span>Home</span>
                    </a>

                    <a class="app-tab app-tab-primary {{ $nav === 'new' ? 'is-active' : '' }}" href="#" @if ($nav === 'new') aria-current="page" @endif>
                        <span class="app-tab-icon"><i class="bi bi-plus-lg"></i></span>
                        <span>New Report</span>
                    </a>

                    <a class="app-tab {{ $nav === 'reports' ? 'is-active' : '' }}" href="#" @if ($nav === 'reports') aria-current="page" @endif>
                        <span class="app-tab-icon"><i class="bi bi-list-check"></i></span>
                        <span>My Reports</span>
                    </a>

                    <a class="app-tab {{ $nav === 'profile' ? 'is-active' : '' }}" href="#" @if ($nav === 'profile') aria-current="page" @endif>
                        <span class="app-tab-icon"><i class="bi bi-person"></i></span>
                        <span>Profile</span>
                    </a>
                </div>
            </nav>

            {{-- PLACEHOLDER: the badge number is fake until notifications exist (Phase 6) --}}
            <a class="app-topbar-bell" href="#" aria-label="Notifications">
                <i class="bi bi-bell"></i>
                <span class="app-badge">3</span>
            </a>
        </div>
    </header>

    <main class="app-content">
        @yield('content')
    </main>
</body>
</html>
