@php
    $parentLabel = ['floor' => 'Building', 'room' => 'Floor'][$location->type] ?? null;
@endphp

@unless ($location->exists)
    <input type="hidden" name="type" value="{{ $location->type }}">
@endunless

@if ($parentLabel)
    <div class="mb-3">
        <label for="parent_id" class="form-label">{{ __($parentLabel) }}</label>

        @if ($parents->isEmpty())
            <div class="alert alert-warning mb-0">
                There is no {{ strtolower($parentLabel) }} to place this in yet. Create one first.
            </div>
        @else
            <select id="parent_id" name="parent_id" required
                    class="form-select @error('parent_id') is-invalid @enderror">
                <option value="">{{ __('Choose...') }}</option>
                @foreach ($parents as $parent)
                    <option value="{{ $parent->id }}" @selected(old('parent_id', $location->parent_id) == $parent->id)>
                        {{ $parent->fullName() }}
                    </option>
                @endforeach
            </select>

            @error('parent_id')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        @endif
    </div>
@endif

<div class="mb-3">
    <label for="name" class="form-label">{{ __('Name') }}</label>
    <input id="name" type="text" name="name" maxlength="100" required autofocus
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $location->name) }}">

    @error('name')
        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
    @enderror
</div>

@if ($location->type === 'building')
    <div class="row g-3 mb-3">
        <div class="col-6">
            <label for="latitude" class="form-label">{{ __('Latitude (optional)') }}</label>
            <input id="latitude" type="number" name="latitude" step="any" min="-90" max="90"
                   class="form-control @error('latitude') is-invalid @enderror"
                   value="{{ old('latitude', $location->latitude) }}">

            @error('latitude')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>
        <div class="col-6">
            <label for="longitude" class="form-label">{{ __('Longitude (optional)') }}</label>
            <input id="longitude" type="number" name="longitude" step="any" min="-180" max="180"
                   class="form-control @error('longitude') is-invalid @enderror"
                   value="{{ old('longitude', $location->longitude) }}">

            @error('longitude')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>
        <div class="col-12">
            <div class="form-text">
                Used by the campus map. Tip: in an online map, right-click the building and copy its coordinates.
            </div>
        </div>
    </div>
@endif

@if ($location->exists)
    <div class="form-check mb-4">
        {{-- The hidden 0 is sent when the box is unticked --}}
        <input type="hidden" name="is_active" value="0">
        <input class="form-check-input @error('is_active') is-invalid @enderror" type="checkbox"
               name="is_active" id="is_active" value="1"
               {{ old('is_active', $location->is_active) ? 'checked' : '' }}>
        <label class="form-check-label" for="is_active">
            {{ __('Active (shown in the report form)') }}
        </label>
        <div class="form-text">Unticking this also hides everything inside it.</div>

        @error('is_active')
            <div class="invalid-feedback d-block"><strong>{{ $message }}</strong></div>
        @enderror
    </div>
@endif
