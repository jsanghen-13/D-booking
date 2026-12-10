<?php

namespace App\Http\Controllers\Reporter;

use App\Services\NotificationService;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Location;
use App\Models\Report;
use App\Models\ReportAttachment;
use App\Models\Setting;
use App\Models\SlaConfiguration;
use App\Models\StatusHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection as SupportCollection;


class ReportController extends Controller
{
    private const MAX_PHOTOS   = 5;
    private const MAX_PHOTO_KB = 5120; // 5 MB

    /** My Reports: a reporter only ever sees their own. */
    public function index(Request $request): View
    {
        $reports = Report::where('reporter_id', $request->user()->id)
            ->with(['category', 'location.parent.parent'])
            ->latest()
            ->paginate(10);

        return view('reporter.reports.index', ['role' => 'reporter', 'reports' => $reports]);
    }

    public function create(): View
    {
        return view('reporter.reports.create', [
            'role'             => 'reporter',
            'categories'       => Category::active()->orderBy('name')->get(),
            'locations'        => $this->locationTree(),
            'anonymousEnabled' => Setting::isOn('anonymous_reporting_enabled'),
            'maxPhotos'        => self::MAX_PHOTOS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title'        => ['required', 'string', 'max:150'],
            'description'  => ['required', 'string', 'max:5000'],
            'category_id'  => ['required', Rule::exists('categories', 'id')->where('is_active', true)],
            'priority'     => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'building_id'  => ['required', Rule::exists('locations', 'id')->where('type', 'building')->where('is_active', true)],
            'floor_id'     => ['nullable', Rule::exists('locations', 'id')->where('type', 'floor')->where('is_active', true)],
            'room_id'      => ['nullable', Rule::exists('locations', 'id')->where('type', 'room')->where('is_active', true)],
            'is_anonymous' => ['nullable', 'boolean'],
            'photos'       => ['nullable', 'array', 'max:'.self::MAX_PHOTOS],
            'photos.*'     => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.self::MAX_PHOTO_KB],
        ], [
            'building_id.required' => 'Please choose the building.',
            'photos.max'           => 'You can attach up to '.self::MAX_PHOTOS.' photos.',
            'photos.*.image'       => 'Each file must be a photo.',
            'photos.*.mimes'       => 'Photos must be JPG, PNG or WebP.',
            'photos.*.max'         => 'Each photo must be 5 MB or smaller.',
            'photos.*.uploaded'    => 'A photo could not be uploaded. It may be too large.',
        ]);

        // The floor must be inside the building, and the room inside the floor.
        $buildingId = $data['building_id'];
        $floorId    = $data['floor_id'] ?? null;
        $roomId     = $data['room_id'] ?? null;

        if ($roomId && ! $floorId) {
            return back()->withInput()->withErrors(['floor_id' => 'Choose a floor before choosing a room.']);
        }
        if ($floorId && ! Location::where('id', $floorId)->where('parent_id', $buildingId)->exists()) {
            return back()->withInput()->withErrors(['floor_id' => 'That floor is not in the chosen building.']);
        }
        if ($roomId && ! Location::where('id', $roomId)->where('parent_id', $floorId)->exists()) {
            return back()->withInput()->withErrors(['room_id' => 'That room is not on the chosen floor.']);
        }

        $locationId = $roomId ?? $floorId ?? $buildingId;

        // Anonymous only counts when the administrator has enabled it.
        $anonymous = Setting::isOn('anonymous_reporting_enabled') && $request->boolean('is_anonymous');

        // SLA deadline from the administrator-editable placeholder hours.
        $hours = SlaConfiguration::where('priority', $data['priority'])->value('target_hours');
        $dueAt = $hours ? now()->addHours($hours) : null;

        $user = $request->user();

        $report = DB::transaction(function () use ($request, $data, $locationId, $anonymous, $dueAt, $user) {
            $report = new Report([
                'category_id'  => $data['category_id'],
                'location_id'  => $locationId,
                'title'        => $data['title'],
                'description'  => $data['description'],
                'priority'     => $data['priority'],
                'is_anonymous' => $anonymous,
            ]);

            // Server-controlled fields are set here, never from the form.
            $report->forceFill([
                'tracking_number' => 'TMP-'.Str::random(20), // replaced right below, once the id exists
                'reporter_id'     => $user->id,
                'status'          => 'submitted',
                'due_at'          => $dueAt,
            ])->save();

            $report->tracking_number = sprintf('CIRMS-%s-%06d', now()->format('Y'), $report->id);
            $report->save();

            StatusHistory::create([
                'report_id'   => $report->id,
                'from_status' => null,
                'to_status'   => 'submitted',
                'changed_by'  => $user->id,
                'comment'     => null,
            ]);

            foreach ($request->file('photos') ?? [] as $photo) {
                $mime = $photo->getMimeType() ?? 'image/jpeg';
                $size = $photo->getSize();
                $name = Str::limit($photo->getClientOriginalName(), 250, '');

                $path = $photo->store("reports/{$report->id}", 'public');

                ReportAttachment::create([
                    'report_id'     => $report->id,
                    'uploaded_by'   => $user->id,
                    'stage'         => 'report',
                    'file_path'     => $path,
                    'original_name' => $name,
                    'mime_type'     => $mime,
                    'size'          => $size,
                ]);
            }

            return $report;
        });

        ActivityLog::record('report.created', $report, ['tracking_number' => $report->tracking_number]);

        $notifications = app(NotificationService::class);
        $notifications->toUsers($user, "Your report {$report->tracking_number} was submitted.", $report);
        $notifications->toAdmins("New report {$report->tracking_number}: {$report->title}", $report);

        return redirect()
            ->route('reporter.reports.show', $report)
            ->with('status', "Report submitted. Your tracking number is {$report->tracking_number}.");
    }

    public function show(Request $request, Report $report): View
    {
        // Someone else's report looks exactly like a report that does not exist.
        abort_unless($report->reporter_id === $request->user()->id, 404);

        $report->load(['category', 'location.parent.parent', 'attachments', 'statusHistories.changer']);

        return view('reporter.reports.show', ['role' => 'reporter', 'report' => $report]);
    }

        /**
     * Duplicate detection: open reports that look like the one being written.
     * Called by the form while the reporter types. It never blocks submission.
     */
    public function similar(Request $request): JsonResponse
    {
        $data = $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'building_id' => ['required', 'integer', Rule::exists('locations', 'id')->where('type', 'building')],
            'floor_id'    => ['nullable', 'integer', 'exists:locations,id'],
            'room_id'     => ['nullable', 'integer', 'exists:locations,id'],
            'title'       => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        // Everything inside the chosen building: the building itself, its floors and rooms.
        $buildingId = (int) $data['building_id'];
        $floorIds   = Location::where('parent_id', $buildingId)->pluck('id');
        $roomIds    = Location::whereIn('parent_id', $floorIds)->pluck('id');
        $areaIds    = $floorIds->merge($roomIds)->push($buildingId)->all();

        $locationId = $data['room_id'] ?? $data['floor_id'] ?? $buildingId;
        $text       = trim(($data['title'] ?? '').' '.($data['description'] ?? ''));
        $hasText    = mb_strlen($text) >= 4;
        $hasCategory = ! empty($data['category_id']);

        if (! $hasText && ! $hasCategory) {
            return response()->json(['data' => []]);
        }

        $reports = Report::query()
            ->whereNotIn('status', ['resolved', 'closed', 'rejected'])
            ->whereIn('location_id', $areaIds)
            ->where(function ($query) use ($hasCategory, $hasText, $data, $locationId, $text) {
                if ($hasCategory) {
                    // Same category in exactly the same place.
                    $query->where(fn ($q) => $q->where('category_id', $data['category_id'])->where('location_id', $locationId));
                }

                if ($hasText) {
                    // Similar wording anywhere in the building (uses the fulltext index).
                    $query->orWhereRaw('MATCH(title, description) AGAINST (? IN NATURAL LANGUAGE MODE)', [$text]);
                }
            })
            ->with('location.parent.parent')
            ->latest()
            ->limit(5)
            ->get();

        $labels = [
            'submitted' => 'Submitted', 'under_review' => 'Under Review', 'assigned' => 'Assigned',
            'in_progress' => 'In Progress', 'on_hold' => 'On Hold', 'reopened' => 'Reopened',
        ];
        $userId = $request->user()->id;

        return response()->json([
            'data' => $reports->map(fn (Report $report) => [
                'tracking_number' => $report->tracking_number,
                'title'           => $report->title,
                'status'          => $labels[$report->status] ?? ucfirst(str_replace('_', ' ', $report->status)),
                'location'        => $report->location->fullName(),
                'date'            => $report->created_at->format('M j, Y'),
                'mine'            => $report->reporter_id === $userId,
                'url'             => $report->reporter_id === $userId ? route('reporter.reports.show', $report) : null,
            ])->values(),
        ]);
    }

    /** Active buildings with their active floors and rooms, for the dependent dropdowns. */
    private function locationTree(): array
    {
        return Location::where('type', 'building')
            ->where('is_active', true)
            ->with([
                'children'          => fn ($q) => $q->where('is_active', true)->orderBy('name'),
                'children.children' => fn ($q) => $q->where('is_active', true)->orderBy('name'),
            ])
            ->orderBy('name')
            ->get()
            ->map(fn ($building) => [
                'id'     => $building->id,
                'name'   => $building->name,
                'floors' => $building->children->map(fn ($floor) => [
                    'id'    => $floor->id,
                    'name'  => $floor->name,
                    'rooms' => $floor->children->map(fn ($room) => ['id' => $room->id, 'name' => $room->name])->values()->all(),
                ])->values()->all(),
            ])
            ->values()
            ->all();
    }
}
