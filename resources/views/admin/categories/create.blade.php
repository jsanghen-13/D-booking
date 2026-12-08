@extends('layouts.shell')

@section('title', 'New Category')
@section('nav', 'categories')

@section('content')
    <div class="card" style="max-width: 36rem;">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                @include('admin.categories._form')

                <button type="submit" class="btn btn-gradient px-4">{{ __('Create category') }}</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-link">{{ __('Cancel') }}</a>
            </form>
        </div>
    </div>
@endsection
