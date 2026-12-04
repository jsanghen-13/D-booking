<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CIRMS') }}</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,800" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="auth-body">
    <main class="auth-wrapper">
        <header class="auth-brand">
            <h1 class="auth-title">{{ config('app.name', 'CIRMS') }}</h1>
            <p class="auth-tagline">Campus Issue Reporter and Management System</p>
        </header>

        <div class="auth-card">
            @yield('content')
        </div>
    </main>
</body>
</html>
