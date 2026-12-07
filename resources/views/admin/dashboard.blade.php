@extends('admin.layout')
@section('page_title', 'Dashboard Overview')

@section('content')
<div class="container-fluid px-0">
    <!-- Page Header -->
    <div class="md-page-header">
        <div>
            <h2 class="md-page-title">Enterprise Overview</h2>
            <p class="md-page-subtitle d-flex flex-wrap align-items-center gap-2">
                <span>Signed in as <strong class="text-dark">{{ $user?->name ?? 'Admin' }}</strong></span>
                <span class="md-chip md-chip-primary">{{ $user?->roleLabel() ?? 'Admin' }}</span>
                <span class="md-chip md-chip-neutral">{{ $user?->departmentsSummary() ?? 'All Units' }}</span>
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @if(!$user?->isReportViewer())
                <a href="{{ route('admin.calling.index') }}" class="btn btn-primary">
                    <i class="bi bi-headset me-1"></i> Office Calling Desk
                    <span class="badge bg-white text-primary ms-1 tabular-nums">{{ $officeCallingCount ?? 0 }}</span>
                </a>
            @endif
            @if($user?->canViewCallingReport())
                <a href="{{ route('admin.calling.report') }}" class="btn {{ $user?->isReportViewer() ? 'btn-primary' : 'btn-outline-secondary' }}">
                    <i class="bi bi-bar-chart-line me-1"></i> Staff Call Report
                </a>
            @endif
            @if($user?->isSuperAdmin())
                <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-award me-1"></i> Posts
                </a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-people me-1"></i> Users
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- KPI Metrics Grid -->
    @php $kpiCol = $user?->isSuperAdmin() ? 'col-sm-6 col-xl-3' : 'col-md-6'; @endphp
    <div class="row g-3 mb-4">
        <div class="{{ $kpiCol }}">
            <a href="{{ route('forms.index') }}" class="text-decoration-none">
                <div class="md-kpi-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="text-uppercase text-muted fw-bold" style="font-size: 11px; letter-spacing: 0.05em;">
                                {{ $user?->isSuperAdmin() ? 'Total Registrations (All)' : 'Current Event Registrations' }}
                            </div>
                            <div class="fs-2 fw-bold text-dark tabular-nums mt-1">{{ $totalRegistrations ?? 0 }}</div>
                        </div>
                        <div class="md-kpi-icon" style="background: #e8f0fe; color: #1a73e8;">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                    <div class="small text-primary fw-medium d-flex align-items-center justify-content-between pt-2 border-top">
                        <span>Open Data Grid</span>
                        <i class="bi bi-arrow-right"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="{{ $kpiCol }}">
            <a href="{{ $user?->isReportViewer() ? route('admin.calling.report') : route('admin.calling.index') }}" class="text-decoration-none">
                <div class="md-kpi-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="text-uppercase text-muted fw-bold" style="font-size: 11px; letter-spacing: 0.05em;">
                                {{ $user?->isReportViewer() ? 'Staff Calling Summary' : 'Office Calling Entries' }}
                            </div>
                            <div class="fs-2 fw-bold text-dark tabular-nums mt-1">{{ $officeCallingCount ?? 0 }}</div>
                        </div>
                        <div class="md-kpi-icon" style="background: #e6f4ea; color: #137333;">
                            <i class="bi bi-telephone-outbound-fill"></i>
                        </div>
                    </div>
                    <div class="small fw-medium d-flex align-items-center justify-content-between pt-2 border-top" style="color: #137333;">
                        <span>{{ $user?->isReportViewer() ? 'View Who Called How Many' : 'Open Calling Desk' }}</span>
                        <i class="bi bi-arrow-right"></i>
                    </div>
                </div>
            </a>
        </div>

        @if($user?->isSuperAdmin())
            <div class="col-sm-6 col-xl-3">
                <a href="{{ route('hotel.index') }}" class="text-decoration-none">
                    <div class="md-kpi-card">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <div class="text-uppercase text-muted fw-bold" style="font-size: 11px; letter-spacing: 0.05em;">
                                    कुल आवास स्थान (Hotels)
                                </div>
                                <div class="fs-2 fw-bold text-dark tabular-nums mt-1">{{ $totalHotels ?? 0 }}</div>
                            </div>
                            <div class="md-kpi-icon" style="background: #fef7e0; color: #b06000;">
                                <i class="bi bi-building-fill"></i>
                            </div>
                        </div>
                        <div class="small fw-medium d-flex align-items-center justify-content-between pt-2 border-top" style="color: #b06000;">
                            <span>View All Hotels</span>
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-sm-6 col-xl-3">
                <a href="{{ url('/admin/room-features-page') }}" class="text-decoration-none">
                    <div class="md-kpi-card">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <div class="text-uppercase text-muted fw-bold" style="font-size: 11px; letter-spacing: 0.05em;">
                                    Total Room Inventory
                                </div>
                                <div class="fs-2 fw-bold text-dark tabular-nums mt-1">{{ $totalRoomFeatures ?? 0 }}</div>
                            </div>
                            <div class="md-kpi-icon" style="background: #e0f2fe; color: #0284c7;">
                                <i class="bi bi-door-closed-fill"></i>
                            </div>
                        </div>
                        <div class="small fw-medium d-flex align-items-center justify-content-between pt-2 border-top" style="color: #0284c7;">
                            <span>View Room Features</span>
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </a>
            </div>
        @endif
    </div>

    <!-- Active Event & Registration Control Panels -->
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-calendar2-event text-primary me-2"></i>Active Event Configuration</span>
                    <span class="md-chip md-chip-neutral tabular-nums">Total Events: {{ $totalEvents ?? 0 }}</span>
                </div>
                <div class="card-body p-4">
                    @if(!empty($activeEvent))
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="md-chip md-chip-success">
                                        <span class="status-dot open"></span> Active Event
                                    </span>
                                    <span class="md-chip md-chip-primary tabular-nums">
                                        {{ $activeEventRegistrations ?? 0 }} Registrations
                                    </span>
                                </div>
                                <h5 class="fw-bold text-dark mb-1 mt-2">{{ $activeEvent->title }}</h5>
                                <div class="text-muted small d-flex flex-wrap gap-3">
                                    <span><i class="bi bi-geo-alt me-1"></i>{{ $activeEvent->location ?: 'N/A' }}</span>
                                    <span><i class="bi bi-calendar3 me-1"></i>{{ $activeEvent->display_date ?: ($activeEvent->start_date->format('d M Y') . ' - ' . $activeEvent->end_date->format('d M Y')) }}</span>
                                    <span class="tabular-nums"><i class="bi bi-clock-history me-1"></i>Window: {{ $activeEvent->reg_min_date->format('d M') }} – {{ $activeEvent->reg_max_date->format('d M Y') }}</span>
                                </div>
                            </div>
                            @if($user?->isSuperAdmin())
                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="{{ route('admin.events.edit', $activeEvent->id) }}" class="btn btn-outline-primary">
                                        <i class="bi bi-pencil-square me-1"></i> Edit Event, Modal & Home
                                    </a>
                                    <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">
                                        All Events
                                    </a>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-muted">No active event configured yet.</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-broadcast text-primary me-2"></i>Public Form Status</span>
                    <span class="md-chip {{ $registrationStatus === 'open' ? 'md-chip-success' : 'md-chip-danger' }}">
                        <span class="status-dot {{ $registrationStatus === 'open' ? 'open' : 'closed' }}"></span>
                        {{ ucfirst($registrationStatus) }}
                    </span>
                </div>
                <div class="card-body p-4 d-flex flex-column justify-content-between gap-3">
                    <p class="text-muted small mb-0">
                        Controls public access to <code>/form</code> and the Office Calling Desk for the current active event.
                    </p>
                    @if($user?->isSuperAdmin())
                        <form action="{{ route('admin.toggle.registration') }}" method="POST" class="m-0">
                            @csrf
                            @if($registrationStatus === 'open')
                                <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Are you sure you want to CLOSE registrations?')">
                                    <i class="bi bi-slash-circle me-1"></i> Close Registration
                                </button>
                            @else
                                <button type="submit" class="btn btn-primary w-100" onclick="return confirm('Are you sure you want to OPEN registrations?')">
                                    <i class="bi bi-check-circle me-1"></i> Open Registration
                                </button>
                            @endif
                        </form>
                    @else
                        <div class="small text-muted border rounded p-2 bg-light">
                            Only Super Admin can change registration status.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
