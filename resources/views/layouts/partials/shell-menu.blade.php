@php
    // Real count of staff registrations waiting for approval (admins only).
    $pendingStaff = ($role === 'admin')
        ? \App\Models\User::role('staff')->where('registration_status', 'pending')->count()
        : 0;

    // "#" links are screens that are still being built.
    $menus = [
        'reporter' => [
            ['heading' => null, 'items' => [
                ['key' => 'dashboard', 'label' => 'Dashboard',  'icon' => 'bi-grid',       'href' => route('reporter.dashboard')],
                ['key' => 'reports',   'label' => 'My Reports', 'icon' => 'bi-list-check', 'href' => route('reporter.reports.index')],
                ['key' => 'profile',   'label' => 'Profile',    'icon' => 'bi-person',     'href' => route('profile.edit')],
            ]],
        ],
        'staff' => [
            ['heading' => null, 'items' => [
                ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'bi-grid',            'href' => route('staff.dashboard')],
                ['key' => 'tasks',     'label' => 'My Tasks',  'icon' => 'bi-clipboard-check', 'href' => route('staff.tasks.index')],
                ['key' => 'completed', 'label' => 'Completed', 'icon' => 'bi-check2-circle',   'href' => route('staff.tasks.index', ['view' => 'completed'])],
                ['key' => 'profile',   'label' => 'Profile',   'icon' => 'bi-person',          'href' => route('profile.edit')],
            ]],
        ],
        'admin' => [
            ['heading' => 'Overview', 'items' => [
                ['key' => 'dashboard', 'label' => 'Dashboard',  'icon' => 'bi-grid',              'href' => route('admin.dashboard')],
                ['key' => 'reports',   'label' => 'Reports',    'icon' => 'bi-file-earmark-text', 'href' => route('admin.reports.index')],
                ['key' => 'map',       'label' => 'Campus Map', 'icon' => 'bi-map',               'href' => route('admin.map.index')],
            ]],
            ['heading' => 'Workflow', 'items' => [
                ['key' => 'assignments', 'label' => 'Assignments',     'icon' => 'bi-person-lines-fill', 'href' => route('admin.reports.index', ['status' => 'assigned'])],
                ['key' => 'approvals',   'label' => 'Staff Approvals', 'icon' => 'bi-person-check',      'href' => route('admin.staff-approvals.index'), 'count' => $pendingStaff],
            ]],
            ['heading' => 'Insights', 'items' => [
                ['key' => 'recurring', 'label' => 'Recurring Issues', 'icon' => 'bi-arrow-repeat', 'href' => route('admin.recurring.index')],
                ['key' => 'exports',   'label' => 'Export Reports',   'icon' => 'bi-download',     'href' => route('admin.exports.index')],
                ['key' => 'logs',      'label' => 'Activity Logs',    'icon' => 'bi-journal-text', 'href' => route('admin.logs.index')],
            ]],
            ['heading' => 'Setup', 'items' => [
                ['key' => 'users',      'label' => 'Users',      'icon' => 'bi-people',   'href' => route('admin.users.index')],
                ['key' => 'categories', 'label' => 'Categories', 'icon' => 'bi-tags',     'href' => route('admin.categories.index')],
                ['key' => 'locations',  'label' => 'Locations',  'icon' => 'bi-geo-alt',  'href' => route('admin.locations.index')],
                ['key' => 'settings',   'label' => 'Settings',   'icon' => 'bi-gear',     'href' => route('admin.settings.edit')],
            ]],
        ],
    ];

    $groups = $menus[$role] ?? $menus['reporter'];
@endphp

<nav aria-label="Main menu">
    @foreach ($groups as $group)
        @if ($group['heading'])
            <div class="shell-section">{{ $group['heading'] }}</div>
        @endif

        @foreach ($group['items'] as $item)
            <a class="shell-link {{ $nav === $item['key'] ? 'is-active' : '' }}"
               href="{{ $item['href'] }}"
               @if ($nav === $item['key']) aria-current="page" @endif>
                <i class="bi {{ $item['icon'] }}"></i>
                <span>{{ $item['label'] }}</span>
                @if (!empty($item['count']))
                    <span class="shell-count">{{ $item['count'] }}</span>
                @endif
            </a>
        @endforeach
    @endforeach
</nav>
