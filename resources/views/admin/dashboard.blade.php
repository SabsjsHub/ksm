@extends('admin.layout')

@section('content')
<div class="container py-5">
    <h1 class="mb-3 fw-bold text-gradient">📊 Admin Dashboard</h1>
    <p class="text-muted fs-5">✨ Welcome to the Admin Panel! Manage your visitors and accommodation places smoothly.</p>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 mb-2 p-3 bg-white rounded shadow-sm border-start border-5 {{ $registrationStatus === 'open' ? 'border-success' : 'border-danger' }}">
        <div class="mb-2 mb-md-0">
            <h5 class="mb-1 fw-bold">Registration Form Status</h5>
            <span class="badge {{ $registrationStatus === 'open' ? 'bg-success' : 'bg-danger' }}">
                {{ ucfirst($registrationStatus) }}
            </span>
        </div>
        <form action="{{ route('admin.toggle.registration') }}" method="POST" class="m-0">
            @csrf
            @if($registrationStatus === 'open')
                <button type="submit" class="btn btn-danger rounded-pill px-4 shadow-sm" onclick="return confirm('Are you sure you want to CLOSE registrations?')">Close Registration</button>
            @else
                <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm" onclick="return confirm('Are you sure you want to OPEN registrations?')">Open Registration</button>
            @endif
        </form>
    </div>

    <div class="row mt-4 g-4">
        <!-- Total Registration Card -->
        <div class="col-md-4">
            <a href="{{ route('forms.index') }}" class="text-decoration-none">
                <div class="card text-white shadow-lg border-0 h-100 dashboard-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-header text-center fs-5 fw-bold border-0 bg-transparent">
                        <i class="bi bi-person-badge fs-2"></i>
                        <div class="mt-2">Total Registration</div>
                    </div>
                    <div class="card-body text-center">
                        <h1 class="display-3 fw-bold mb-3">{{ $totalRegistrations ?? 0 }}</h1>
                        <p class="mb-0 fs-6 opacity-75">
                            <i class="bi bi-arrow-right-circle me-1"></i> View All Registrations
                        </p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Total Hotels Card -->
        <div class="col-md-4">
            <a href="{{ route('hotel.index') }}" class="text-decoration-none">
                <div class="card text-white shadow-lg border-0 h-100 dashboard-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="card-header text-center fs-5 fw-bold border-0 bg-transparent">
                        <i class="bi bi-building fs-2"></i>
                        <div class="mt-2">कुल आवास स्थान</div>
                    </div>
                    <div class="card-body text-center">
                        <h1 class="display-3 fw-bold mb-3">{{ $totalHotels ?? 0 }}</h1>
                        <p class="mb-0 fs-6 opacity-75">
                            <i class="bi bi-arrow-right-circle me-1"></i> View All Hotels
                        </p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Total Room Features Card -->
        <div class="col-md-4">
            <a href="{{ url('/admin/room-features-page') }}" class="text-decoration-none">
                <div class="card text-white shadow-lg border-0 h-100 dashboard-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <div class="card-header text-center fs-5 fw-bold border-0 bg-transparent">
                        <i class="bi bi-door-closed fs-2"></i>
                        <div class="mt-2">Total Rooms </div>
                    </div>
                    <div class="card-body text-center">
                        <h1 class="display-3 fw-bold mb-3">{{ $totalRoomFeatures ?? 0 }}</h1>
                        <p class="mb-0 fs-6 opacity-75">
                            <i class="bi bi-arrow-right-circle me-1"></i> View All Features
                        </p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection

@section('footer')
<div class="footer mt-auto py-3 text-center bg-white text-muted border-top">
    <p class="mb-0">&copy; 2025 श्री अखिल भारतवर्षीय साधुमार्गी जैन संघ. All rights reserved.</p>
</div>
@endsection

@push('styles')
<style>
    .dashboard-card {
        border-radius: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .dashboard-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
    .text-gradient {
        background: linear-gradient(to right, #00b09b, #96c93d);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>
@endpush
