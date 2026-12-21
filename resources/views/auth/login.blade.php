@extends('layouts.site')

@section('title', 'Administrator sign in — D_Booking')

@section('content')
    <main class="wrap">
        <section class="thanks" style="max-width:520px">
            <div class="eyebrow">D_Booking administrator</div>
            <h1 style="font-size:38px">Sign in</h1>
            <p class="muted">Enter the administrator account details to manage bookings.</p>

            @if ($errors->any())
                <ul class="errors">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            @if (session('status'))
                <div class="flash">{{ session('status') }}</div>
            @endif

            <form method="post" action="{{ route('login') }}" class="form-grid">
                @csrf
                <div class="field full">
                    <label for="email">Login name</label>
                    <input id="email" type="text" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                </div>
                <div class="field full">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" autocomplete="current-password" required>
                </div>
                <div class="field full">
                    <label><input type="checkbox" name="remember" value="1"> Remember me</label>
                </div>
                <div class="field full">
                    <button type="submit">Log in</button>
                </div>
            </form>
        </section>
    </main>
@endsection
