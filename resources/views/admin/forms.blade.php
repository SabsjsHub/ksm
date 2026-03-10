@extends('admin.layout')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                <i class="bi bi-file-earmark-text"></i> Forms Records
            </h2>
            <p class="text-muted mb-0">Manage and view all registration forms</p>
        </div>
        <div class="d-flex gap-2">
            <!-- Column Visibility Dropdown -->
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle px-3" type="button" id="columnToggle" data-bs-toggle="dropdown">
                    <i class="bi bi-eye me-1"></i> Show/Hide Columns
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
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <h6 class="text-white mb-0 fw-bold">
                <i class="bi bi-funnel me-2"></i>Filter Records
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('forms.index') }}" id="filterForm">
                <div class="row g-3">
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
                            <option value="">All</option>
                            <option value="SHRI SANGH" {{ request('department') == 'SHRI SANGH' ? 'selected' : '' }}>श्री संघ</option>
                            <option value="MAHILA SAMITI" {{ request('department') == 'MAHILA SAMITI' ? 'selected' : '' }}>महिला समिति</option>
                            <option value="YUVA SANGH" {{ request('department') == 'YUVA SANGH' ? 'selected' : '' }}>युवा संघ</option>
                        </select>
                    </div>

                    <!-- Post Filter -->
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Post</label>
                        <select name="post" class="form-select form-select-sm">
                            <option value="">All</option>
                            <option value="PST" {{ request('post') == 'PST' ? 'selected' : '' }}>PST</option>
                            <option value="Ex-PST" {{ request('post') == 'Ex-PST' ? 'selected' : '' }}>Ex-PST</option>
                            <option value="SIKHAR SADASYA" {{ request('post') == 'SIKHAR SADASYA' ? 'selected' : '' }}>शिखर सदस्य</option>
                            <option value="MAHAPRABHAVAK SADASYA" {{ request('post') == 'MAHAPRABHAVAK SADASYA' ? 'selected' : '' }}>महाप्रभावक सदस्य</option>
                            <option value="NIYAMAK PARISHAD" {{ request('post') == 'NIYAMAK PARISHAD' ? 'selected' : '' }}>नियामक परिषद</option>
                            <option value="RASHTRIYA PRABHARI" {{ request('post') == 'RASHTRIYA PRABHARI' ? 'selected' : '' }}>राष्ट्रीय प्रभारी (युवा संघ)</option>
                            <option value="SANBHAG PRAMUKHA" {{ request('post') == 'SANBHAG PRAMUKHA' ? 'selected' : '' }}>संभाग प्रमुखा (महिला समिति)</option>
                            <option value="UPADHYAKSH/MANTRI" {{ request('post') == 'UPADHYAKSH/MANTRI' ? 'selected' : '' }}>उपाध्यक्ष/मंत्री</option>
                            <option value="KARYASAMITI SADASYA" {{ request('post') == 'KARYASAMITI SADASYA' ? 'selected' : '' }}>कार्यसमिति सदस्य</option>
                            <option value="PRAVARTI SANYOJIKA/SANYOJAK/SANYOJAN MANDAL SADASYA" {{ request('post') == 'PRAVARTI SANYOJIKA/SANYOJAK/SANYOJAN MANDAL SADASYA' ? 'selected' : '' }}>प्रवृत्ति संयोजिका / संयोजक/ संयोजन मण्डल सदस्य</option>
                            <option value="VISESH AAMANTRIT" {{ request('post') == 'VISESH AAMANTRIT' ? 'selected' : '' }}>विशेष आमंत्रित</option>
                        </select>
                    </div>

                    <!-- Coming Status Filter -->
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Coming</label>
                        <select name="is_coming" class="form-select form-select-sm">
                            <option value="">All</option>
                            <option value="1" {{ request('is_coming') == '1' ? 'selected' : '' }}>Yes</option>
                            <option value="0" {{ request('is_coming') == '0' ? 'selected' : '' }}>No</option>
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
                            <th class="px-3 py-3 col-name" style="width: 180px;">Name</th>
                            <th class="px-3 py-3 col-father-name" style="width: 180px;">Father's Name</th>
                            <th class="px-3 py-3 col-phone" style="width: 120px;">Phone</th>
                            <th class="px-3 py-3 col-department" style="width: 100px;">Department</th>
                            <th class="px-3 py-3 col-post" style="width: 100px;">Post</th>
                            <th class="px-3 py-3 col-coming" style="width: 80px;">Coming</th>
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
                                    @if($form->is_coming == 1)
                                        <span class="badge bg-success-soft text-success">
                                            <i class="bi bi-check-circle me-1"></i>Yes
                                        </span>
                                    @else
                                        <span class="badge bg-danger-soft text-danger">
                                            <i class="bi bi-x-circle me-1"></i>No
                                        </span>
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
                                                <input type="hidden" name="total_persons" value="1">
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

                                        <!-- Delete Button -->
                                        <form action="{{ route('forms.destroy', $form->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Details Modal -->
                                    <div class="modal fade" id="detailsModal{{ $form->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg">
                                                <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                                    <h5 class="modal-title text-white fw-bold">
                                                        <i class="bi bi-person-circle me-2"></i>Details of {{ $form->name }}
                                                    </h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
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
                                                                <label class="text-muted small">Coming</label>
                                                                <p class="fw-semibold mb-0">{{ $form->is_coming ? 'Yes' : 'No' }}</p>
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
            <div class="modal-header" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <h5 class="modal-title text-white fw-bold">
                    <i class="bi bi-building me-2"></i>Booking Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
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
    /* Modern Table Styling */
    .modern-table {
        border: 1px solid #e0e0e0;
    }

    .modern-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .modern-table thead th {
        border: 1px solid rgba(255, 255, 255, 0.2);
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .modern-table tbody tr {
        border-bottom: 1px solid #e0e0e0;
        transition: all 0.3s ease;
    }

    .modern-table tbody tr:hover {
        background-color: #f8f9fc;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .modern-table tbody td {
        border: 1px solid #e8e8e8;
        vertical-align: middle;
        font-size: 14px;
    }

    /* Avatar Circle */
    .avatar-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
    }

    /* Custom Badges */
    .bg-success-soft {
        background-color: #d4edda;
    }

    .bg-danger-soft {
        background-color: #f8d7da;
    }

    .bg-info-soft {
        background-color: #d1ecf1;
    }

    /* Gradient Info Button */
    .btn-gradient-info {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        border: none;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-gradient-info:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(79, 172, 254, 0.3);
        color: white;
    }

    /* Gradient Button */
    .btn-gradient-success {
        background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%);
        border: none;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-gradient-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(86, 171, 47, 0.3);
        color: white;
    }

    /* Gradient Primary Button */
    .btn-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-gradient-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(102, 126, 234, 0.3);
        color: white;
    }

    /* Detail Item */
    .detail-item {
        padding: 12px;
        background: #f8f9fc;
        border-radius: 8px;
        border-left: 3px solid #667eea;
    }

    .detail-item label {
        display: block;
        margin-bottom: 4px;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Card Styling */
    .card {
        border-radius: 12px;
        overflow: hidden;
    }

    /* Button Styling */
    .btn-sm {
        padding: 6px 12px;
        font-size: 13px;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .btn-outline-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
    }

    .btn-outline-info:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(75, 172, 254, 0.3);
    }

    .btn-outline-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(86, 171, 47, 0.3);
    }

    .btn-outline-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(245, 158, 11, 0.3);
    }

    .btn-outline-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);
    }

    /* Modal Z-Index Fix - Ensure modals appear above sidebar and header */
    .modal {
        z-index: 9999 !important;
    }

    .modal-backdrop {
        z-index: 9998 !important;
    }

    /* Ensure modal content is properly layered */
    .modal-dialog {
        z-index: 10000 !important;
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
