<div class="mb-3">
    <label for="name" class="form-label">{{ __('Name') }}</label>
    <input id="name" type="text" name="name" maxlength="100" required autofocus
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $category->name) }}">

    @error('name')
        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">{{ __('Description (optional)') }}</label>
    <input id="description" type="text" name="description" maxlength="255"
           class="form-control @error('description') is-invalid @enderror"
           value="{{ old('description', $category->description) }}">

    @error('description')
        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
    @enderror
</div>

@if ($category->exists)
    <div class="form-check mb-4">
        {{-- The hidden 0 is sent when the box is unticked --}}
        <input type="hidden" name="is_active" value="0">
        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
               {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
        <label class="form-check-label" for="is_active">
            {{ __('Active (shown in the report form)') }}
        </label>
    </div>
@endif
