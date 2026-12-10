<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use App\Models\SlaConfiguration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    private const PRIORITIES = ['critical', 'high', 'medium', 'low'];

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'role'       => 'admin',
            'sla'        => SlaConfiguration::pluck('target_hours', 'priority')->all(),
            'anonymous'  => Setting::isOn('anonymous_reporting_enabled'),
            'priorities' => self::PRIORITIES,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = ['anonymous_reporting_enabled' => ['nullable', 'boolean']];

        foreach (self::PRIORITIES as $priority) {
            $rules["sla.$priority"] = ['required', 'integer', 'between:1,8760'];
        }

        $data = $request->validate($rules, [
            'sla.*.required' => 'Enter the target hours for every priority.',
            'sla.*.integer'  => 'Target hours must be a whole number.',
            'sla.*.between'  => 'Target hours must be between 1 and 8760 (one year).',
        ]);

        $before = SlaConfiguration::pluck('target_hours', 'priority')->all();

        foreach (self::PRIORITIES as $priority) {
            SlaConfiguration::updateOrCreate(['priority' => $priority], ['target_hours' => (int) $data['sla'][$priority]]);
        }

        $anonymous = $request->boolean('anonymous_reporting_enabled');
        Setting::write('anonymous_reporting_enabled', $anonymous ? '1' : '0');

        ActivityLog::record('settings.updated', null, [
            'sla_before'          => $before,
            'sla_after'           => $data['sla'],
            'anonymous_reporting' => $anonymous,
        ]);

        return back()->with('status', 'Settings saved.');
    }
}
