@extends('layouts.shell')

@section('title', 'New Report')
@section('subtitle', 'Describe the problem and attach photos if you can.')
@section('nav', 'reports')

@section('content')
    <div class="card" style="max-width: 44rem;">
        <div class="card-body">
            <form method="POST" action="{{ route('reporter.reports.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label">{{ __('Title') }}</label>
                    <input id="title" type="text" name="title" maxlength="150" required autofocus
                           placeholder="e.g. Leaking faucet in restroom"
                           class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}">
                    @error('title')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label for="category_id" class="form-label">{{ __('Category') }}</label>
                        <select id="category_id" name="category_id" required
                                class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">{{ __('Choose...') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="priority" class="form-label">{{ __('Priority') }}</label>
                        <select id="priority" name="priority" required
                                class="form-select @error('priority') is-invalid @enderror">
                            @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'critical' => 'Critical (danger or serious hazard)'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('priority', 'medium') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('priority')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-4">
                        <label for="building_id" class="form-label">{{ __('Building') }}</label>
                        <select id="building_id" name="building_id" required
                                class="form-select @error('building_id') is-invalid @enderror">
                            <option value="">{{ __('Choose...') }}</option>
                            @foreach ($locations as $building)
                                <option value="{{ $building['id'] }}" @selected(old('building_id') == $building['id'])>{{ $building['name'] }}</option>
                            @endforeach
                        </select>
                        @error('building_id')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="col-6 col-md-4">
                        <label for="floor_id" class="form-label">{{ __('Floor (if applicable)') }}</label>
                        <select id="floor_id" name="floor_id" class="form-select @error('floor_id') is-invalid @enderror" disabled></select>
                        @error('floor_id')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="col-6 col-md-4">
                        <label for="room_id" class="form-label">{{ __('Room (if applicable)') }}</label>
                        <select id="room_id" name="room_id" class="form-select @error('room_id') is-invalid @enderror" disabled></select>
                        @error('room_id')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">{{ __('Description') }}</label>
                    <textarea id="description" name="description" rows="5" maxlength="5000" required
                              placeholder="What is wrong, and since when?"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">{{ __('Photos (optional)') }}</label>

                    {{-- accept="image/*" lets phones offer the camera or the gallery --}}
                    <input id="photos" type="file" name="photos[]" accept="image/*" multiple class="visually-hidden">
                    <label for="photos" class="btn btn-outline-primary d-inline-flex align-items-center gap-2">
                        <i class="bi bi-camera"></i> {{ __('Take a photo or choose from gallery') }}
                    </label>
                    <div class="form-text">Up to {{ $maxPhotos }} photos, JPG, PNG or WebP, 5 MB each.</div>
                    <div id="photo-note" class="small text-danger mt-1" role="alert"></div>
                    <div id="photo-previews" class="row g-2 mt-1"></div>

                    @error('photos')
                        <div class="text-danger small mt-1"><strong>{{ $message }}</strong></div>
                    @enderror
                    @foreach ($errors->get('photos.*') as $messages)
                        @foreach ($messages as $message)
                            <div class="text-danger small mt-1"><strong>{{ $message }}</strong></div>
                        @endforeach
                    @endforeach
                </div>

                @if ($anonymousEnabled)
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="is_anonymous" id="is_anonymous" value="1"
                               {{ old('is_anonymous') ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_anonymous">{{ __('Submit anonymously') }}</label>
                        <div class="form-text">
                            Your name is hidden from staff and other users. Administrators can still see who submitted
                            a report, for security and audit purposes.
                        </div>
                    </div>
                @endif
                <div id="similar-box" class="alert alert-warning d-none" role="status">
                    <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle me-1"></i>{{ __('Similar reports are already open') }}</div>
                    <p class="small mb-2">{{ __('Someone may have already reported this. You can still submit yours if it is a different problem.') }}</p>
                    <ul id="similar-list" class="list-unstyled small mb-0"></ul>
                </div>
                <button type="submit" class="btn btn-gradient w-100 w-md-auto px-4">{{ __('Submit report') }}</button>
                <a href="{{ route('reporter.reports.index') }}" class="btn btn-link">{{ __('Cancel') }}</a>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    // ---- Building > floor > room dropdowns --------------------------------
    const tree = @json($locations);
    const previous = { floor: @json(old('floor_id')), room: @json(old('room_id')) };

    const building = document.getElementById('building_id');
    const floor = document.getElementById('floor_id');
    const room = document.getElementById('room_id');

    function fill(select, items, selected, placeholder) {
        select.replaceChildren(new Option(placeholder, ''));
        items.forEach(function (item) {
            select.add(new Option(item.name, item.id, false, String(item.id) === String(selected)));
        });
        select.disabled = items.length === 0;
    }

    function currentBuilding() {
        return tree.find(function (b) { return String(b.id) === building.value; });
    }

    function onFloorChange(selectedRoom) {
        const b = currentBuilding();
        const f = b ? b.floors.find(function (x) { return String(x.id) === floor.value; }) : null;
        fill(room, f ? f.rooms : [], selectedRoom, 'Whole floor / not sure');
    }

    function onBuildingChange(selectedFloor, selectedRoom) {
        const b = currentBuilding();
        fill(floor, b ? b.floors : [], selectedFloor, 'Whole building / not sure');
        onFloorChange(selectedRoom);
    }

    building.addEventListener('change', function () { onBuildingChange(null, null); });
    floor.addEventListener('change', function () { onFloorChange(null); });
    onBuildingChange(previous.floor, previous.room);

    // ---- Photos: add several, preview, remove ---------------------------------
    const input = document.getElementById('photos');
    const list = document.getElementById('photo-previews');
    const note = document.getElementById('photo-note');
    const MAX = {{ $maxPhotos }};
    const MAX_BYTES = 5 * 1024 * 1024;
    let files = [];

    function sync() {
        const transfer = new DataTransfer();
        files.forEach(function (file) { transfer.items.add(file); });
        input.files = transfer.files;

        list.replaceChildren();
        files.forEach(function (file, index) {
            const col = document.createElement('div');
            col.className = 'col-4 col-md-3 position-relative';

            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.alt = file.name;
            img.className = 'rounded border w-100';
            img.style.aspectRatio = '1 / 1';
            img.style.objectFit = 'cover';

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'btn btn-sm btn-danger position-absolute top-0 end-0 m-1';
            remove.setAttribute('aria-label', 'Remove photo');
            remove.textContent = '\u00d7';
            remove.addEventListener('click', function () { files.splice(index, 1); sync(); });

            col.append(img, remove);
            list.append(col);
        });
    }

    input.addEventListener('change', function () {
        const problems = [];

        Array.from(input.files).forEach(function (file) {
            if (!file.type.startsWith('image/')) { problems.push(file.name + ' is not a photo.'); return; }
            if (file.size > MAX_BYTES) { problems.push(file.name + ' is larger than 5 MB.'); return; }
            if (files.length >= MAX) { problems.push('Only ' + MAX + ' photos are allowed.'); return; }

            const duplicate = files.some(function (f) {
                return f.name === file.name && f.size === file.size && f.lastModified === file.lastModified;
            });
            if (!duplicate) { files.push(file); }
        });

        note.textContent = problems.join(' ');
        sync();
    });
})();
</script>
<script>
(function () {
    const url = @json(route('reporter.reports.similar'));
    const box = document.getElementById('similar-box');
    const list = document.getElementById('similar-list');
    const fields = ['category_id', 'building_id', 'floor_id', 'room_id', 'title', 'description'];
    let timer = null;
    let controller = null;

    function params() {
        const p = new URLSearchParams();
        fields.forEach(function (id) {
            const value = document.getElementById(id).value.trim();
            if (value) { p.set(id, value); }
        });
        return p;
    }

    // Built with textContent, never innerHTML, because titles are typed by users.
    function render(items) {
        list.replaceChildren();

        items.forEach(function (item) {
            const li = document.createElement('li');
            li.className = 'py-1 border-top';

            const title = document.createElement('div');
            title.className = 'fw-semibold';
            if (item.url) {
                const a = document.createElement('a');
                a.href = item.url;
                a.target = '_blank';
                a.rel = 'noopener';
                a.textContent = item.title;
                title.append(a, document.createTextNode(' (your report)'));
            } else {
                title.textContent = item.title;
            }

            const meta = document.createElement('div');
            meta.className = 'text-muted';
            meta.textContent = item.tracking_number + ' \u00b7 ' + item.status + ' \u00b7 ' + item.location + ' \u00b7 ' + item.date;

            li.append(title, meta);
            list.append(li);
        });

        box.classList.toggle('d-none', items.length === 0);
    }

    function check() {
        const p = params();
        if (!p.get('building_id')) { box.classList.add('d-none'); return; }

        if (controller) { controller.abort(); }
        controller = new AbortController();

        fetch(url + '?' + p.toString(), {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin',
            signal: controller.signal
        })
            .then(function (response) { return response.ok ? response.json() : { data: [] }; })
            .then(function (json) { render(json.data || []); })
            .catch(function () { /* aborted or offline: the form still works */ });
    }

    function schedule() {
        clearTimeout(timer);
        timer = setTimeout(check, 700);
    }

    fields.forEach(function (id) {
        const el = document.getElementById(id);
        el.addEventListener('input', schedule);
        el.addEventListener('change', schedule);
    });
})();
</script>
@endpush
