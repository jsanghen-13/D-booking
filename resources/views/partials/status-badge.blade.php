@php
    $map = [
        'submitted'    => ['Submitted', 'secondary'],
        'under_review' => ['Under Review', 'info'],
        'assigned'     => ['Assigned', 'primary'],
        'in_progress'  => ['In Progress', 'primary'],
        'on_hold'      => ['On Hold', 'warning'],
        'resolved'     => ['Resolved', 'success'],
        'closed'       => ['Closed', 'dark'],
        'rejected'     => ['Rejected', 'danger'],
        'reopened'     => ['Reopened', 'warning'],
    ];
    [$label, $color] = $map[$status] ?? [ucfirst(str_replace('_', ' ', $status)), 'secondary'];
@endphp
<span class="badge text-bg-{{ $color }}">{{ $label }}</span>
