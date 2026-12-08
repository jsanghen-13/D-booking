@extends('layouts.shell')

@section('title', 'Staff Approvals')
@section('subtitle', 'Review maintenance staff registrations.')
@section('nav', 'approvals')

@section('content')
    @if (session('status'))
        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="alert alert-info small" role="alert">
        <i class="bi bi-info-circle me-1"></i>
        Staff email addresses are not verified. Check each name and email before approving.
    </div>

    <ul class="nav nav-pills mb-3 gap-1">
        @foreach (['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
            <li class="nav-item">
                <a class="nav-link {{ $status === $key ? 'active' : '' }}"
                   href="{{ route('admin.staff-approvals.index', ['status' => $key]) }}">
                    {{ $label }} <span class="badge text-bg-light ms-1">{{ $counts[$key] }}</span>
                </a>
            </li>
        @endforeach
    </ul>

    @if ($staff->isEmpty())
        <div class="card"><div class="card-body text-muted">No {{ $status }} staff registrations.</div></div>
    @else
        <div class="card">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Registered</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($staff as $member)
                            <tr>
                                <td class="fw-semibold">{{ $member->name }}</td>
                                <td>{{ $member->email }}</td>
                                <td class="text-nowrap">{{ $member->created_at->format('M j, Y g:i A') }}</td>
                                <td>
                                    @if ($member->registration_status === 'approved')
                                        <span class="badge text-bg-success">Approved</span>
                                    @elseif ($member->registration_status === 'rejected')
                                        <span class="badge text-bg-danger">Rejected</span>
                                    @else
                                        <span class="badge text-bg-warning">Pending</span>
                                    @endif

                                    @if ($member->reviewed_at)
                                        <div class="small text-muted">
                                            by {{ $member->reviewer?->name ?? 'unknown' }},
                                            {{ $member->reviewed_at->format('M j, Y') }}
                                        </div>
                                    @endif

                                    @if ($member->registration_status === 'rejected' && $member->rejection_reason)
                                        <div class="small text-muted">Reason: {{ $member->rejection_reason }}</div>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    @if ($member->registration_status !== 'approved')
                                        <form method="POST" action="{{ route('admin.staff-approvals.approve', $member) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-gradient">Approve</button>
                                        </form>
                                    @endif

                                    @if ($member->registration_status === 'pending')
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal" data-bs-target="#reject-{{ $member->id }}">
                                            Reject
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">{{ $staff->links('pagination::bootstrap-5') }}</div>

        {{-- One reject dialog per pending row --}}
        @foreach ($staff as $member)
            @if ($member->registration_status === 'pending')
                <div class="modal fade" id="reject-{{ $member->id }}" tabindex="-1"
                     aria-labelledby="reject-title-{{ $member->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <form method="POST" action="{{ route('admin.staff-approvals.reject', $member) }}" class="modal-content">
                            @csrf
                            <div class="modal-header">
                                <h2 class="modal-title h5" id="reject-title-{{ $member->id }}">Reject {{ $member->name }}?</h2>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <label for="reason-{{ $member->id }}" class="form-label">Reason (the applicant will see this)</label>
                                <textarea id="reason-{{ $member->id }}" name="rejection_reason" rows="3"
                                          class="form-control" maxlength="500" required></textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-danger">Reject</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        @endforeach
    @endif
@endsection
