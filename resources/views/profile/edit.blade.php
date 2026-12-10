@extends('layouts.shell')

@section('title', 'Profile')
@section('subtitle', 'Your account details and password.')
@section('nav', 'profile')

@section('content')
    @if (session('status'))
        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
    @endif

    <div class="card mb-3" style="max-width: 36rem;">
        <div class="card-body">
            <h2 class="h6 fw-bold">Account</h2>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input id="name" type="text" name="name" maxlength="255" required
                           class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}">
                    @error('name')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" class="form-control" value="{{ $user->email }}" disabled>
                    <div class="form-text">Your email is used to sign in and cannot be changed here.</div>
                </div>

                <button type="submit" class="btn btn-gradient px-4">Save</button>
            </form>
        </div>
    </div>

    <div class="card" style="max-width: 36rem;">
        <div class="card-body">
            <h2 class="h6 fw-bold">Change password</h2>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="current_password" class="form-label">Current password</label>
                    <input id="current_password" type="password" name="current_password" required autocomplete="current-password"
                           class="form-control @error('current_password') is-invalid @enderror">
                    @error('current_password')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">New password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                           class="form-control @error('password') is-invalid @enderror">
                    @error('password')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Confirm new password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="form-control">
                </div>

                <button type="submit" class="btn btn-gradient px-4">Change password</button>
            </form>
        </div>
    </div>
@endsection
