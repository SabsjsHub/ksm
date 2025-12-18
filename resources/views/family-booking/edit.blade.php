@extends('admin.layout')

@section('content')
<div class="container">
    <h2>Edit Family Booking</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('family-booking.update', $booking->id) }}" method="POST">
    @csrf
    @method('PUT')
        <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Father Name</label>
                    <input type="text" name="father_name" class="form-control" required>
                </div>

               

                <div class="col-md-6 mb-3">
                    <label class="form-label">City</label>
                    <select name="city" class="form-select">
                        <option value="City1">City1</option>
                        <option value="City2">City2</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">State</label>
                    <select name="state" class="form-select">
                        <option value="State1">State1</option>
                        <option value="State2">State2</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Aanchal</label>
                    <select name="aanchal" class="form-select">
                        <option value="Aanchal1">Aanchal1</option>
                        <option value="Aanchal2">Aanchal2</option>
                    </select>
                </div>

            

            <h4 class="section-title">Travel Details</h4>
            <hr>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Travel Type</label>
                    <select name="travel_type" class="form-select" required>
                        <option value="">Select Travel Type</option>
                        <option value="Flight">Flight</option>
                        <option value="Train">Train</option>
                        <option value="Bus">Bus</option>
                        <option value="Car">Car</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Check-in Date</label>
                    <input type="date" name="check_in_date" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Check-out Date</label>
                    <input type="date" name="check_out_date" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Check-in Time</label>
                    <input type="time" name="check_in_time" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Check-out Time</label>
                    <input type="time" name="check_out_time" class="form-control" required>
                </div>
            </div>  
             
            <div class="col-md-6 mb-3">
                <label class="form-label">Family Coming?</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="family_coming" value="1" onclick="togglePeopleInput(true)" required>
                    <label class="form-check-label">Yes</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="family_coming" value="0" onclick="togglePeopleInput(false)" required>
                    <label class="form-check-label">No</label>
                </div>
            </div>

            <div class="col-md-6 mb-3" id="people_count" style="display: none;">
                <label class="form-label">Number of People</label>
                <input type="number" name="no_of_people" class="form-control"> 
            </div>


            <button type="submit" class="btn btn-primary">Update Booking</button>
    </form>
</div>

<script>
function togglePeopleInput(show) {
    document.getElementById("people_count").style.display = show ? "block" : "none";
}

$(document).ready(function () {
    $("#bookingForm").submit(function (event) {
        event.preventDefault(); // Prevent default form submission

        // Show confirmation popup before proceeding
        Swal.fire({
            title: "Are you sure?",
            text: "Do you want to proceed with this booking?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, Confirm",
            cancelButtonText: "No, Cancel"
        }).then((result) => {
            if (result.isConfirmed) {
                // If the user confirms, submit the form via AJAX
                let formData = $("#bookingForm").serialize();

                $.ajax({
                    url: "{{ route('family-booking.store') }}", // Laravel Route
                    type: "POST",
                    data: formData,
                    success: function (response) {
                        Swal.fire("Success!", "Booking saved successfully.", "success");
                        $("#bookingForm")[0].reset();
                        togglePeopleInput(false);
                    },
                    error: function (xhr) {
                        Swal.fire("Error!", "Something went wrong. Please try again.", "error");
                        console.error("AJAX Error:", xhr.responseText);
                    }
                });
            }
        });
    });
});

</script>




@endsection
