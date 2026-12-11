@extends('layouts.shell')

@section('title', 'Campus Map')
@section('subtitle', 'Where reports are coming from, by building.')
@section('nav', 'map')

@section('content')
    {{-- Leaflet stylesheet (loaded from a CDN, so viewing the map needs internet) --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    @if ($pins->isEmpty())
        <div class="alert alert-info" role="alert">
            No building has coordinates yet. Open <strong>Locations</strong>, edit a building, and enter its
            latitude and longitude. The map will then show it.
        </div>
    @else
        <div class="card mb-3">
            <div class="card-body">
                <div id="campus-map" style="height: 28rem; isolation: isolate;" class="rounded border"></div>
                <div class="small text-muted mt-2">
                    <span style="color:#2E7D4F;">&#9679;</span> no open reports
                    &nbsp;<span style="color:#F59F00;">&#9679;</span> open reports
                    &nbsp;<span style="color:#C92A2A;">&#9679;</span> has overdue reports.
                    Click a marker for the numbers.
                </div>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Building</th>
                        <th class="text-center">Open</th>
                        <th class="text-center">Overdue</th>
                        <th class="text-center">Total</th>
                        <th>Coordinates</th>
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
                            <td class="small text-muted text-nowrap">
                                {{ $building['lat'] !== null ? $building['lat'].', '.$building['lng'] : 'Not set' }}
                            </td>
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

@if ($pins->isNotEmpty())
    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
        (function () {
            const pins = @json($pins);
            const element = document.getElementById('campus-map');

            if (!element || typeof L === 'undefined') {
                return; // the table below still shows the numbers
            }

            const map = L.map(element);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // Popups are built with textContent, never innerHTML, because building names are typed by users.
            function popup(pin) {
                const box = document.createElement('div');
                const title = document.createElement('strong');
                title.textContent = pin.name;
                box.append(title);

                [['Open reports', pin.open], ['Overdue', pin.overdue], ['Total reports', pin.total]].forEach(function (row) {
                    const line = document.createElement('div');
                    line.textContent = row[0] + ': ' + row[1];
                    box.append(line);
                });

                return box;
            }

            pins.forEach(function (pin) {
                const color = pin.overdue > 0 ? '#C92A2A' : (pin.open > 0 ? '#F59F00' : '#2E7D4F');

                L.circleMarker([pin.lat, pin.lng], {
                    radius: 12, color: '#ffffff', weight: 2, fillColor: color, fillOpacity: 0.95
                }).addTo(map).bindPopup(popup(pin));
            });

            if (pins.length === 1) {
                map.setView([pins[0].lat, pins[0].lng], 17);
            } else {
                map.fitBounds(L.latLngBounds(pins.map(function (p) { return [p.lat, p.lng]; })), { padding: [40, 40] });
            }
        })();
        </script>
    @endpush
@endif
