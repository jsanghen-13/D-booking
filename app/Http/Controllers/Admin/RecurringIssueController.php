<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RecurringIssueController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'days' => ['nullable', Rule::in(['30', '90', '365', '0'])],
            'min'  => ['nullable', 'integer', 'between:2,50'],
        ]);

        $days = (int) ($data['days'] ?? 90);
        $min  = (int) ($data['min'] ?? 2);

        // The same category reported again and again at the same place.
        $query = Report::query()
            ->selectRaw('category_id, location_id, COUNT(*) AS total, MAX(created_at) AS last_reported')
            ->groupBy('category_id', 'location_id')
            ->havingRaw('COUNT(*) >= ?', [$min])
            ->orderByDesc('total')
            ->orderByDesc('last_reported')
            ->limit(50);

        if ($days > 0) {
            $query->where('created_at', '>=', now()->subDays($days));
        }

        return view('admin.recurring.index', [
            'role' => 'admin',
            'rows' => $query->with(['category', 'location.parent.parent'])->get(),
            'days' => $days,
            'min'  => $min,
        ]);
    }
}
