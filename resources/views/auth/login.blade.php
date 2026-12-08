@extends('layouts.guest')

@section('content')
    <h2 class="h4 fw-bold mb-1">{{ __('Sign in') }}</h2>
    <p class="text-muted mb-4">{{ __('Enter your email and password to continue.') }}</p>

    @if (session('status'))
        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">{{ __('Email Address') }}</label>
            <input id="email" type="email" inputmode="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">{{ __('Password') }}</label>
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">{{ __('Remember Me') }}</label>
        </div>

        <button type="submit" class="btn btn-gradient w-100">{{ __('Login') }}</button>

        @if (Route::has('password.request'))
            <div class="text-center mt-3">
                <a href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a>
            </div>
        @endif
    </form>

    @if (Route::has('register'))
        <hr class="my-4">
        <p class="text-center mb-0">
            {{ __('New here?') }}
            <a href="{{ route('register') }}" class="fw-semibold">{{ __('Create a reporter account') }}</a>
        </p>
        <p class="text-center small text-muted mt-2 mb-0">
            {{ __('Maintenance staff?') }}
            <a href="{{ route('staff.register.form') }}">{{ __('Register here') }}</a>
        </p>
    @endif
@endsection
