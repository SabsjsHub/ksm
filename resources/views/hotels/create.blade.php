@extends('admin.dashboard')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-11">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-gradient-primary text-dark rounded-top-4 py-3 px-4">
                    <h3 class="mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-building"></i>🏨 Hotel Registration
                    </h3>
                </div>

                <div class="card-body bg-white rounded-bottom-4 px-4 py-5">
                    <form action="{{ route('hotel.store') }}" method="POST">
                        @csrf

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">🏨 Hotel Name</label>
                                <input type="text" name="hotel_name" class="form-control rounded-3 shadow-sm" placeholder="e.g. Hotel Sunrise" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">👤 Incharge Person</label>
                                <input type="text" name="incharge_name" class="form-control rounded-3 shadow-sm" placeholder="e.g. Ramesh Kumar" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">📞 Contact Number</label>
                                <input type="text" name="contact_number" class="form-control rounded-3 shadow-sm" placeholder="e.g. 9876543210" required>
                            </div>

                            <!-- Total Rooms -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">🏨 Total Rooms</label>
                                <input type="number" name="total_rooms" class="form-control rounded-3 shadow-sm" placeholder="e.g. 50" required>
                            </div>

                            <!-- Common Bathroom -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold d-block">🚿 Common Bathroom</label>
                                <div class="btn-group" role="group">
                                    <input type="radio" class="btn-check" name="common_bath" id="commonYes" value="Yes" required>
                                    <label class="btn btn-outline-primary" for="commonYes">Yes</label>

                                    <input type="radio" class="btn-check" name="common_bath" id="commonNo" value="No">
                                    <label class="btn btn-outline-secondary" for="commonNo">No</label>
                                </div>
                            </div>

                            <!-- Lift -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold d-block">🛗 Lift Facility</label>
                                <div class="btn-group" role="group">
                                    <input type="radio" class="btn-check" name="lift" id="liftYes" value="Yes" required>
                                    <label class="btn btn-outline-primary" for="liftYes">Yes</label>

                                    <input type="radio" class="btn-check" name="lift" id="liftNo" value="No">
                                    <label class="btn btn-outline-secondary" for="liftNo">No</label>
                                </div>
                            </div>

                            <!-- Generator -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold d-block">⚡ Generator Facility</label>
                                <div class="btn-group" role="group">
                                    <input type="radio" class="btn-check" name="generator" id="generatorYes" value="Yes" required>
                                    <label class="btn btn-outline-primary" for="generatorYes">Yes</label>

                                    <input type="radio" class="btn-check" name="generator" id="generatorNo" value="No">
                                    <label class="btn btn-outline-secondary" for="generatorNo">No</label>
                                </div>
                            </div>

                            <!-- Address -->
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">📍 Full Address</label>
                                <textarea name="address" class="form-control rounded-3 shadow-sm" rows="3" placeholder="e.g. Near Bus Stand, Bikaner, Rajasthan" required></textarea>
                            </div>
                        </div>

                        <!-- Google Maps Link -->
<div class="col-md-12 mt-3">
    <label class="form-label fw-semibold">🗺️ Google Maps Link</label>
    <input type="url" name="google_maps_link" class="form-control rounded-3 shadow-sm" placeholder="https://www.google.com/maps?q=..." value="{{ old('google_maps_link', $hotel->google_maps_link ?? '') }}">
</div>


                        <div class="d-grid mt-5">
                            <button type="submit" class="btn btn-success rounded-3 py-2 fs-5 shadow">
                                <i class="bi bi-send-check"></i> Submit Hotel Info
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
