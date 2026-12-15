@extends('layouts.shell')

@section('title', 'Campus Map')
@section('subtitle', 'Where reports are coming from, by building.')
@section('nav', 'map')

@section('content')
    <style>
        .campus-map-scroll { overflow: auto; max-height: 72vh; }
        .campus-map { position: relative; line-height: 0; }
        .campus-map img { width: 100%; height: auto; display: block; user-select: none; -webkit-user-drag: none; }
        .campus-map.is-placing img { cursor: crosshair; }
        .map-pin {
            position: absolute; width: 1.5rem; height: 1.5rem; padding: 0;
            border: 3px solid #fff; border-radius: 50%;
            transform: translate(-50%, -50%);
            box-shadow: 0 0.125rem 0.4rem rgba(0, 0, 0, 0.45);
            cursor: pointer;
        }
        .map-pin:focus-visible { outline: 3px solid #1B5E3B; outline-offset: 2px; }
        .map-ghost {
            position: absolute; width: 1.5rem; height: 1.5rem; display: none; pointer-events: none;
            border: 3px dashed #1B5E3B; border-radius: 50%; background: rgba(255, 255, 255, 0.6);
            transform: translate(-50%, -50%);
        }
    </style>

    @if (session('status'))
        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if (! $mapUrl)
        <div class="alert alert-warning" role="alert">
            No campus map was found. Upload one below, or save the default map as
            <code>public/images/campus-map-default.svg</code>.
        </div>
    @else
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div class="small text-muted">
                        {{ $custom ? 'Using the map uploaded by an administrator.' : 'Using the default campus map.' }}
                    </div>
                    <div class="btn-group btn-group-sm" role="group" aria-label="Zoom">
                        <button type="button" class="btn btn-outline-primary" id="zoom-out" aria-label="Zoom out"><i class="bi bi-dash-lg"></i></button>
                        <button type="button" class="btn btn-outline-primary" id="zoom-level" style="min-width: 4rem;">100%</button>
                        <button type="button" class="btn btn-outline-primary" id="zoom-in" aria-label="Zoom in"><i class="bi bi-plus-lg"></i></button>
                    </div>
                </div>

                <div id="campus-map-scroll" class="campus-map-scroll border rounded">
                    <div id="campus-map" class="campus-map" style="width: 100%;">
                        <img id="campus-map-img" src="{{ $mapUrl }}" alt="Campus map">

                        @foreach ($pins as $pin)
                            <button type="button" class="map-pin"
                                    style="left: {{ $pin['x'] }}%; top: {{ $pin['y'] }}%; background: {{ $pin['color'] }};"
                                    title="{{ $pin['name'] }}"
                                    aria-label="{{ $pin['name'] }}: {{ $pin['open'] }} open reports"
                                    data-name="{{ $pin['name'] }}"
                                    data-open="{{ $pin['open'] }}"
                                    data-overdue="{{ $pin['overdue'] }}"
                                    data-total="{{ $pin['total'] }}"></button>
                        @endforeach

                        <div id="map-ghost" class="map-ghost"></div>
                    </div>
                </div>

                <div class="small text-muted mt-2">
                    <span style="color:#2E7D4F;">&#9679;</span> no open reports
                    &nbsp;<span style="color:#F59F00;">&#9679;</span> open reports
                    &nbsp;<span style="color:#C92A2A;">&#9679;</span> has overdue reports
                    &nbsp;<span style="color:#6C757D;">&#9679;</span> hidden building
                </div>
                <div id="pin-info" class="alert alert-light border small mt-2 mb-0" role="status">Click a marker to see its numbers.</div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.map.place') }}" class="card mb-3">
            @csrf
            <div class="card-body">
                <h2 class="h6 fw-bold">Place or move a building's pin</h2>
                <p class="small text-muted mb-3">1. Choose the building. 2. Click its spot on the picture. 3. Press Save position.</p>

                <div class="row g-2 align-items-end">
                    <div class="col-12 col-md-5">
                        <label for="building_id" class="form-label small mb-1">Building</label>
                        <select id="building_id" name="building_id" class="form-select" required>
                            <option value="">Choose...</option>
                            @foreach ($buildings as $building)
                                <option value="{{ $building['id'] }}" @selected(old('building_id') == $building['id'])>
                                    {{ $building['name'] }}{{ $building['x'] !== null ? ' (placed)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <input type="hidden" name="map_x" id="map_x">
                    <input type="hidden" name="map_y" id="map_y">

                    <div class="col-12 col-md-4"><div id="place-hint" class="small text-muted">Choose a building, then click the picture.</div></div>
                    <div class="col-12 col-md-3">
                        <button type="submit" id="place-save" class="btn btn-gradient w-100" disabled>Save position</button>
                    </div>
                </div>
            </div>
        </form>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <h2 class="h6 fw-bold">Replace the campus map</h2>
            <p class="small text-muted">
                Upload an updated map (SVG, PNG, JPG or WebP, up to 5 MB). It replaces the current map for everyone.
                Pins are saved as a position on the picture, so they stay in place when the new map has the same size
                and framing. If the framing changed, tick the box to remove all pins and place them again.
            </p>

            <form method="POST" action="{{ route('admin.map.upload') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-md-6">
                        <label for="map" class="form-label small mb-1">Map file</label>
                        <input id="map" type="file" name="map" accept=".svg,.png,.jpg,.jpeg,.webp,image/*" required class="form-control">
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="clear_pins" id="clear_pins" value="1">
                            <label class="form-check-label small" for="clear_pins">Remove all pins</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <button type="submit" class="btn btn-gradient w-100">Upload map</button>
                    </div>
                </div>
            </form>

            @if ($custom)
                <form method="POST" action="{{ route('admin.map.reset') }}" class="mt-3"
                      onsubmit="return confirm('Go back to the default campus map? The uploaded map will be removed.')">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-secondary">Use the default map again</button>
                </form>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Building</th>
                        <th class="text-center">Open</th>
                        <th class="text-center">Overdue</th>
                        <th class="text-center">Total</th>
                        <th>Map pin</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($buildings as $building)
                        <tr>
                            <td class="fw-semibold">
                                {{ $building['name'] }}
                                @unless ($building['active']) <span class="badge text-bg-secondary">Hidden</span> @endunless
                            </td>
                            <td class="text-center">{{ $building['open'] }}</td>
                            <td class="text-center">
                                @if ($building['overdue'] > 0)
                                    <span class="badge text-bg-danger">{{ $building['overdue'] }}</span>
                                @else
                                    0
                                @endif
                            </td>
                            <td class="text-center">{{ $building['total'] }}</td>
                            <td class="small">{{ $building['x'] !== null ? 'Placed' : 'Not placed' }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.locations.edit', $building['id']) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">No buildings yet. Add one under Locations.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
    (function () {
        const wrap = document.getElementById('campus-map');
        const img = document.getElementById('campus-map-img');

        if (!wrap || !img) { return; }

        const ghost = document.getElementById('map-ghost');
        const select = document.getElementById('building_id');
        const inputX = document.getElementById('map_x');
        const inputY = document.getElementById('map_y');
        const save = document.getElementById('place-save');
        const hint = document.getElementById('place-hint');
        const info = document.getElementById('pin-info');

        // ---- Zoom: the picture and its pins scale together ----------------------
        const levels = [100, 150, 200, 300, 400];
        let level = 0;
        const zoomLabel = document.getElementById('zoom-level');

        function zoom(change) {
            level = Math.min(levels.length - 1, Math.max(0, level + change));
            wrap.style.width = levels[level] + '%';
            zoomLabel.textContent = levels[level] + '%';
        }

        document.getElementById('zoom-in').addEventListener('click', function () { zoom(1); });
        document.getElementById('zoom-out').addEventListener('click', function () { zoom(-1); });
        zoomLabel.addEventListener('click', function () { zoom(-levels.length); });

        // ---- Click a pin: show its numbers (textContent only, never innerHTML) ----
        wrap.querySelectorAll('.map-pin').forEach(function (pin) {
            pin.addEventListener('click', function () {
                info.textContent = pin.dataset.name + ': ' + pin.dataset.open + ' open, '
                    + pin.dataset.overdue + ' overdue, ' + pin.dataset.total + ' in total.';
            });
        });

        // ---- Place a pin ---------------------------------------------------------
        function refresh() {
            save.disabled = !(select.value !== '' && inputX.value !== '' && inputY.value !== '');
            wrap.classList.toggle('is-placing', select.value !== '');
        }

        select.addEventListener('change', function () {
            inputX.value = '';
            inputY.value = '';
            ghost.style.display = 'none';
            hint.textContent = select.value ? 'Now click the building on the picture.' : 'Choose a building, then click the picture.';
            refresh();
        });

        img.addEventListener('click', function (event) {
            if (select.value === '') {
                hint.textContent = 'Choose a building first.';
                return;
            }

            const rect = img.getBoundingClientRect();
            const x = Math.min(100, Math.max(0, (event.clientX - rect.left) / rect.width * 100));
            const y = Math.min(100, Math.max(0, (event.clientY - rect.top) / rect.height * 100));

            inputX.value = x.toFixed(2);
            inputY.value = y.toFixed(2);

            ghost.style.left = x + '%';
            ghost.style.top = y + '%';
            ghost.style.display = 'block';

            hint.textContent = 'Spot chosen. Press Save position.';
            refresh();
        });

        refresh();
    })();
    </script>
@endpush
