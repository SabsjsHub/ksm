@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h3 class="text-primary mb-4 fw-bold">📝 Edit Room Category</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('room-category.update', $roomCategory->id) }}">
        @csrf
        @method('PUT')

        <input type="hidden" name="hotel_id" value="{{ $roomCategory->hotel_id }}">

        <div class="mb-3">
            <label>Category</label>
            <select class="form-control" name="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $roomCategory->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->category_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Floor</label>
            <input type="text" name="floor" class="form-control" value="{{ $roomCategory->floor }}" required>
        </div>

        <div class="mb-3">
            <label>Beds</label>
            <input type="number" name="beds" class="form-control" value="{{ $roomCategory->beds }}" required>
        </div>

        <div class="mb-3">
            <label>Extra Capacity</label>
            <input type="number" name="extra_capacity" class="form-control" value="{{ $roomCategory->extra_capacity }}">
        </div>

        <div class="mb-3">
            <label>Room Numbers (comma separated)</label>
            <input type="text" name="room_number" class="form-control" value="{{ $roomCategory->room_number }}" required>
        </div>

        <button class="btn btn-success">💾 Update</button>
    </form>

    <hr class="my-4">

    <h5 class="text-danger fw-bold">🗑 Delete Individual Room Number</h5>
    <form action="{{ route('room-category.delete-room', $roomCategory->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Room Number to Delete</label>
            <input type="text" name="delete_room_number" class="form-control" required>
        </div>
        <button class="btn btn-danger">❌ Delete Room</button>
    </form>
</div>
@endsection
