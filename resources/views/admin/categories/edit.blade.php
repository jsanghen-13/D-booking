@extends('layouts.shell')

@section('title', 'Edit Category')
@section('nav', 'categories')

@section('content')
    <div class="card" style="max-width: 36rem;">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                @csrf
                @method('PUT')
                @include('admin.categories._form')

                <button type="submit" class="btn btn-gradient px-4">{{ __('Save changes') }}</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-link">{{ __('Cancel') }}</a>
            </form>
        </div>
    </div>
@endsection
