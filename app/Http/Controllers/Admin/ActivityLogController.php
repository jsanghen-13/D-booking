<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'action'  => ['nullable', 'string', 'max:100'],
            'user_id' => ['nullable', 'integer'],
        ]);

        $logs = ActivityLog::with('user')
            ->when(! empty($filters['action']), fn ($q) => $q->where('action', $filters['action']))
            ->when(! empty($filters['user_id']), fn ($q) => $q->where('user_id', $filters['user_id']))
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.logs.index', [
            'role'    => 'admin',
            'logs'    => $logs,
            'filters' => $filters,
            'actions' => ActivityLog::query()->select('action')->distinct()->orderBy('action')->pluck('action'),
            'users'   => User::whereIn('id', ActivityLog::query()->select('user_id')->whereNotNull('user_id')->distinct())
                ->orderBy('name')->get(['id', 'name']),
        ]);
    }
}
