@extends('layouts.shell')

@section('title', 'New '.ucfirst($location->type))
@section('nav', 'locations')

@section('content')
    <div class="card" style="max-width: 36rem;">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.locations.store') }}">
                @csrf
                @include('admin.locations._form')

                <button type="submit" class="btn btn-gradient px-4">{{ __('Create') }}</button>
                <a href="{{ route('admin.locations.index', ['type' => $location->type]) }}" class="btn btn-link">{{ __('Cancel') }}</a>
            </form>
        </div>
    </div>
@endsection
