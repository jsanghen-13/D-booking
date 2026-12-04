@extends('layouts.guest')

@section('content')
    <h2 class="h4 fw-bold mb-1">{{ __('Forgot your password?') }}</h2>
    <p class="text-muted mb-4">{{ __('Enter your email and we will send you a link to reset it.') }}</p>

    @if (session('status'))
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="form-label">{{ __('Email Address') }}</label>
            <input id="email" type="email" inputmode="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <button type="submit" class="btn btn-gradient w-100">{{ __('Send Password Reset Link') }}</button>
    </form>

    <hr class="my-4">
    <p class="text-center mb-0">
        <a href="{{ route('login') }}" class="fw-semibold">{{ __('Back to sign in') }}</a>
    </p>
@endsection
