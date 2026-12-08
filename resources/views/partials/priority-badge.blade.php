@php
    $map = [
        'low'      => 'secondary',
        'medium'   => 'info',
        'high'     => 'warning',
        'critical' => 'danger',
    ];
@endphp
<span class="badge text-bg-{{ $map[$priority] ?? 'secondary' }}">{{ ucfirst($priority) }}</span>
