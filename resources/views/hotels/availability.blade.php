@extends('admin.layout')

@section('content')

<div class="container">
    <h2 class="text-center mb-4 text-xl font-bold text-black">Available Rooms in {{ $hotel->hotel_name }}</h2>

    @foreach ($categories as $category)
        <div class="category-card mb-5 p-4 shadow rounded bg-white border">
            <h4 class="text-lg font-semibold text-black mb-2">
                {{ $category->category->category_name ?? 'No Name' }}
                <span class="text-sm text-gray-600">(Floor: {{ $category->floor }})</span>
            </h4>

            @php
                $roomNumbers = explode(',', $category->room_number);
            @endphp

            <div class="room-selection-container-horizontal">
                @foreach ($roomNumbers as $room)
                    @php
    $room = trim($room);

    // Fetch room-specific total capacity from room_category table
    $roomData = \App\Models\RoomCategory::where('hotel_id', $category->hotel_id)
                ->whereRaw("FIND_IN_SET('$room', room_number)")
                ->first();

    $roomCapacity = $roomData ? $roomData->total_capacity : 0;

    $booked = \App\Models\BookedRoom::where('hotel_id', $category->hotel_id)
                ->where('room_number', $room)
                ->sum('total_capacity');

    $available = $roomCapacity - $booked;

    $status = '';
    if ($available <= 0) {
        $status = 'full';
    } elseif ($available < $roomCapacity) {
        $status = 'partial';
    } else {
        $status = 'empty';
    }
@endphp

<div class="room-circle {{ $status }}">
    {{ $room }} <br>
    {{ $status === 'full' ? "Full (0/$roomCapacity)" : "$available / $roomCapacity" }}
</div>

                @endforeach
            </div>
        </div>
    @endforeach
</div>

<div class="text-end mb-3">
    <a href="{{ route('rooms.export', ['hotel_id' => $hotel->id]) }}" class="btn btn-success">
        📥 Download Excel
    </a>
</div>


<style>
.container {
    max-width: 1000px;
    margin: auto;
}

.category-card {
    background: #f9f9f9;
    border-left: 6px solid #007bff;
}

.room-selection-container-horizontal {
    display: flex;
    overflow-x: auto;
    gap: 12px;
    padding: 8px 0;
}

.room-circle {
    min-width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    font-size: 17px;
    font-weight: bold;
    text-align: center;
    border: 2px solid #999;
    flex-shrink: 0;
    transition: all 0.3s ease;
    color: black;  /* Set font color to black */
}

.room-circle.full {
    background-color: #dc3545;
    color: white;
    border-color: #a71d2a;
}
.room-circle.partial {
    background-color: #fd7e14;
    color: white;
    border-color: #cc6600;
}
.room-circle.empty {
    background-color:rgb(229, 236, 229);
    color: back;
    border-color: #1e7e34;
}
</style>

@endsection
