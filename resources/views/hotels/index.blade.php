@extends('admin.dashboard')

@section('content')
<div class="container">
    <h2 class="text-center mb-4 text-primary fw-bold">🏨 Hotels List</h2>

    {{-- Font Awesome CDN --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

    <div class="row">
        @foreach($hotels as $hotel)
      <div class="col-lg-4 col-md-6">
    <div class="card hotel-card shadow-lg border-0 rounded-lg mb-4">
        
        {{-- Action Bar --}}
        <div class="card-action-bar d-flex justify-content-end p-2">
            <a href="{{ route('hotel.edit', $hotel->id) }}" class="btn-icon edit-btn" title="Edit Hotel">
                <i class="fas fa-pen-to-square"></i>
            </a>

            <form action="{{ route('hotel.destroy', $hotel->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this hotel?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-icon delete-btn ms-2" title="Delete Hotel">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </form>
        </div>

        <div class="card-body pt-2">
            <h4 class="hotel-name text-dark fw-bold mb-2">{{ $hotel->hotel_name }}</h4>
            <p class="text-muted"><i class="fas fa-user-tie me-1"></i> <b>Incharge:</b> {{ $hotel->incharge_name }}</p>
            <p class="text-muted"><i class="fas fa-phone me-1"></i> <b>Contact:</b> {{ $hotel->contact_number }}</p>
            <p class="text-muted"><i class="fas fa-bed me-1"></i> <b>Total Rooms:</b> {{ $hotel->total_rooms }}</p>
          
            <p class="text-muted"><i class="fas fa-location-dot me-1"></i> {{ $hotel->address }}</p>

            <a href="{{ route('hotel.actions', $hotel->id) }}" class="btn btn-outline-primary w-100 mt-2">
                <i class="fas fa-gear me-1"></i> Manage Hotel
            </a>
        </div>
    </div>
</div>

        @endforeach
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('hotel.create') }}" class="btn btn-success btn-lg shadow-sm">
            <i class="fas fa-plus me-1"></i> Add Hotel
        </a>
    </div>
</div>

<style>
    .hotel-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-left: 5px solid #007bff;
        position: relative;
    }

    .hotel-card:hover {
        transform: translateY(-5px);
        box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.1);
    }

    .hotel-name {
        font-size: 1.4rem;
    }

    .card-action-bar {
        background-color: rgba(0, 0, 0, 0.02);
        border-bottom: 1px solid #eee;
        border-top-left-radius: 0.5rem;
        border-top-right-radius: 0.5rem;
    }

    .btn-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 1rem;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.12);
        transition: all 0.3s ease;
        border: none;
    }

    .edit-btn {
        background-color: #ffc107;
        color: #fff;
    }

    .edit-btn:hover {
        background-color: #e0a800;
        transform: scale(1.1);
    }

    .delete-btn {
        background-color: #dc3545;
        color: #fff;
    }

    .delete-btn:hover {
        background-color: #bb2d3b;
        transform: scale(1.1);
    }

    .me-1 {
        margin-right: 0.4rem;
    }

    .ms-2 {
        margin-left: 0.5rem;
    }
</style>

@endsection
