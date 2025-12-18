@extends('admin.dashboard')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-11">

            <!-- Card Container -->
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-5">

                    <!-- Title Section -->
                    <div class="text-center mb-5">
                        <h1 class="fw-bold text-primary mb-2">Manage Hotel</h1>
                        <h4 class="text-dark fw-bold">{{ $hotel->hotel_name }}</h4>
                        <hr class="w-25 mx-auto mt-3">
                    </div>

                    <!-- Options Section -->
                    <div class="row text-center g-5">

                        <!-- View Rooms -->
                        <div class="col-md-4">
                            <div class="p-5 bg-light rounded-4 shadow-sm h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <i class="fas fa-eye fa-3x text-primary mb-4"></i>
                                    <h5 class="fw-semibold mb-3">View Rooms</h5>
                                    <p class="text-muted small">See all rooms registered for this hotel.</p>
                                </div>
                                <a href="{{ route('hotel.show', $hotel->id) }}" class="btn btn-primary rounded-pill mt-4 px-4 py-2">View</a>
                            </div>
                        </div>

                        <!-- Add Rooms -->
                        <div class="col-md-4">
                            <div class="p-5 bg-light rounded-4 shadow-sm h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <i class="fas fa-plus-circle fa-3x text-success mb-4"></i>
                                    <h5 class="fw-semibold mb-3">Add Rooms</h5>
                                    <p class="text-muted small">Add new rooms with category and availability.</p>
                                </div>
                                <a href="{{ route('room.create', $hotel->id) }}" class="btn btn-success rounded-pill mt-4 px-4 py-2">Add</a>
                            </div>
                        </div>

                        <!-- See Availability -->
                        <div class="col-md-4">
                            <div class="p-5 bg-light rounded-4 shadow-sm h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <i class="fas fa-chart-bar fa-3x text-info mb-4"></i>
                                    <h5 class="fw-semibold mb-3">See Availability</h5>
                                    <p class="text-muted small">Check which rooms are available to book.</p>
                                </div>
                                <a href="{{ route('hotel.availability') }}?hotel_id={{ $hotel->id }}" class="btn btn-info rounded-pill mt-4 px-4 py-2">Check</a>
                                </div>
                        </div>

                       
                    </div> <!-- End Row -->

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
