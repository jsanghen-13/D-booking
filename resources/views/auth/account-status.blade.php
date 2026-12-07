@extends('layouts.guest')

@section('content')
    @if ($user->registration_status === 'rejected')
        <h2 class="h4 fw-bold mb-2">{{ __('Registration not approved') }}</h2>
        <p class="mb-3">{{ __('Your staff registration was not approved by an administrator.') }}</p>

        @if ($user->rejection_reason)
            <div class="alert alert-danger" role="alert">
                <strong>{{ __('Reason:') }}</strong> {{ $user->rejection_reason }}
            </div>
        @endif
    @else
        <h2 class="h4 fw-bold mb-2">{{ __('Waiting for approval') }}</h2>
        <p class="mb-3">{{ __('Thank you for registering. An administrator is reviewing your staff account. You will be able to use staff features once it is approved.') }}</p>
    @endif

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-secondary w-100">{{ __('Log out') }}</button>
    </form>
@endsection
