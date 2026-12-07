@extends('admin.layout')
@section('page_title', 'Staff Calling Report')

@section('content')
<div class="container-fluid px-0">
    <div class="md-page-header">
        <div>
            <h2 class="md-page-title">Staff Calling Report (किसने कितनी कॉल की)</h2>
            <p class="md-page-subtitle">Per-staff calling totals, outcomes (Coming / Not Coming / Not Sure / No Answer), and call logs.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @if(!Auth::user()?->isReportViewer())
                <a href="{{ route('admin.calling.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-headset me-1"></i> Calling Desk
                </a>
            @endif
            <a href="{{ route('forms.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-table me-1"></i> Registrations Data
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.calling.report') }}" class="row g-3 align-items-end">
                @if($isSuperAdmin ?? Auth::user()?->isSuperAdmin())
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Event</label>
                        <select name="event_id" class="form-select form-select-sm">
                            <option value="all" {{ $selectedEventId === 'all' ? 'selected' : '' }}>All Events</option>
                            @foreach($events as $ev)
                                <option value="{{ $ev->id }}" {{ (string) $selectedEventId === (string) $ev->id ? 'selected' : '' }}>
                                    {{ $ev->title }}{{ $ev->is_active ? ' [Active]' : '' }}
                                </option>
                            @endforeach
                            <option value="legacy" {{ $selectedEventId === 'legacy' ? 'selected' : '' }}>Legacy / Old Data</option>
                        </select>
                    </div>
                @else
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Event (Current Active)</label>
                        <input type="text" class="form-control form-control-sm bg-light fw-semibold"
                               value="{{ $activeEvent?->title ?? 'No Active Event' }}" readonly>
                    </div>
                @endif

                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted">Unit (इकाई)</label>
                    <select name="department" class="form-select form-select-sm">
                        <option value="">All Units</option>
                        @foreach(\App\Models\User::ALL_DEPARTMENTS as $dKey => $dLabel)
                            <option value="{{ $dKey }}" {{ request('department') === $dKey ? 'selected' : '' }}>{{ $dLabel }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted">Call Result</label>
                    <select name="attendance_status" class="form-select form-select-sm">
                        <option value="">All Results</option>
                        <option value="COMING" {{ request('attendance_status') === 'COMING' ? 'selected' : '' }}>✅ Coming</option>
                        <option value="NOT_COMING" {{ request('attendance_status') === 'NOT_COMING' ? 'selected' : '' }}>❌ Not Coming</option>
                        <option value="NOT_SURE" {{ request('attendance_status') === 'NOT_SURE' ? 'selected' : '' }}>🤔 Not Sure</option>
                        <option value="CALL_NOT_RECEIVED" {{ request('attendance_status') === 'CALL_NOT_RECEIVED' ? 'selected' : '' }}>📵 Call Not Received</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted">From Date</label>
                    <input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted">To Date</label>
                    <input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}">
                </div>

                @if(request('staff_key'))
                    <input type="hidden" name="staff_key" value="{{ request('staff_key') }}">
                @endif

                <div class="col-md-1 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                </div>
                @if(request()->query())
                    <div class="col-12">
                        <a href="{{ route('admin.calling.report') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-x-circle me-1"></i> Reset All Filters
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <!-- Overall Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md">
            <div class="md-kpi-card text-center">
                <div class="text-uppercase text-muted fw-bold" style="font-size: 11px; letter-spacing: 0.05em;">Total Staff Calls</div>
                <div class="fs-3 fw-bold text-primary tabular-nums mt-1">{{ $overall['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="md-kpi-card text-center">
                <div class="text-uppercase text-muted fw-bold" style="font-size: 11px; letter-spacing: 0.05em;">✅ Coming</div>
                <div class="fs-3 fw-bold text-success tabular-nums mt-1">{{ $overall['coming'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="md-kpi-card text-center">
                <div class="text-uppercase text-muted fw-bold" style="font-size: 11px; letter-spacing: 0.05em;">❌ Not Coming</div>
                <div class="fs-3 fw-bold text-danger tabular-nums mt-1">{{ $overall['not_coming'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="md-kpi-card text-center">
                <div class="text-uppercase text-muted fw-bold" style="font-size: 11px; letter-spacing: 0.05em;">🤔 Not Sure</div>
                <div class="fs-3 fw-bold tabular-nums mt-1" style="color: #b06000;">{{ $overall['not_sure'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="md-kpi-card text-center">
                <div class="text-uppercase text-muted fw-bold" style="font-size: 11px; letter-spacing: 0.05em;">📵 No Answer</div>
                <div class="fs-3 fw-bold text-secondary tabular-nums mt-1">{{ $overall['call_not_received'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="md-kpi-card text-center">
                <div class="text-uppercase text-muted fw-bold" style="font-size: 11px; letter-spacing: 0.05em;">📞 Already Reg. Calls</div>
                <div class="fs-3 fw-bold text-info tabular-nums mt-1">{{ $overall['already_reg'] ?? 0 }}</div>
            </div>
        </div>
    </div>

    <!-- Per-Staff Summary Table -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-people-fill text-primary me-2"></i>Staff-Wise Calling Summary (किसने कितनी कॉल की और क्या परिणाम रहा)
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3 py-3">Staff / User Name</th>
                            <th class="px-3 py-3 text-center">Total Calls</th>
                            <th class="px-3 py-3 text-center">New Calls</th>
                            <th class="px-3 py-3 text-center">Already Reg.</th>
                            <th class="px-3 py-3 text-center">✅ Coming</th>
                            <th class="px-3 py-3 text-center">❌ Not Coming</th>
                            <th class="px-3 py-3 text-center">🤔 Not Sure</th>
                            <th class="px-3 py-3 text-center">📵 No Answer</th>
                            <th class="px-3 py-3 text-center">👥 Companions</th>
                            <th class="px-3 py-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($staffSummary as $row)
                            <tr class="{{ request('staff_key') === $row['key'] ? 'table-primary' : '' }}">
                                <td class="px-3 py-3">
                                    <div class="fw-bold text-dark">{{ $row['caller_name'] }}</div>
                                    <div class="small text-muted">
                                        <span class="badge bg-light text-dark border">{{ $row['role_label'] }}</span>
                                        @if($row['email'])
                                            <span class="ms-1">{{ $row['email'] }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <span class="badge bg-primary fs-6 px-3">{{ $row['total'] }}</span>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <span class="badge bg-light text-dark border">{{ $row['new_calls'] ?? 0 }}</span>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <span class="badge bg-info bg-opacity-10 text-info-emphasis border border-info">{{ $row['already_reg_calls'] ?? 0 }}</span>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <span class="badge bg-success bg-opacity-10 text-success fs-6 px-3">{{ $row['coming'] }}</span>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <span class="badge bg-danger bg-opacity-10 text-danger fs-6 px-3">{{ $row['not_coming'] }}</span>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <span class="badge bg-warning bg-opacity-25 text-dark fs-6 px-3">{{ $row['not_sure'] }}</span>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <span class="badge bg-secondary bg-opacity-25 text-dark fs-6 px-3">{{ $row['call_not_received'] }}</span>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <span class="badge bg-info text-dark">+{{ $row['companions'] }}</span>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <a href="{{ route('admin.calling.report', array_merge(request()->except('page'), ['staff_key' => $row['key']])) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-funnel me-1"></i>View Calls
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">No staff calling entries found for the selected filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Detailed Call Logs -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-list-check me-2 text-primary"></i>Detailed Call Logs
                @if(request('staff_key'))
                    <span class="badge bg-primary ms-2">Filtered by Staff</span>
                @endif
            </h5>
            @if(request('staff_key'))
                <a href="{{ route('admin.calling.report', request()->except(['staff_key', 'page'])) }}" class="btn btn-sm btn-outline-secondary">
                    Show All Staff Calls
                </a>
            @endif
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3">ID</th>
                            <th class="px-3">Called By (Staff)</th>
                            <th class="px-3">Member</th>
                            <th class="px-3">Phone</th>
                            <th class="px-3">Unit / Post</th>
                            <th class="px-3">Call Result</th>
                            <th class="px-3">Details / Reason</th>
                            <th class="px-3">Event</th>
                            <th class="px-3">Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($callingLogs as $log)
                            <tr>
                                <td class="px-3"><span class="badge bg-light text-dark">#{{ $log->id }}</span></td>
                                <td class="px-3 fw-semibold text-primary">
                                    @if(($log->filled_by ?? 'SELF') === 'OFFICE_STAFF')
                                        {{ $log->creator?->name ?: ($log->caller_name ?: '-') }}
                                    @endif
                                    @if($log->called_already_registered)
                                        <span class="badge bg-warning text-dark d-inline-block mt-1">
                                            📞 Already Reg. Follow-up ({{ $log->already_registered_called_by ?: 'Staff' }})
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3 fw-semibold">{{ $log->name }}</td>
                                <td class="px-3">{{ $log->phone }}</td>
                                <td class="px-3 small">
                                    {{ $log->department ?: 'N/A' }}
                                    @if($log->post)
                                        <span class="text-muted d-block">{{ $log->post }}</span>
                                    @endif
                                </td>
                                <td class="px-3">
                                    @php $st = $log->resolvedAttendanceStatus(); @endphp
                                    @if($st === 'COMING')
                                        <span class="badge bg-success">Coming</span>
                                        @if(($log->accompanying_count ?? 0) > 0)
                                            <span class="badge bg-info text-dark">+{{ $log->accompanying_count }}</span>
                                        @endif
                                    @elseif($st === 'NOT_SURE')
                                        <span class="badge bg-warning text-dark">Not Sure</span>
                                    @elseif($st === 'CALL_NOT_RECEIVED')
                                        <span class="badge bg-secondary">Call Not Received</span>
                                    @else
                                        <span class="badge bg-danger">Not Coming</span>
                                    @endif
                                </td>
                                <td class="px-3 small">
                                    {{ $log->non_attendance_reason ?: ($log->stay_arrangement ?: '-') }}
                                    @if(($log->accompanying_count ?? 0) > 0)
                                        <div class="text-muted mt-1">With: {{ $log->accompanyingSummary() }}</div>
                                    @endif
                                </td>
                                <td class="px-3 small text-muted">{{ $log->event->title ?? 'Legacy' }}</td>
                                <td class="px-3 small text-muted">{{ $log->created_at?->format('d M Y, h:i A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">No call logs found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($callingLogs->hasPages())
                <div class="p-3 border-top">
                    {{ $callingLogs->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
