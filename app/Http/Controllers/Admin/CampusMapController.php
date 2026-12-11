<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Report;
use Illuminate\View\View;

class CampusMapController extends Controller
{
    public function index(): View
    {
        $locations = Location::query()
            ->get(['id', 'parent_id', 'type', 'name', 'latitude', 'longitude', 'is_active'])
            ->keyBy('id');

        // A report is filed against a building, floor or room. Walk up to the building.
        $buildingOf = function (int $id) use ($locations): ?int {
            $location = $locations->get($id);
            $steps    = 0;

            while ($location && $location->parent_id && $steps++ < 5) {
                $location = $locations->get($location->parent_id);
            }

            return $location?->id;
        };

        $closed = "'".implode("','", Report::CLOSED_STATUSES)."'";

        $rows = Report::query()
            ->selectRaw(
                "location_id, COUNT(*) AS total,
                 SUM(status NOT IN ($closed)) AS open_count,
                 SUM(status NOT IN ($closed) AND due_at IS NOT NULL AND due_at < ?) AS overdue_count",
                [now()->toDateTimeString()]
            )
            ->groupBy('location_id')
            ->get();

        $stats = [];
        foreach ($rows as $row) {
            $buildingId = $buildingOf((int) $row->location_id);

            if ($buildingId === null) {
                continue;
            }

            $stats[$buildingId]['total']   = ($stats[$buildingId]['total'] ?? 0) + (int) $row->total;
            $stats[$buildingId]['open']    = ($stats[$buildingId]['open'] ?? 0) + (int) $row->open_count;
            $stats[$buildingId]['overdue'] = ($stats[$buildingId]['overdue'] ?? 0) + (int) $row->overdue_count;
        }

        $buildings = $locations->where('type', 'building')->sortBy('name')->values()->map(fn ($b) => [
            'id'      => $b->id,
            'name'    => $b->name,
            'active'  => (bool) $b->is_active,
            'lat'     => $b->latitude !== null ? (float) $b->latitude : null,
            'lng'     => $b->longitude !== null ? (float) $b->longitude : null,
            'total'   => $stats[$b->id]['total'] ?? 0,
            'open'    => $stats[$b->id]['open'] ?? 0,
            'overdue' => $stats[$b->id]['overdue'] ?? 0,
        ]);

        return view('admin.map.index', [
            'role'      => 'admin',
            'buildings' => $buildings,
            'pins'      => $buildings->filter(fn ($b) => $b['lat'] !== null && $b['lng'] !== null)->values(),
        ]);
    }
}
