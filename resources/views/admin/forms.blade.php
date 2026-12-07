@extends('admin.layout')
@section('page_title', 'Registrations Data Grid')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Section -->
    <div class="md-page-header">
        <div>
            <h2 class="md-page-title">Registrations Data</h2>
            <p class="md-page-subtitle">Filter, inspect, allot accommodation, and export registration records.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <!-- Column Visibility Dropdown -->
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="columnToggle" data-bs-toggle="dropdown">
                    <i class="bi bi-layout-three-columns me-1"></i> Columns
                </button>
                <ul class="dropdown-menu dropdown-menu-end p-3" style="min-width: 250px;">
                    <li class="mb-2">
                        <div class="form-check">
                            <input class="form-check-input column-toggle" type="checkbox" id="col-id" checked data-column="id">
                            <label class="form-check-label" for="col-id">ID</label>
                        </div>
                    </li>
                    <li class="mb-2">
                        <div class="form-check">
                            <input class="form-check-input column-toggle" type="checkbox" id="col-event" checked data-column="event">
                            <label class="form-check-label" for="col-event">Event</label>
                        </div>
                    </li>
                    <li class="mb-2">
                        <div class="form-check">
                            <input class="form-check-input column-toggle" type="checkbox" id="col-filled-by" checked data-column="filled-by">
                            <label class="form-check-label" for="col-filled-by">Filled By</label>
                        </div>
                    </li>
                    <li class="mb-2">
                        <div class="form-check">
                            <input class="form-check-input column-toggle" type="checkbox" id="col-name" checked data-column="name">
                            <label class="form-check-label" for="col-name">Name</label>
                        </div>
                    </li>
                    <li class="mb-2">
                        <div class="form-check">
                            <input class="form-check-input column-toggle" type="checkbox" id="col-father-name" checked data-column="father-name">
                            <label class="form-check-label" for="col-father-name">Father's Name</label>
                        </div>
                    </li>
                    <li class="mb-2">
                        <div class="form-check">
                            <input class="form-check-input column-toggle" type="checkbox" id="col-phone" checked data-column="phone">
                            <label class="form-check-label" for="col-phone">Phone</label>
                        </div>
                    </li>
                    <li class="mb-2">
                        <div class="form-check">
                            <input class="form-check-input column-toggle" type="checkbox" id="col-dept" checked data-column="department">
                            <label class="form-check-label" for="col-dept">Department</label>
                        </div>
                    </li>
                    <li class="mb-2">
                        <div class="form-check">
                            <input class="form-check-input column-toggle" type="checkbox" id="col-post" checked data-column="post">
                            <label class="form-check-label" for="col-post">Post</label>
                        </div>
                    </li>
                    <li class="mb-2">
                        <div class="form-check">
                            <input class="form-check-input column-toggle" type="checkbox" id="col-coming" checked data-column="coming">
                            <label class="form-check-label" for="col-coming">Coming</label>
                        </div>
                    </li>
                    <li class="mb-2">
                        <div class="form-check">
                            <input class="form-check-input column-toggle" type="checkbox" id="col-companions" checked data-column="companions">
                            <label class="form-check-label" for="col-companions">With Companions</label>
                        </div>
                    </li>
                    <li class="mb-2">
                        <div class="form-check">
                            <input class="form-check-input column-toggle" type="checkbox" id="col-accommodation" checked data-column="accommodation">
                            <label class="form-check-label" for="col-accommodation">Accommodation</label>
                        </div>
                    </li>
                    <li class="mb-2">
                        <div class="form-check">
                            <input class="form-check-input column-toggle" type="checkbox" id="col-dates" checked data-column="dates">
                            <label class="form-check-label" for="col-dates">Check-In / Out</label>
                        </div>
                    </li>
                    <li class="mb-2">
                        <div class="form-check">
                            <input class="form-check-input column-toggle" type="checkbox" id="col-actions" checked data-column="actions">
                            <label class="form-check-label" for="col-actions">Actions</label>
                        </div>
                    </li>
                </ul>
            </div>
            <a href="{{ route('forms.export', request()->all()) }}" class="btn btn-gradient-success px-4">
                <i class="bi bi-download me-2"></i> Download Excel
            </a>
            <a href="{{ route('forms.export.detail', request()->all()) }}" class="btn btn-gradient-info px-4">
                <i class="bi bi-file-earmark-spreadsheet me-2"></i> Detail Report
            </a>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-funnel text-primary me-2"></i>Filter Records</span>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('forms.index') }}" id="filterForm">
                <div class="row g-3">
                    <!-- Event Filter (Super Admin can see all events & legacy; other users see current active event only) -->
                    @if($isSuperAdmin ?? Auth::user()?->isSuperAdmin())
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-muted">Event</label>
                            <select name="event_id" class="form-select form-select-sm">
                                <option value="">All Events (सभी डेटा)</option>
                                @foreach($events ?? [] as $ev)
                                    <option value="{{ $ev->id }}" {{ (string) request('event_id') === (string) $ev->id ? 'selected' : '' }}>
                                        {{ $ev->title }} ({{ $ev->start_date->format('d M Y') }}){{ $ev->is_active ? ' [Active]' : '' }}
                                    </option>
                                @endforeach
                                @if(($legacyCount ?? 0) > 0)
                                    <option value="legacy" {{ request('event_id') === 'legacy' ? 'selected' : '' }}>
                                        Previous / Legacy Data ({{ $legacyCount }})
                                    </option>
                                @endif
                            </select>
                        </div>
                    @else
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-muted">Event (Current Active)</label>
                            <input type="text" class="form-control form-control-sm bg-light fw-semibold"
                                   value="{{ $activeEvent?->title ?? 'No Active Event' }}" readonly>
                        </div>
                    @endif

                    <!-- Name Filter -->
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Name</label>
                        <input type="text" name="name" class="form-control form-control-sm" 
                               placeholder="Search by name..." 
                               value="{{ request('name') }}">
                    </div>

                    <!-- Phone Filter -->
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Phone</label>
                        <input type="text" name="phone" class="form-control form-control-sm" 
                               placeholder="Search by phone..." 
                               value="{{ request('phone') }}">
                    </div>

                    <!-- Department Filter -->
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Department</label>
                        <select name="department" class="form-select form-select-sm">
                            <option value="">All Allowed</option>
                            @foreach($allowedDepartments ?? ['SHRI SANGH', 'MAHILA SAMITI', 'YUVA SANGH'] as $deptKey)
                                <option value="{{ $deptKey }}" {{ request('department') == $deptKey ? 'selected' : '' }}>
                                    {{ \App\Models\User::ALL_DEPARTMENTS[$deptKey] ?? $deptKey }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Post Filter -->
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Post</label>
                        <select name="post" class="form-select form-select-sm">
                            <option value="">All</option>
                            @foreach(($posts ?? \App\Models\Post::orderBy('sort_order')->orderBy('id')->get()) as $postItem)
                                <option value="{{ $postItem->value }}" {{ request('post') == $postItem->value ? 'selected' : '' }}>
                                    {{ $postItem->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Coming Status Filter -->
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Attendance / Call Status</label>
                        <select name="attendance_status" class="form-select form-select-sm">
                            <option value="">All</option>
                            <option value="COMING" {{ request('attendance_status') == 'COMING' ? 'selected' : '' }}>✅ Coming (हाँ)</option>
                            <option value="NOT_COMING" {{ request('attendance_status') == 'NOT_COMING' ? 'selected' : '' }}>❌ Not Coming (नहीं)</option>
                            <option value="NOT_SURE" {{ request('attendance_status') == 'NOT_SURE' ? 'selected' : '' }}>🤔 Not Sure (अनिश्चित)</option>
                            <option value="CALL_NOT_RECEIVED" {{ request('attendance_status') == 'CALL_NOT_RECEIVED' ? 'selected' : '' }}>📵 Call Not Received</option>
                        </select>
                    </div>

                    <!-- Filled By Filter -->
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Filled By</label>
                        <select name="filled_by" class="form-select form-select-sm">
                            <option value="">All</option>
                            <option value="SELF" {{ request('filled_by') == 'SELF' ? 'selected' : '' }}>👤 Self (स्वयं)</option>
                            <option value="OFFICE_STAFF" {{ request('filled_by') == 'OFFICE_STAFF' ? 'selected' : '' }}>📞 Office Calling Staff</option>
                        </select>
                    </div>

                    <!-- Already Registered Call Flag Filter -->
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Called (Already Reg.)</label>
                        <select name="called_already_registered" class="form-select form-select-sm">
                            <option value="">All</option>
                            <option value="1" {{ request('called_already_registered') === '1' ? 'selected' : '' }}>📞 Flagged (Called Already Reg.)</option>
                            <option value="0" {{ request('called_already_registered') === '0' ? 'selected' : '' }}>Not Flagged</option>
                        </select>
                    </div>

                    <!-- Accommodation Filter -->
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Accommodation</label>
                        <select name="accommodation" class="form-select form-select-sm">
                            <option value="">All</option>
                            <option value="SANGH KI VYAVASTA" {{ request('accommodation') == 'SANGH KI VYAVASTA' ? 'selected' : '' }}>संघ की व्यवस्था</option>
                            <option value="SWAM KI VYAWASTA" {{ request('accommodation') == 'SWAM KI VYAWASTA' ? 'selected' : '' }}>स्वयं की व्यवस्था</option>
                        </select>
                    </div>

                    <!-- Check-in Date Filter -->
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Check-In From</label>
                        <input type="date" name="check_in_date" class="form-control form-control-sm" 
                               value="{{ request('check_in_date') }}">
                    </div>

                    <!-- Check-out Date Filter -->
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Check-Out Until</label>
                        <input type="date" name="check_out_date" class="form-control form-control-sm" 
                               value="{{ request('check_out_date') }}">
                    </div>

                    <!-- Filter Buttons -->
                    <div class="col-12">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-sm btn-gradient-primary px-4">
                                <i class="bi bi-search me-1"></i> Apply Filters
                            </button>
                            <a href="{{ route('forms.index') }}" class="btn btn-sm btn-outline-secondary px-4">
                                <i class="bi bi-x-circle me-1"></i> Clear Filters
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div style="overflow-x: auto;">
                <table class="table table-hover align-middle mb-0 modern-table">
                    <thead>
                        <tr>
                            <th class="px-3 py-3 col-id" style="width: 60px;">ID</th>
                            <th class="px-3 py-3 col-event" style="width: 150px;">Event</th>
                            <th class="px-3 py-3 col-filled-by" style="width: 130px;">Filled By</th>
                            <th class="px-3 py-3 col-name" style="width: 180px;">Name</th>
                            <th class="px-3 py-3 col-father-name" style="width: 180px;">Father's Name</th>
                            <th class="px-3 py-3 col-phone" style="width: 120px;">Phone</th>
                            <th class="px-3 py-3 col-department" style="width: 100px;">Department</th>
                            <th class="px-3 py-3 col-post" style="width: 100px;">Post</th>
                            <th class="px-3 py-3 col-coming" style="width: 80px;">Coming</th>
                            <th class="px-3 py-3 col-companions" style="width: 150px;">Companions</th>
                            <th class="px-3 py-3 col-accommodation" style="width: 120px;">Accommodation</th>
                            <th class="px-3 py-3 col-dates" style="width: 140px;">Check-In / Out</th>
                            <th class="px-3 py-3 text-center col-actions" style="width: auto;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($forms as $form)
                            <tr>
                                <td class="px-3 py-3 col-id">
                                    <span class="badge bg-light text-dark fw-semibold">#{{ $form->id }}</span>
                                </td>
                                <td class="px-3 py-3 col-event">
                                    @if($form->event)
                                        <span class="badge bg-info-soft text-dark text-wrap text-start">{{ Str::limit($form->event->title, 28) }}</span>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-25 text-dark">Legacy / Old</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 col-filled-by">
                                    @if(($form->filled_by ?? 'SELF') === 'OFFICE_STAFF')
                                        <span class="badge bg-primary bg-opacity-10 text-primary">
                                            <i class="bi bi-telephone-outbound me-1"></i>Office Staff
                                        </span>
                                        @if($form->caller_name)
                                            <small class="d-block text-muted mt-1">{{ $form->caller_name }}</small>
                                        @endif
                                    @else
                                        <span class="badge bg-light text-dark border">Self</span>
                                    @endif
                                    @if($form->called_already_registered)
                                        <span class="badge bg-warning text-dark d-block mt-1" title="Called by {{ $form->already_registered_called_by }} {{ $form->already_registered_call_note ? ': ' . $form->already_registered_call_note : '' }}">
                                            📞 Already Reg.
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 col-name">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-2">
                                            {{ strtoupper(substr($form->name, 0, 1)) }}
                                        </div>
                                        <span class="fw-semibold text-truncate" style="max-width: 150px;">{{ $form->name }}</span>
                                    </div>
                                </td>
                                <td class="px-3 py-3 col-father-name">
                                    <small>{{ $form->father_name ?? 'N/A' }}</small>
                                </td>
                                <td class="px-3 py-3 col-phone">
                                    <i class="bi bi-telephone text-muted me-1"></i>
                                    <small>{{ $form->phone }}</small>
                                </td>
                                <td class="px-3 py-3 col-department"><small>{{ $form->department }}</small></td>
                                <td class="px-3 py-3 col-post"><small>{{ $form->post }}</small></td>
                                <td class="px-3 py-3 col-coming">
                                    @php $attStatus = $form->resolvedAttendanceStatus(); @endphp
                                    @if($attStatus === 'COMING')
                                        <span class="badge bg-success-soft text-success">
                                            <i class="bi bi-check-circle me-1"></i>Yes
                                        </span>
                                    @elseif($attStatus === 'NOT_SURE')
                                        <span class="badge bg-warning bg-opacity-25 text-dark">
                                            <i class="bi bi-question-circle me-1"></i>Not Sure
                                        </span>
                                    @elseif($attStatus === 'CALL_NOT_RECEIVED')
                                        <span class="badge bg-secondary bg-opacity-25 text-dark">
                                            <i class="bi bi-telephone-x me-1"></i>No Answer
                                        </span>
                                    @else
                                        <span class="badge bg-danger-soft text-danger">
                                            <i class="bi bi-x-circle me-1"></i>No
                                        </span>
                                    @endif
                                    @if(!empty($form->non_attendance_reason))
                                        <small class="d-block text-muted text-truncate mt-1" style="max-width: 150px;" title="{{ $form->non_attendance_reason }}">
                                            {{ $form->non_attendance_reason }}
                                        </small>
                                    @endif
                                </td>
                                <td class="px-3 py-3 col-companions">
                                    @if(($form->accompanying_count ?? 0) > 0)
                                        <span class="badge bg-info text-dark">+{{ $form->accompanying_count }} Member(s)</span>
                                        <small class="d-block text-muted text-truncate mt-1" style="max-width: 150px;" title="{{ $form->accompanyingSummary() }}">
                                            {{ $form->accompanyingSummary() }}
                                        </small>
                                    @else
                                        <span class="text-muted small">0 (Self)</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 col-accommodation">
                                    <small class="text-dark fw-semibold">{{ $form->stay_arrangement }}</small>
                                </td>
                                <td class="px-3 py-3 col-dates">
                                    <div class="d-flex flex-column gap-1">
                                        <small class="text-muted">
                                            <i class="bi bi-calendar-check text-success me-1"></i>
                                            {{ \Carbon\Carbon::parse($form->check_in_date)->format('d M') }}
                                        </small>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar-x text-danger me-1"></i>
                                            {{ \Carbon\Carbon::parse($form->check_out_date)->format('d M') }}
                                        </small>
                                    </div>
                                </td>
                                <td class="px-3 py-3 col-actions">
                                    <div class="d-flex gap-2 justify-content-center flex-wrap">
                                        <!-- Show More Button -->
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#detailsModal{{ $form->id }}" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </button>

                                        @if($canEditForms ?? !Auth::user()?->isReportViewer())
                                            <!-- Edit Button -->
                                            <a href="{{ route('forms.edit', $form->id) }}" class="btn btn-sm btn-outline-secondary" title="Edit Details / Call Flag">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                        @endif

                                        @if($isSuperAdmin ?? Auth::user()?->isSuperAdmin())
                                            <!-- Show Booking Button -->
                                            @if ($form->status == 'completed' && $form->bookedRooms && $form->bookedRooms->count())
                                                <button class="btn btn-sm btn-outline-info show-booking-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#bookingModal"
                                                    data-hotel="{{ $form->hotel->hotel_name ?? 'N/A' }}"
                                                    data-rooms="{{ $form->bookedRooms->pluck('room_number')->join(', ') }}"
                                                    title="Show Booking">
                                                    <i class="bi bi-building"></i>
                                                </button>
                                            @endif

                                            <!-- Allot Room Button -->
                                            @if ($form->is_coming == 1 && strtoupper(trim($form->stay_arrangement)) == 'SANGH KI VYAVASTA' && $form->status != 'completed')
                                                <form action="{{ route('alot.room') }}" method="GET" class="d-inline">
                                                    <input type="hidden" name="booking_id" value="{{ $form->id }}">
                                                    <input type="hidden" name="total_persons" value="{{ 1 + ($form->accompanying_count ?? 0) }}">
                                                    <input type="hidden" name="booking_type" value="vip">
                                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Allot Room">
                                                        <i class="bi bi-house-check"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            <!-- Checkout Button -->
                                            @if ($form->status == 'completed')
                                                <form action="{{ route('vip.checkout', $form->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-warning" onclick="return confirm('Are you sure you want to checkout?')" title="Check-out">
                                                        <i class="bi bi-box-arrow-right"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @endif

                                        @if($canEditForms ?? !Auth::user()?->isReportViewer())
                                            <!-- Delete Button -->
                                            <form action="{{ route('forms.destroy', $form->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>

                                    <!-- Details Modal -->
                                    <div class="modal fade" id="detailsModal{{ $form->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg">
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold">
                                                        <i class="bi bi-person-circle text-primary me-2"></i>Details of {{ $form->name }}
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">ID</label>
                                                                <p class="fw-semibold mb-0">#{{ $form->id }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">Event</label>
                                                                <p class="fw-semibold mb-0">{{ $form->event->title ?? 'Previous / Legacy Data' }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">Father's Name</label>
                                                                <p class="fw-semibold mb-0">{{ $form->father_name ?? 'N/A' }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">Phone</label>
                                                                <p class="fw-semibold mb-0">{{ $form->phone }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">Aadhar</label>
                                                                <p class="fw-semibold mb-0">{{ $form->aadhar_number }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">M-ID</label>
                                                                <p class="fw-semibold mb-0">{{ $form->mid }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">City</label>
                                                                <p class="fw-semibold mb-0">{{ $form->cityName->city_name ?? 'N/A' }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">State</label>
                                                                <p class="fw-semibold mb-0">{{ $form->stateName->state_name ?? 'N/A' }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">Aanchal</label>
                                                                <p class="fw-semibold mb-0">{{ $form->aanchalName->name ?? 'N/A' }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">Department</label>
                                                                <p class="fw-semibold mb-0">{{ $form->department }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">Post</label>
                                                                <p class="fw-semibold mb-0">{{ $form->post }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">Filled By</label>
                                                                <p class="fw-semibold mb-0">
                                                                    {{ ($form->filled_by ?? 'SELF') === 'OFFICE_STAFF' ? 'Office Calling Staff' : 'Self (User)' }}
                                                                    @if($form->caller_name)
                                                                        — {{ $form->caller_name }}
                                                                    @endif
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">Attendance / Call Status</label>
                                                                <p class="fw-semibold mb-0">{{ $form->resolvedAttendanceStatus() }}</p>
                                                            </div>
                                                        </div>
                                                        @if($form->non_attendance_reason)
                                                            <div class="col-12">
                                                                <div class="detail-item">
                                                                    <label class="text-muted small">Reason / Call Note</label>
                                                                    <p class="fw-semibold mb-0">{{ $form->non_attendance_reason }}</p>
                                                                </div>
                                                            </div>
                                                        @endif
                                                        @if($form->called_already_registered)
                                                            <div class="col-12">
                                                                <div class="detail-item" style="background: #fef7e0; border-color: #f59e0b;">
                                                                    <label class="text-warning-emphasis small">📞 Called (Already Registered) Flag</label>
                                                                    <p class="fw-semibold mb-0">
                                                                        Yes — Called by {{ $form->already_registered_called_by ?? 'Staff' }}
                                                                        @if($form->already_registered_called_at)
                                                                            ({{ $form->already_registered_called_at->format('d M Y, h:i A') }})
                                                                        @endif
                                                                    </p>
                                                                    @if($form->already_registered_call_note)
                                                                        <small class="text-dark d-block mt-1">Note: {{ $form->already_registered_call_note }}</small>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                        <div class="col-12">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">Additional Companions ({{ $form->accompanying_count ?? 0 }})</label>
                                                                @if(($form->accompanying_count ?? 0) > 0 && is_array($form->accompanying_members))
                                                                    <ul class="mb-0 ps-3 mt-1">
                                                                        @foreach($form->accompanying_members as $idx => $comp)
                                                                            <li class="fw-semibold">
                                                                                {{ $comp['name'] ?? 'N/A' }}
                                                                                @if(!empty($comp['phone']))
                                                                                    <span class="text-muted fw-normal"> — 📞 {{ $comp['phone'] }}</span>
                                                                                @else
                                                                                    <span class="text-muted fw-normal"> (No mobile)</span>
                                                                                @endif
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                @else
                                                                    <p class="fw-semibold mb-0">0 (Coming Alone)</p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">Accommodation</label>
                                                                <p class="fw-semibold mb-0">{{ $form->stay_arrangement }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">Travel Type</label>
                                                                <p class="fw-semibold mb-0">{{ $form->travel_type }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">Train Number</label>
                                                                <p class="fw-semibold mb-0">{{ $form->train_number ?? 'N/A' }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">Return Train Number</label>
                                                                <p class="fw-semibold mb-0">{{ $form->return_train_number ?? 'N/A' }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">Check-In</label>
                                                                <p class="fw-semibold mb-0">{{ $form->check_in_date }} at {{ $form->check_in_time }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">Check-Out</label>
                                                                <p class="fw-semibold mb-0">{{ $form->check_out_date }} at {{ $form->check_out_time }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="detail-item">
                                                                <label class="text-muted small">Created At</label>
                                                                <p class="fw-semibold mb-0">{{ $form->created_at->format('d M Y, h:i A') }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($forms->hasPages())
                <div class="p-4 border-top">
                    {{ $forms->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Booking Details Modal -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-building text-primary me-2"></i>Booking Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="detail-item mb-3">
                    <label class="text-muted small">Hotel</label>
                    <p class="fw-semibold mb-0" id="modalHotel"></p>
                </div>
                <div class="detail-item">
                    <label class="text-muted small">Rooms</label>
                    <p class="fw-semibold mb-0" id="modalRooms"></p>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
    .avatar-circle {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #e8f0fe;
        color: #1a73e8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 13px;
        flex-shrink: 0;
    }

    .bg-success-soft { background-color: #e6f4ea; }
    .bg-danger-soft { background-color: #fce8e6; }
    .bg-info-soft { background-color: #e0f2fe; }

    .detail-item {
        padding: 10px 12px;
        background: #f8fafc;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .detail-item label {
        display: block;
        margin-bottom: 3px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Booking Modal
    var bookingModal = document.getElementById('bookingModal');
    if (bookingModal) {
        bookingModal.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget;
            var hotelName = button.getAttribute('data-hotel');
            var rooms = button.getAttribute('data-rooms');

            document.getElementById('modalHotel').textContent = hotelName;
            document.getElementById('modalRooms').textContent = rooms;
        });
    }

    // Column Visibility Toggle
    const columnToggles = document.querySelectorAll('.column-toggle');
    
    columnToggles.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const columnClass = 'col-' + this.dataset.column;
            const columns = document.querySelectorAll('.' + columnClass);
            
            columns.forEach(col => {
                if (this.checked) {
                    col.style.display = '';
                } else {
                    col.style.display = 'none';
                }
            });
        });
    });
});
</script>

@endsection
