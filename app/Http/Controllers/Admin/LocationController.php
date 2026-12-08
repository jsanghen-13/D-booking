<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LocationController extends Controller
{
    private const TYPES = ['building', 'floor', 'room'];

    // A floor sits under a building, a room under a floor. Buildings have no parent.
    private const PARENT_TYPE = ['floor' => 'building', 'room' => 'floor'];

    public function index(Request $request): View
    {
        $type = $request->query('type', 'building');
        abort_unless(in_array($type, self::TYPES, true), 404);

        $locations = Location::where('type', $type)
            ->with('parent.parent')
            ->withCount(['children', 'reports'])
            ->orderBy('parent_id')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $totals = Location::selectRaw('type, COUNT(*) AS total')->groupBy('type')->pluck('total', 'type')->all();

        return view('admin.locations.index', [
            'role'      => 'admin',
            'type'      => $type,
            'locations' => $locations,
            'counts'    => array_merge(['building' => 0, 'floor' => 0, 'room' => 0], $totals),
        ]);
    }

    public function create(Request $request): View
    {
        $type = $request->query('type', 'building');
        abort_unless(in_array($type, self::TYPES, true), 404);

        return view('admin.locations.create', [
            'role'     => 'admin',
            'location' => new Location(['type' => $type]),
            'parents'  => $this->parentOptions($type),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $type = $request->input('type');
        abort_unless(in_array($type, self::TYPES, true), 422);

        $data = $request->validate($this->rules($type), $this->messages());

        $location = Location::create([
            'type'      => $type,
            'parent_id' => $data['parent_id'] ?? null,
            'name'      => $data['name'],
            'latitude'  => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'qr_token'  => (string) Str::uuid(),   // printed inside the QR code later
            'is_active' => true,
        ]);

        ActivityLog::record('location.created', $location, ['type' => $type, 'name' => $location->name]);

        return redirect()
            ->route('admin.locations.index', ['type' => $type])
            ->with('status', ucfirst($type)." \"{$location->name}\" was created.");
    }

    public function edit(Location $location): View
    {
        return view('admin.locations.edit', [
            'role'     => 'admin',
            'location' => $location,
            'parents'  => $this->parentOptions($location->type, $location),
        ]);
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $data = $request->validate(
            $this->rules($location->type, $location) + ['is_active' => ['required', 'boolean']],
            $this->messages()
        );

        $active = (bool) $data['is_active'];
        $parent = isset($data['parent_id']) ? Location::find($data['parent_id']) : null;

        // Top-down rule: nothing can be active inside an inactive parent.
        if ($active && $parent && ! $parent->is_active) {
            return back()->withInput()->withErrors([
                'is_active' => "Activate \"{$parent->name}\" first, because this location is inside it.",
            ]);
        }

        $attributes = ['name' => $data['name'], 'is_active' => $active];

        if ($location->type === 'building') {
            $attributes['latitude']  = $data['latitude'] ?? null;
            $attributes['longitude'] = $data['longitude'] ?? null;
        } else {
            $attributes['parent_id'] = $data['parent_id'];
        }

        $cascaded = 0;

        DB::transaction(function () use ($location, $attributes, $active, &$cascaded) {
            $wasActive = $location->is_active;

            $location->update($attributes);

            // Deactivating a location also deactivates everything inside it.
            if ($wasActive && ! $active) {
                $ids = $this->descendantIds($location);
                $cascaded = $ids ? Location::whereIn('id', $ids)->update(['is_active' => false]) : 0;
            }
        });

        ActivityLog::record('location.updated', $location, [
            'changes'              => Arr::except($location->getChanges(), ['updated_at']),
            'deactivated_children' => $cascaded,
        ]);

        $message = ucfirst($location->type)." \"{$location->name}\" was updated.";
        if ($cascaded > 0) {
            $message .= " {$cascaded} location(s) inside it were deactivated too.";
        }

        return redirect()->route('admin.locations.index', ['type' => $location->type])->with('status', $message);
    }

    /** Validation rules. Buildings have no parent but may have coordinates; floors and rooms need a parent. */
    private function rules(string $type, ?Location $location = null): array
    {
        $parentType = self::PARENT_TYPE[$type] ?? null;
        $parentId   = request()->input('parent_id');

        $rules = [
            'name' => [
                'required', 'string', 'max:100',
                // The same name may not repeat inside the same parent (or among buildings).
                Rule::unique('locations', 'name')
                    ->where(fn ($q) => $parentType ? $q->where('parent_id', $parentId) : $q->whereNull('parent_id'))
                    ->ignore($location?->id),
            ],
        ];

        if ($parentType) {
            $rules['parent_id'] = ['required', Rule::exists('locations', 'id')->where('type', $parentType)];
        } else {
            $rules['latitude']  = ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'];
            $rules['longitude'] = ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'];
        }

        return $rules;
    }

    private function messages(): array
    {
        return [
            'name.unique'            => 'That name is already used in the same place.',
            'parent_id.required'     => 'Please choose where this belongs.',
            'parent_id.exists'       => 'That is not a valid choice.',
            'latitude.required_with' => 'Enter both latitude and longitude, or leave both empty.',
            'longitude.required_with' => 'Enter both latitude and longitude, or leave both empty.',
        ];
    }

    /** Options for the "belongs to" dropdown: active parents, plus the current parent when editing. */
    private function parentOptions(string $type, ?Location $current = null): Collection
    {
        $parentType = self::PARENT_TYPE[$type] ?? null;

        if (! $parentType) {
            return collect();
        }

        return Location::where('type', $parentType)
            ->where(function ($q) use ($current) {
                $q->where('is_active', true);

                if ($current?->parent_id) {
                    $q->orWhere('id', $current->parent_id);
                }
            })
            ->with('parent')
            ->orderBy('parent_id')
            ->orderBy('name')
            ->get();
    }

    /** Ids of everything inside a location (floors, then rooms). */
    private function descendantIds(Location $location): array
    {
        $all      = [];
        $frontier = [$location->id];

        while ($frontier) {
            $children = Location::whereIn('parent_id', $frontier)->pluck('id')->all();
            $all      = array_merge($all, $children);
            $frontier = $children;
        }

        return $all;
    }
}
