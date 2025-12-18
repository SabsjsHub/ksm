@extends('layouts.app')

@section('content')

@include('includes.header')

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Card Wrapper -->
            <div class="card shadow rounded">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">📄 Room Booking PDF</h4>
                </div>
                <div class="card-body">
                    <form id="pdfForm" action="{{ route('user.booking.pdf') }}" method="GET">
                        @csrf

                        <!-- Booking ID -->
                        <div class="form-group mb-3">
                            <label for="booking_id" class="form-label">Booking ID</label>
                            <input type="number" name="booking_id" class="form-control" required placeholder="Enter Booking ID">
                        </div>

                       <!-- Hidden Booking Type -->
<input type="hidden" name="booking_type" value="vip">


                        <input type="hidden" name="action" id="actionInput" value="download">

<div class="d-flex justify-content-between">
    <button type="submit" class="btn btn-secondary"
        onclick="document.getElementById('actionInput').value='view'">
        👁️ View PDF
    </button>

    <button type="submit" class="btn btn-success"
        onclick="document.getElementById('actionInput').value='download'">
        ⬇️ Download PDF
    </button>
</div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('includes.footer')

@endsection
