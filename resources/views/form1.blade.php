<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Laravel AJAX Form</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .container {
            max-width: 850px;
            margin-top: 50px;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            background: #fff;
            padding: 20px;
        }
        .form-control, .form-select {
            border-radius: 8px;
            padding: 10px;
            border: 1px solid #ddd;
        }
        .btn-primary {
            background: linear-gradient(135deg, #007bff, #0056b3);
            border: none;
            padding: 12px;
            font-weight: bold;
            transition: all 0.3s ease-in-out;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #0056b3, #003f80);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h4 class="text-center text-primary">User & Travel Form</h4>
        
        <form id="combinedForm">
            @csrf  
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
                    <label class="form-label">MID</label>
                    <input type="text" name="mid" class="form-control" required>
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

                <div class="col-md-6 mb-3">
                    <label class="form-label">Post</label>
                    <select name="post" class="form-select">
                        <option value="Post1">Post1</option>
                        <option value="Post2">Post2</option>
                    </select>
                </div>
                <h4 class="text-center text-primary"> Travel Details</Details></h4>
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

            <button type="submit" class="btn btn-primary w-100">Submit</button>
        </form>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    $("#combinedForm").submit(function (e) {
        e.preventDefault();

        // ✅ Confirmation Before Submission
        Swal.fire({
            title: "Confirm Submission",
            text: "Are you sure all details are correct?",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Yes, Submit",
            cancelButtonText: "Cancel"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/submit-form",
                    type: "POST",
                    data: $("#combinedForm").serialize(),
                    beforeSend: function() {
                        Swal.fire({
                            title: "Processing...",
                            text: "Submitting your form, please wait.",
                            icon: "info",
                            showConfirmButton: false,
                            allowOutsideClick: false
                        });
                    },
                    success: function (response) {
                        Swal.fire({
                            title: "Success!",
                            text: response.message,
                            icon: "success",
                            timer: 3000
                        });

                        $("#combinedForm")[0].reset();
                    },
                    error: function (xhr) {
                        Swal.fire({
                            title: "Error!",
                            text: "Submission failed. Please try again.",
                            icon: "error",
                            timer: 3000
                        });
                    }
                });
            }
        });
    });
});
</script>

</body>
</html>
