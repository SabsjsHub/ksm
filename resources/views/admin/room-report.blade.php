@extends('admin.layout')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h3 class="card-title mb-4 fw-bold text-dark">🏨 Room Allotment Report</h3>

            <!-- Filter Form -->
            <form method="GET" class="row g-3 align-items-end mb-4">
                
                <div class="col-md-2">
                    <label class="form-label">Hotel Name</label>
                    <input type="text" name="hotel_name" value="{{ $filters['hotel_name'] ?? '' }}" class="form-control shadow-sm" placeholder="Enter Hotel">
                </div>

  <div class="col-md-2">
                        <label class="form-label">Room Number</label>

            <input type="text" name="room_number" value="{{ $filters['room_number'] ?? '' }}" class="form-control" placeholder="Room No.">
        </div>

                <div class="col-md-2">
                    <label class="form-label">Booking Type</label>
                    <select name="booking_type" class="form-select shadow-sm">
                        <option value="">All</option>
                        <option value="vip" {{ ($filters['booking_type'] ?? '') === 'vip' ? 'selected' : '' }}>VIP</option>
                        <option value="family" {{ ($filters['booking_type'] ?? '') === 'family' ? 'selected' : '' }}>Family</option>
                        <option value="group" {{ ($filters['booking_type'] ?? '') === 'group' ? 'selected' : '' }}>Group</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Booked By</label>
                    <input type="text" name="name" value="{{ $filters['name'] ?? '' }}" class="form-control shadow-sm" placeholder="Enter Name">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Check-out Date</label>
                    <input type="date" name="check_out_date" value="{{ $filters['check_out_date'] ?? '' }}" class="form-control shadow-sm">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100 d-flex align-items-center justify-content-center shadow-sm custom-btn">
                        <i class="bi bi-search me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.room.report') }}" class="btn btn-secondary w-100 d-flex align-items-center justify-content-center shadow-sm custom-btn">
                        <i class="bi bi-arrow-clockwise me-1"></i> Reset
                    </a>
                </div>
            </form>

            <div class="mb-3 text-end">
    <a href="{{ route('admin.room.report.export', request()->query()) }}" class="btn btn-success shadow-sm custom-btn">
        <i class="bi bi-file-earmark-excel me-1"></i> Export to Excel
    </a>
</div>

            <!-- Report Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Room Number</th>
                            <th>Hotel Name</th>
                            <th>Booking Type</th>
                            <th>Booked By</th>
                            <th>Check-Out Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($report as $row)
                            <tr>
                                <td>{{ $row['room_number'] }}</td>
                                <td>{{ $row['hotel_name'] }}</td>
                                <td>
                                    <span class="badge bg-{{ $row['booking_type'] === 'vip' ? 'warning' : ($row['booking_type'] === 'family' ? 'success' : 'info') }}">
                                        {{ ucfirst($row['booking_type']) }}
                                    </span>
                                </td>
                                <td>{{ $row['name'] }}</td>
                                <td>{{ \Carbon\Carbon::parse($row['check_out_date'])->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-danger">❌ कोई डेटा नहीं मिला</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-end mt-3">
                {{ $bookedRooms->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
@endpush

<!-- Custom CSS -->
@push('styles')
<style>
    .custom-btn {
        border-radius: 8px;
        font-weight: 500;
        transition: 0.3s;
    }

    .btn-dark:hover {
        background-color: #111827 !important; /* dark charcoal */
        color: #fff;
    }

    .btn-secondary:hover {
        background-color: #6c757d !important; /* deep grey */
        color: #fff;
    }
</style>
@endpush

@endsection
