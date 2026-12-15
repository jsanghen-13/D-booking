<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Location;
use App\Models\Report;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CampusMapController extends Controller
{
    private const SETTING_KEY = 'campus_map_path';          // set only when an admin has uploaded a map
    private const DEFAULT_MAP = 'images/campus-map-default.svg';
    private const FOLDER      = 'campus-map';

    // Content an uploaded SVG may not contain: scripts, embedded objects, event handlers, external references.
    private const UNSAFE_SVG = '/<script|<foreignObject|<iframe|<embed|<object|\son[a-z]+\s*=|javascript:|<!ENTITY|<!DOCTYPE[^>]*\[|href\s*=\s*["\']\s*(?!#)|url\(\s*["\']?\s*(?!#)|@import/i';

    public function index(): View
    {
        $locations = Location::query()
            ->get(['id', 'parent_id', 'type', 'name', 'map_x', 'map_y', 'is_active'])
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

        $buildings = $locations->where('type', 'building')->sortBy('name')->values()->map(function ($b) use ($stats) {
            $s = $stats[$b->id] ?? ['total' => 0, 'open' => 0, 'overdue' => 0];

            return [
                'id'      => $b->id,
                'name'    => $b->name,
                'active'  => (bool) $b->is_active,
                'x'       => $b->map_x !== null ? (float) $b->map_x : null,
                'y'       => $b->map_y !== null ? (float) $b->map_y : null,
                'total'   => $s['total'],
                'open'    => $s['open'],
                'overdue' => $s['overdue'],
                // grey = hidden building, red = has overdue, amber = has open reports, green = none open
                'color'   => ! $b->is_active ? '#6C757D' : ($s['overdue'] > 0 ? '#C92A2A' : ($s['open'] > 0 ? '#F59F00' : '#2E7D4F')),
            ];
        });

        return view('admin.map.index', [
            'role'      => 'admin',
            'buildings' => $buildings,
            'pins'      => $buildings->filter(fn ($b) => $b['x'] !== null && $b['y'] !== null)->values(),
            'mapUrl'    => $this->mapUrl(),
            'custom'    => $this->customPath() !== null,
        ]);
    }

    /** Saves where a building sits on the campus picture (percent of width and height). */
    public function place(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'building_id' => ['required', Rule::exists('locations', 'id')->where('type', 'building')],
            'map_x'       => ['required', 'numeric', 'between:0,100'],
            'map_y'       => ['required', 'numeric', 'between:0,100'],
        ], [
            'building_id.required' => 'Choose a building first.',
            'map_x.required'       => 'Click the building on the picture first.',
            'map_y.required'       => 'Click the building on the picture first.',
        ]);

        $building = Location::findOrFail($data['building_id']);

        // forceFill: the map position is not mass-assignable on the model.
        $building->forceFill([
            'map_x' => round((float) $data['map_x'], 2),
            'map_y' => round((float) $data['map_y'], 2),
        ])->save();

        ActivityLog::record('location.map_position_set', $building, ['x' => $building->map_x, 'y' => $building->map_y]);

        return back()->with('status', "\"{$building->name}\" was placed on the map.");
    }

    /** Replaces the campus map with an uploaded picture. */
    public function upload(Request $request): RedirectResponse
    {
        $request->validate([
            'map'        => ['required', 'file', 'max:5120'],
            'clear_pins' => ['nullable', 'boolean'],
        ], [
            'map.required' => 'Choose a map file first.',
            'map.max'      => 'The map file must be 5 MB or smaller.',
            'map.uploaded' => 'The map could not be uploaded. It may be too large.',
        ]);

        $file      = $request->file('map');
        $extension = $this->verifiedExtension($file);

        // The stored name is generated here. The uploaded file name is never used.
        $name = 'map-'.now()->format('YmdHis').'-'.Str::random(6).'.'.$extension;
        $path = $file->storeAs(self::FOLDER, $name, 'public');

        $old = Setting::read(self::SETTING_KEY);
        Setting::write(self::SETTING_KEY, $path);
        $this->deleteUploaded($old);

        $cleared = 0;
        if ($request->boolean('clear_pins')) {
            $cleared = Location::where('type', 'building')->update(['map_x' => null, 'map_y' => null]);
        }

        ActivityLog::record('campus_map.replaced', null, ['file' => $name, 'pins_cleared' => $cleared]);

        return back()->with('status', 'The campus map was replaced.'.($cleared ? " {$cleared} pins were removed. Place the buildings again." : ''));
    }

    /** Goes back to the map that ships with the system. */
    public function reset(): RedirectResponse
    {
        $old = Setting::read(self::SETTING_KEY);

        Setting::write(self::SETTING_KEY, null);
        $this->deleteUploaded($old);

        ActivityLog::record('campus_map.reset');

        return back()->with('status', 'The default campus map is in use again.');
    }

    /** Checks the file really is a picture, and returns the extension we will store it under. */
    private function verifiedExtension(UploadedFile $file): string
    {
        $path = $file->getRealPath();

        if (strtolower($file->getClientOriginalExtension()) === 'svg') {
            $svg = (string) file_get_contents($path);

            if (! preg_match('/<svg[\s>]/i', $svg)) {
                $this->fail('This file is not a valid SVG.');
            }
            if (preg_match(self::UNSAFE_SVG, $svg)) {
                $this->fail('This SVG contains content that is not allowed (scripts, external links or embedded objects). Export a plain SVG.');
            }

            return 'svg';
        }

        $info  = @getimagesize($path);
        $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];

        if (! $info || ! isset($types[$info[2]])) {
            $this->fail('The map must be an SVG, PNG, JPG or WebP picture.');
        }

        return $types[$info[2]];
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['map' => $message]);
    }

    /** The uploaded map's path, only when an admin uploaded one and the file still exists. */
    private function customPath(): ?string
    {
        $path = Setting::read(self::SETTING_KEY);

        return $path && Storage::disk('public')->exists($path) ? $path : null;
    }

    private function mapUrl(): ?string
    {
        if ($path = $this->customPath()) {
            return asset('storage/'.$path).'?v='.Storage::disk('public')->lastModified($path);
        }

        $default = public_path(self::DEFAULT_MAP);

        return is_file($default) ? asset(self::DEFAULT_MAP).'?v='.filemtime($default) : null;
    }

    /** Only ever deletes files this feature stored itself. */
    private function deleteUploaded(?string $path): void
    {
        if ($path && Str::startsWith($path, self::FOLDER.'/') && ! Str::contains($path, '..')) {
            Storage::disk('public')->delete($path);
        }
    }
}
