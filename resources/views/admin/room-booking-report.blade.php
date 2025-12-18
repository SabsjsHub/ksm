@extends('admin.layout')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h3 class="card-title mb-4 fw-bold text-dark">📋 Hotel Room Booking Detail Report</h3>

            <!-- Filter Form -->
            <form method="GET" class="row g-3 align-items-end mb-4">
                <div class="col-md-4">
                    <label class="form-label">🏨 Hotel Name</label>
                    <select name="hotel_id" class="form-select shadow-sm" required>
                        <option value="">-- Select Hotel --</option>
                        @foreach($hotels as $hotel)
                            <option value="{{ $hotel->id }}" {{ request('hotel_id') == $hotel->id ? 'selected' : '' }}>
                                {{ $hotel->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">📅 Check-in Date</label>
                    <input type="date" name="check_in_date" value="{{ request('check_in_date') }}" class="form-control shadow-sm" required>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-dark shadow-sm w-100">
                        <i class="bi bi-search me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.room.booking.report') }}" class="btn btn-secondary shadow-sm w-100">
                        <i class="bi bi-x-circle me-1"></i> Reset
                    </a>
                </div>
                @if($report)
                    <div class="col-md-2">
                        <a href="{{ route('admin.room.booking.report.pdf', request()->query()) }}" class="btn btn-danger w-100 shadow-sm">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF
                        </a>
                    </div>
                @endif
            </form>

            <!-- Report Table -->
            @if($report)
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Room No.</th>
                            <th>Booking Type</th>
                            <th>Booked By</th>
                            <th>Mobile</th>
                            <th>Aadhar</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($report as $data)
                            <tr>
                                <td>{{ $data['room_number'] }}</td>
                                <td>{{ ucfirst($data['booking_type']) }}</td>
                                <td>{{ $data['booked_by']['name'] ?? '' }}</td>
                                <td>{{ $data['booked_by']['mobile'] ?? '' }}</td>
                                <td>{{ $data['booked_by']['aadhar'] ?? '' }}</td>
                                <td>{{ $data['booked_by']['check_in'] }}</td>
                                <td>{{ $data['booked_by']['check_out'] }}</td>
                            </tr>
                            @if(!empty($data['members']))
                                <tr>
                                    <td colspan="7" class="bg-light">
                                        <strong>👥 Members:</strong>
                                        <ul class="mb-0 ps-3">
                                            @foreach($data['members'] as $member)
                                                <li>{{ $member['name'] }} (📱 {{ $member['mobile'] }}, 🆔 {{ $member['aadhar'] }})</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-danger">❌ कोई बुकिंग नहीं मिली</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
