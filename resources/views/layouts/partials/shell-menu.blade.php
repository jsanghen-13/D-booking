@php
    // PLACEHOLDER menus. The "#" links become real routes in Phase 6.
    // 'count' badges are fake numbers until the features exist.
        // Real count of staff registrations waiting for approval (admins only).
    $pendingStaff = ($role === 'admin')
        ? \App\Models\User::role('staff')->where('registration_status', 'pending')->count()
        : 0;
    $menus = [
        'reporter' => [
            ['heading' => null, 'items' => [
                ['key' => 'dashboard', 'label' => 'Dashboard',  'icon' => 'bi-grid',       'href' => '#'],
                ['key' => 'reports',   'label' => 'My Reports', 'icon' => 'bi-list-check', 'href' => route('reporter.reports.index')],
                ['key' => 'profile',   'label' => 'Profile',    'icon' => 'bi-person',     'href' => '#'],
            ]],
        ],
        'staff' => [
            ['heading' => null, 'items' => [
                ['key' => 'dashboard', 'label' => 'Dashboard',  'icon' => 'bi-grid',       'href' => route('reporter.dashboard')],
                ['key' => 'tasks',     'label' => 'My Tasks',  'icon' => 'bi-clipboard-check', 'href' => '#'],
                ['key' => 'completed', 'label' => 'Completed', 'icon' => 'bi-check2-circle',   'href' => '#'],
                ['key' => 'profile',   'label' => 'Profile',   'icon' => 'bi-person',          'href' => '#'],
            ]],
        ],
        'admin' => [
            ['heading' => 'Overview', 'items' => [
                ['key' => 'dashboard', 'label' => 'Dashboard',  'icon' => 'bi-grid',              'href' => '#'],
                ['key' => 'reports',   'label' => 'Reports',    'icon' => 'bi-file-earmark-text', 'href' => route('admin.reports.index')],
                ['key' => 'map',       'label' => 'Campus Map', 'icon' => 'bi-map',               'href' => '#'],
            ]],
            ['heading' => 'Workflow', 'items' => [
                ['key' => 'assignments', 'label' => 'Assignments',     'icon' => 'bi-person-lines-fill', 'href' => '#'],
                ['key' => 'approvals',   'label' => 'Staff Approvals', 'icon' => 'bi-person-check',      'href' => route('admin.staff-approvals.index'), 'count' => $pendingStaff],
            ]],
            ['heading' => 'Insights', 'items' => [
                ['key' => 'recurring', 'label' => 'Recurring Issues', 'icon' => 'bi-arrow-repeat', 'href' => '#'],
                ['key' => 'exports',   'label' => 'Export Reports',   'icon' => 'bi-download',     'href' => '#'],
                ['key' => 'logs',      'label' => 'Activity Logs',    'icon' => 'bi-journal-text', 'href' => '#'],
            ]],
            ['heading' => 'Setup', 'items' => [
                ['key' => 'users',      'label' => 'Users',      'icon' => 'bi-people',   'href' => route('admin.users.index')],
                ['key' => 'categories', 'label' => 'Categories', 'icon' => 'bi-tags',     'href' => route('admin.categories.index')],
                ['key' => 'locations',  'label' => 'Locations',  'icon' => 'bi-geo-alt',  'href' => route('admin.locations.index')],
                ['key' => 'settings',   'label' => 'Settings',   'icon' => 'bi-gear',     'href' => '#'],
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
