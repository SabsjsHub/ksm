@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow rounded">
        <div class="card-header bg-primary text-white text-center">
            <h4>Edit Booking Details</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('group.booking.update', $booking->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $booking->name }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Father's Name</label>
                        <input type="text" name="father_name" class="form-control" value="{{ $booking->father_name }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="{{ $booking->phone }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" value="{{ $booking->city }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">State</label>
                        <input type="text" name="state" class="form-control" value="{{ $booking->state }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Aanchal</label>
                        <input type="text" name="aanchal" class="form-control" value="{{ $booking->aanchal }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Travel Type</label>
                        <select name="travel_type" class="form-select" required>
                            <option value="Train" {{ $booking->travel_type == 'Train' ? 'selected' : '' }}>Train</option>
                            <option value="Bus" {{ $booking->travel_type == 'Bus' ? 'selected' : '' }}>Bus</option>
                            <option value="Car" {{ $booking->travel_type == 'Car' ? 'selected' : '' }}>Car</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Number of People</label>
                        <input type="number" name="no_of_people" class="form-control" value="{{ $booking->no_of_people }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Check-in Date</label>
                        <input type="date" name="check_in_date" class="form-control" value="{{ $booking->check_in_date }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Check-out Date</label>
                        <input type="date" name="check_out_date" class="form-control" value="{{ $booking->check_out_date }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Check-in Time</label>
                        <input type="time" name="check_in_time" class="form-control" value="{{ $booking->check_in_time }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Check-out Time</label>
                        <input type="time" name="check_out_time" class="form-control" value="{{ $booking->check_out_time }}" required>
                    </div>
                </div>

                <div class="mt-4 text-center">
                    <button type="submit" class="btn btn-success px-5">Update Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
