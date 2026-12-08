@extends('layouts.guest')

@section('content')
    <h2 class="h4 fw-bold mb-2">{{ __('Verify your email address') }}</h2>

    @if (session('resent'))
        <div class="alert alert-success" role="alert">
            {{ __('A fresh verification link has been sent to your email address.') }}
        </div>
    @endif

    <p class="mb-3">{{ __('Before continuing, please check your email for a verification link.') }}</p>

    <form method="POST" action="{{ route('verification.resend') }}" class="mb-3">
        @csrf
        <button type="submit" class="btn btn-gradient w-100">{{ __('Send another verification link') }}</button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-secondary w-100">{{ __('Log out') }}</button>
    </form>
@endsection
