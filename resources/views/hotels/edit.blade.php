@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Hotel</h2>

    <form action="{{ route('hotel.update', $hotel->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Hotel Name</label>
            <input type="text" name="hotel_name" value="{{ old('hotel_name', $hotel->hotel_name) }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Incharge Name</label>
            <input type="text" name="incharge_name" value="{{ old('incharge_name', $hotel->incharge_name) }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Contact Number</label>
            <input type="text" name="contact_number" value="{{ old('contact_number', $hotel->contact_number) }}" class="form-control" maxlength="10" required>
        </div>

        <div class="form-group">
            <label>Total Rooms</label>
            <input type="number" name="total_rooms" value="{{ old('total_rooms', $hotel->total_rooms) }}" class="form-control" min="1" required>
        </div>

        <div class="form-group">
            <label>Common Bath</label>
            <select name="common_bath" class="form-control" required>
                <option value="yes" {{ $hotel->common_bath == 'yes' ? 'selected' : '' }}>Yes</option>
                <option value="no" {{ $hotel->common_bath == 'no' ? 'selected' : '' }}>No</option>
            </select>
        </div>

        <div class="form-group">
            <label>Lift</label>
            <select name="lift" class="form-control" required>
                <option value="yes" {{ $hotel->lift == 'yes' ? 'selected' : '' }}>Yes</option>
                <option value="no" {{ $hotel->lift == 'no' ? 'selected' : '' }}>No</option>
            </select>
        </div>

        <div class="form-group">
    <label>Generator</label>
    <select name="generator" class="form-control" required>
        <option value="yes" {{ $hotel->generator == 'yes' ? 'selected' : '' }}>Yes</option>
        <option value="no" {{ $hotel->generator == 'no' ? 'selected' : '' }}>No</option>
    </select>
</div>

<div class="form-group">
    <label>Address</label>
    <textarea name="address" class="form-control" required>{{ old('address', $hotel->address) }}</textarea>
</div>

<!-- ✅ Google Maps Link -->
<div class="form-group">
    <label>Google Maps Link</label>
    <input type="url" name="google_maps_link" class="form-control" placeholder="https://www.google.com/maps?q=..." value="{{ old('google_maps_link', $hotel->google_maps_link) }}">
</div>


        <button type="submit" class="btn btn-primary">Update Hotel</button>
    </form>
</div>
@endsection
