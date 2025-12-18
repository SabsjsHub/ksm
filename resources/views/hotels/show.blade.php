@extends('admin.dashboard')

@section('content')
<div class="container">
    <div class="hotel-details card shadow-lg p-4 border-0 rounded-lg position-relative">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="text-primary fw-bold">{{ $hotel->hotel_name }}</h2>
         
        </div>

        <div class="info-box d-flex justify-content-around text-center mb-4">
            <div class="p-3">
                <h5 class="text-dark fw-bold"><i class="fas fa-bed text-primary"></i> Total Rooms</h5>
                <p class="text-muted fs-5">{{ $hotel->total_rooms }}</p>
            </div>
        </div>

        <h3 class="mt-4 text-dark fw-bold">🏷️ Room Categories</h3>
        <div class="row">
            @if($hotel->roomCategories && $hotel->roomCategories->count() > 0)
                @php
                    $groupedCategories = $hotel->roomCategories->groupBy('category_id');
                @endphp

                @foreach($groupedCategories as $categoryId => $categories)
                    @php
                        $categoryName = $categories->first()->category->category_name ?? 'No Category';
                        $categoryRooms = $hotel->roomFeatures->where('category_id', $categoryId);
                    @endphp

                  <div class="col-lg-4 col-md-6">
    <div class="card room-category-card shadow-sm p-3 mb-3 border-0 rounded">
        <div class="card-body">
            <h5 class="fw-bold text-dark">{{ $categoryName }}</h5>
            <p class="text-muted mb-1">
                <i class="fas fa-door-open text-warning"></i> <b>Total:</b> {{ $categoryRooms->count() }}
            </p>

            <p class="text-muted">
                <i class="fas fa-key text-info"></i> <b>Room Numbers:</b>
            </p>
            <div class="room-number-container mb-3">
                @if($categoryRooms->count())
                    @foreach($categoryRooms as $room)
                        <span class="room-badge">{{ $room->room_number }}</span>
                    @endforeach
                @else
                    <span class="text-muted">No rooms available for this category</span>
                @endif
            </div>

          <div class="d-flex flex-wrap justify-content-between mt-3 gap-2">
    <a href="{{ route('room-category.edit', $categories->first()->id) }}" class="btn btn-sm btn-warning">
        ✏️ Edit
    </a>

    <a href="{{ route('room-features.edit', [$categoryId, $hotel->id]) }}" class="btn btn-sm btn-info">
        🛠️ Edit Room Features
    </a>

    <form action="{{ route('room-category.delete', $categories->first()->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger">
            🗑 Delete
        </button>
    </form>
</div>


        </div>
    </div>
</div>

                @endforeach
            @else
                <p class="text-center text-muted">No Room Categories Available</p>
            @endif
        </div>
    </div>
</div>

<style>
    .hotel-details {
        border-left: 5px solid #007bff;
        background: #f8f9fa;
    }

    .room-category-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-left: 5px solid #ffc107;
        background: #ffffff;
    }

    .room-category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.1);
    }

    .room-number-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
    }

    .room-badge {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 35px;
        height: 35px;
        font-size: 14px;
        font-weight: bold;
        background-color: #265282;
        color: #fff;
        border-radius: 50%;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    }
</style>
@endsection
