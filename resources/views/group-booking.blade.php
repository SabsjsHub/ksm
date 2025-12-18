<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Laravel AJAX Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Select2 Bootstrap 4 Theme -->
<link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />

<!-- jQuery (required for Select2) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>



    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&amp;display=swap" rel="stylesheet">

    <!-- CSS -->
<link rel="stylesheet" href="{{ asset('css/style.css') }}">

<style>
  select.form-select {
    border: 2px solid #000 !important; /* Dark black border */
  }
</style>


</head>
<body>
<nav class="navbar navbar-expand-lg  shadow-sm" style="background: linear-gradient(90deg, rgb(133, 60, 41), #2575fc); z-index: 1050;">
  <div class="container-fluid px-4 d-flex justify-content-between align-items-center">
    
    <!-- Left Side: Logo + Title -->
    <a class="navbar-brand d-flex align-items-center gap-3 text-white" href="#">
      <img src="{{ asset('images/logo.png') }}" alt="Logo" width="50" height="50" class="rounded shadow-sm">
      <div class="d-flex flex-column lh-sm">
        <span class="fw-bold fs-4">राम महिमा महोत्सव</span>
        <small class="fs-6"> इंदौर 2025</small>
      </div>
    </a>

    <!-- Right Side: Home Button -->
    <a href="{{ route('home') }}" class="btn btn-light fw-semibold shadow-sm px-4">
      <i class="bi bi-house-door-fill me-2"></i>Home
    </a>
    
  </div>
</nav>

<div class="container mt-3">
  <div class="alert alert-warning text-center d-flex align-items-center justify-content-center flex-wrap">
  📌 <strong class="me-1" style="color: red;">सूचना: एक समूह में अधिकतम 60 सदस्यों की बुकिंग संभव है !</strong>
    <span class="red-text">
    <strong >  सभी सदस्य कृपया MID से ही पंजीकरण करे! </strong> 
    </span>
  </div>
</div>
     <section class="container my-4">
    <div class="card shadow-lg border-0" 
         style="background: linear-gradient(to right,rgb(90, 35, 35), #2a5298); color: #ffffff;">
        <div class="card-body p-4">
            <!-- Banner -->
          <div class="row align-items-center mb-4">
    <!-- Left: Logo -->
    <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="img-fluid" style="max-height: 180px;">
    </div>

<!-- Right: Title and Contact -->
<div class="col-md-8 text-md-start text-center">
    <!-- Title Box with Updated Design -->
    <div class="py-3 px-4 rounded shadow mb-2 d-inline-block"
         style="background: linear-gradient(135deg, #ff6a00, #ee0979); 
                color: white;
                border: 2px solid #ffc107;
                box-shadow: 0 4px 10px rgba(0,0,0,0.2);
                transition: transform 0.3s ease;">
        <span class="fw-bold fs-3" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.2);">
         राम महिमा महोत्सव इंदौर 2025

        </span>
    </div>

    <!-- Dashed line just below the heading -->
    <hr class="my-2" style="width: 60%; border-top: 2px dashed #ffc107; margin-left: 0;">

    <!-- Contact Info immediately below -->
    <div class="mt-2">
      <h6 class="fw-bold text-warning mb-2">आवास-निवास संपर्क नंबर</h6>
        <div><strong>📞 संपर्क:</strong> +91 93021 31510</div> 
        <div><strong>📞 संपर्क:</strong> +91 93021 02198</div>
    </div>
</div>

          
   </section>
   <div class="container">
    <div class="card p-4">
        @csrf   
        

<div class="container px-4"> <!-- Added padding -->
        <form id="bookingForm" action="{{ route('group.booking.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold"> <span style="color: red;">*</span>नाम </label>  
                    <input type="text" name="name" class="form-control" style="border: 2px solid #333;" required>

                </div>


               <div class="col-md-3">
               <label class="form-label fw-semibold">  
               <span style="color: red;">*</span> पिता/पति का नाम 
               </label>
              <input type="text"  name="father_name" class="form-control" id="father_name" style="border: 2px solid #333;" required>

                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label"> <span style="color: red;">*</span>मोबाईल नंबर   </label>
                    <input type="text" name="phone" class="form-control" maxlength="10" style="border: 2px solid #333;" required>
                </div>  

      <div class="col-md-3 mb-3">
    <label class="form-label" style="color: red;">MID</label>
    <input type="text" name="mid" class="form-control" id="mid" maxlength="12" style="border: 2px solid #333;" required>
</div>

               <div class="col-md-3 mb-3">
    <label class="form-label fw-semibold">
        <span style="color: red;">*</span> आधार कार्ड नंबर
    </label>
    <input type="text" name="aadhar_number" class="form-control aadhar-check" maxlength="12" pattern="\d*" style="border: 2px solid #333;" required>
</div>

              <div class="col-md-3 mb-3">
    <label class="form-label fw-semibold">शहर <span style="color: red;">*</span> </label>
    <div class="d-flex align-items-center">
        <select name="city" class="form-select"></select>
        <div id="cityLoader" class="loader" style="display: none;"></div>
    </div>
</div>

<div class="col-md-3 mb-3">
    <label class="form-label fw-semibold">राज्य <span style="color: red;">*</span> </label>
    <div class="d-flex align-items-center">
        <select name="state" class="form-select"></select>
        <div id="stateLoader" class="loader" style="display: none;"></div>
    </div>
</div>

<div class="col-md-3 mb-3">
    <label class="form-label fw-semibold">अंचल <span style="color: red;">*</span></label>
    <div class="d-flex align-items-center">
        <select name="aanchal" class="form-select"></select>
        <div id="aanchalLoader" class="loader" style="display: none;"></div>
    </div>
</div>
            <div class="mb-3">
            <label class="form-label">कुल सदस्य संख्या (20-60) </label>
            <input type="number" id="total_members" name="total_members" class="form-control" min="20" max="60"  style="border: 2px solid #333;"required>
        </div>

        
        <div id="membersContainer"></div>
        
        <div class="col-md-4">
            <label class="form-label">कुल पुरुष  </label>
            <input type="number" name="total_male" class="form-control" style="border: 2px solid #333;" required>
        </div>

        <div class="col-md-4">
            <label class="form-label">कुल महिला </label>
            <input type="number" name="total_female" class="form-control" style="border: 2px solid #333;" required>
        </div>

        <!-- 60+ Members ka Option (Always Visible)  -->
        <div class="col-md-4">
    <label class="form-label">60 वर्ष से अधिक आयु का कोई व्यक्ति</label>
    <select id="60plus_option" class="form-control" style="border: 2px solid #333;" required>
        <option value="0">No</option>
        <option value="1">Yes</option>
    </select>
</div>

<!-- 60+ Male & Female Count (Initially Hidden using d-none) -->
<div class="col-md-3 d-none" id="60plus_male">
    <label class="form-label">संख्या पुरुष</label>
    <input type="number" name="sixty_plus_male" class="form-control">
</div>

<div class="col-md-3 d-none" id="60plus_female">
    <label class="form-label">संख्या महिला</label>
    <input type="number" name="sixty_plus_female" class="form-control">
</div>



                <h4 class="text-center text-primary"> यात्रा विवरण (Travel Details)</h4> 
                <div class="col-md-4">
                     <label class="form-label">आने का वाहन</label>
                    <select name="travel_type" class="form-select" style="border: 2px solid #333;" required>
                        <option value="Train">Train</option>
                        <option value="Flight">Flight</option>
                        <option value="Bus">Bus</option>
                        <option value="Car">Car</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">आगमन की दिनांक</label>
                    <input type="date" name="check_in_date" class="form-control" style="border: 2px solid #333;" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">प्रस्थान की दिनांक</label>
                    <input type="date" name="check_out_date" class="form-control" style="border: 2px solid #333;" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">आगमन का समय</label>
                    <input type="time" name="check_in_time" class="form-control" style="border: 2px solid #333;"  required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">प्रस्थान का समय</label>
                    <input type="time" name="check_out_time" class="form-control" style="border: 2px solid #333;" required>
                </div>

                <div class="col-12 text-center">
                    <button type="submit" class="btn btn-primary" id="submitBtn">Submit Booking</button>
                </div>
            </div>
        </form>
    </div>
</div>
</div> 
<!-- Footer -->
<footer class="footer bg-dark text-white py-3">
    <div class="container text-center">
        <p class="mb-0">&copy; 2025 श्री साधुमार्गी जैन संघ | All Rights Reserved.</p>
    </div>
</footer>
<!-- SweetAlert CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- <script>
    document.getElementById('total_members').addEventListener('input', function() {
        let totalMembers = parseInt(this.value) || 0;
        document.getElementById('total_persons').value = totalMembers + 1;
    });
</script> -->
<script>
document.addEventListener("DOMContentLoaded", function () {
  
    const bookingForm = document.getElementById("bookingForm");
    const submitBtn = document.getElementById("submitBtn");
    const sixtyPlusOption = document.getElementById("60plus_option");
    const sixtyPlusMale = document.getElementById("60plus_male");
    const sixtyPlusFemale = document.getElementById("60plus_female");
    const totalMembersInput = document.querySelector("input[name='total_members']");
    const membersContainer = document.createElement("div");

    membersContainer.classList.add("mt-3");
    totalMembersInput.parentNode.appendChild(membersContainer);

    function addMemberFields(index) {
        if (document.querySelectorAll(".member-entry").length >= 60) {
            Swal.fire("⚠ अधिकतम 60 सदस्य ही हो सकते हैं!", "", "error");
            return;
        }

        const row = document.createElement("div");
        row.classList.add("row", "g-3", "member-entry", "mb-3");

        row.innerHTML = `
           <div class="col-md-4">
    <label class="form-label">सदस्य का नाम</label>
    <input type="text"
           name="members[${index}][name]"
           class="form-control name-input"
           required
           pattern="[A-Za-z\s]+"
           title="केवल अंग्रेज़ी अक्षर और स्पेस की अनुमति है"
           oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')">
</div>

          <div class="col-md-4">
    <label class="form-label">सदस्य के पिता का नाम</label>
    <input type="text"
           name="members[${index}][father_name]"
           class="form-control name-input"
           required
           pattern="[A-Za-z\s]+"
           title="केवल अक्षर और स्पेस अनुमति है"
           oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')">
</div>

<div class="col-md-4">
    <label class="form-label">मोबाइल नंबर</label>
    <input type="text"
           name="members[${index}][mobile_number]"
           class="form-control phone-input"
           required
           maxlength="10"
           pattern="\d{10}"
           title="10 अंकों का मोबाइल नंबर दर्ज करें"
           oninput="this.value = this.value.replace(/[^0-9]/g, '')">
</div>

<div class="col-md-4">
    <label class="form-label">आधार नंबर</label>
    <input type="text"
           name="members[${index}][aadhar_number]"
           class="form-control aadhaar-input"
           required
           maxlength="12"
           pattern="\d{12}"
           title="12 अंकों का आधार नंबर दर्ज करें"
           oninput="this.value = this.value.replace(/[^0-9]/g, '')">
</div>

<div class="col-md-4">
    <label class="form-label">Mid</label>
    <input type="text"
           name="members[${index}][mid]"
           class="form-control"
           pattern="\d*"
           title="केवल नंबर की अनुमति है"
           oninput="this.value = this.value.replace(/[^0-9]/g, '')">
</div>
        
            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-danger remove-member me-2">❌</button>
                <button type="button" class="btn btn-success add-member">➕</button>
            </div>
        `;

        membersContainer.appendChild(row);

        row.querySelector(".remove-member").addEventListener("click", function () {
            row.remove();
            totalMembersInput.value = document.querySelectorAll(".member-entry").length;
        });

        row.querySelector(".add-member").addEventListener("click", function () {
            addMemberFields(document.querySelectorAll(".member-entry").length + 1);
            totalMembersInput.value = document.querySelectorAll(".member-entry").length;
        });
    }

    totalMembersInput.addEventListener("blur", function () {
        let totalMembers = parseInt(totalMembersInput.value) || 0;

        membersContainer.innerHTML = "";

        if (totalMembers < 20 || totalMembers > 60) {
            Swal.fire("⚠ 20 से 60 के बीच सदस्य संख्या दर्ज करें!यदि सदस्यों की संख्या 60 से अधिक है, तो कृपया पंजीकरण दो अलग-अलग समूहों में करें।", "", "error");
            totalMembersInput.value = "";
            return;
        }

        for (let i = 1; i <= totalMembers; i++) {
            addMemberFields(i);
        }
    });

    sixtyPlusOption.addEventListener("change", function () {
        const showFields = this.value === "1";

        if (showFields) {
            sixtyPlusMale.classList.remove("d-none");
            sixtyPlusFemale.classList.remove("d-none");
        } else {
            sixtyPlusMale.classList.add("d-none");
            sixtyPlusFemale.classList.add("d-none");
        }
    });

    function validateNameInput(event) {
        event.target.value = event.target.value.replace(/[^a-zA-Z\s]/g, '').toUpperCase();
    }

    function validateNumberInput(event) {
        event.target.value = event.target.value.replace(/\D/g, '');
    }

    document.querySelector("input[name='name']").addEventListener("input", validateNameInput);
    document.querySelector("input[name='phone']").addEventListener("input", validateNumberInput);

 submitBtn.addEventListener("click", function (event) {
    event.preventDefault();

    let phone = document.querySelector("input[name='phone']").value.trim();
    let checkInDate = document.querySelector("input[name='check_in_date']").value;
    let checkOutDate = document.querySelector("input[name='check_out_date']").value;
    let name = document.querySelector("input[name='name']").value.trim();
    let today = new Date().toISOString().split("T")[0];

    // ✅ Validate main fields
    if (!name) {
        Swal.fire("⚠ त्रुटि", "कृपया नाम दर्ज करें!", "error");
        return;
    }
    if (!/^\d{10}$/.test(phone)) {
        Swal.fire("⚠ त्रुटि", "मोबाइल नंबर 10 अंकों का होना चाहिए!", "error");
        return;
    }
    if (!checkInDate || !checkOutDate || checkInDate < today || checkOutDate < today) {
        Swal.fire("⚠ त्रुटि", "चेक-इन और चेक-आउट की तारीखें आज या भविष्य की होनी चाहिए!", "error");
        return;
    }

    // ✅ Validate all member fields
    let allValid = true;
    let errorMessage = "";

    document.querySelectorAll(".member-entry").forEach((entry, index) => {
        const name = entry.querySelector("input[name$='[name]']")?.value.trim();
        const fatherName = entry.querySelector("input[name$='[father_name]']")?.value.trim();
        const mobileNumber = entry.querySelector("input[name$='[mobile_number]']")?.value.trim();
        const aadharNumber = entry.querySelector("input[name$='[aadhar_number]']")?.value.trim();
        // `mid` is optional, no validation

        if (!name || !fatherName || !mobileNumber || !aadharNumber) {
            allValid = false;
            errorMessage = `सदस्य ${index + 1} की सभी आवश्यक फ़ील्ड भरें।`;
        }
    });

    if (!allValid) {
        Swal.fire("⚠ त्रुटि", errorMessage, "error");
        return;
    }

    // ✅ Confirm and submit
    Swal.fire({
        title: "क्या आप सुनिश्चित हैं?",
        text: "क्या आप बुकिंग सबमिट करना चाहते हैं?",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#28a745",
        cancelButtonColor: "#d33",
        confirmButtonText: "हां, सबमिट करें!"
    }).then((result) => {
        if (result.isConfirmed) {
            bookingForm.submit();
        }
    });
});


const checkInInput = document.querySelector("input[name='check_in_date']");

// Set minimum date to 5 July 2025
const minCheckInDate = new Date("2025-07-05");
const formatDate = (date) => {
    const yyyy = date.getFullYear();
    const mm = String(date.getMonth() + 1).padStart(2, '0');
    const dd = String(date.getDate()).padStart(2, '0');
    return `${yyyy}-${mm}-${dd}`;
};

checkInInput.min = formatDate(minCheckInDate);

checkInInput.addEventListener("change", function () {
    const checkInDate = new Date(this.value);
    if (isNaN(checkInDate)) return;

    // Prevent selecting a date before 5 July 2025
    if (checkInDate < minCheckInDate) {
        alert("Check-in date cannot be before 5 July 2025");
        this.value = '';
        return;
    }

    const maxCheckoutDate = new Date(checkInDate);
    maxCheckoutDate.setDate(checkInDate.getDate() + 7); // +7 days from check-in

    const checkoutInput = document.querySelector("input[name='check_out_date']");

    // Set min and max for checkout input
    checkoutInput.min = formatDate(checkInDate);
    checkoutInput.max = formatDate(maxCheckoutDate);

    // Optional: Clear any previously selected invalid check-out date
    if (checkoutInput.value) {
        const currentCheckout = new Date(checkoutInput.value);
        if (currentCheckout < checkInDate || currentCheckout > maxCheckoutDate) {
            checkoutInput.value = '';
        }
    }
});


    //---------Api Backend----------------
            const apiBase = "https://apiv1.sadhumargi.com/api";
            const token = "vPW6doIdkAdf"; // <- 🛡️ Replace with actual Bearer Token
            let allStates = [];
            let allAnchals = [];
            $.ajaxSetup({
                headers: {
                    "Authorization": `Bearer ${token}`
                    , "Accept": "application/json"
                }
            });

            // 🏙️ Get Cities
            $("#cityLoader").show();
            $.get(`${apiBase}/get_cities_all`, function(response) {
                if (response.status) {
                    let citySelect = $("select[name='city']");
                    citySelect.empty().append('<option value="">Select City</option>');
                    response.anchals.forEach(function(city) {
                        citySelect.append(`<option value="${city.city_id}">${city.city_name}</option>`);
                    });
                }
                $("#cityLoader").hide();
            });

            // 🏞️ States
            $("#stateLoader").show();
            $.get(`${apiBase}/states`, function(response) {
                if (response.status) {
                    allStates = response.states; // 💾 save for reuse
                    let stateSelect = $("select[name='state']");
                    stateSelect.empty().append('<option value="">Select State</option>');
                    allStates.forEach(function(state) {
                        stateSelect.append(`<option value="${state.state_id}">${state.state_name}</option>`);
                    });

                    stateSelect.select2({
                        theme: 'bootstrap4'
                        , placeholder: "Select an option"
                        , allowClear: true
                        , width: '100%'
                    });
                }
                $("#stateLoader").hide();
            });

            // 🌐 Anchals
            $("#aanchalLoader").show();
            $.get(`${apiBase}/anchals`, function(response) {
                if (response.status) {
                    allAnchals = response.anchals; // 💾 save for reuse
                    let anchalSelect = $("select[name='aanchal']");
                    anchalSelect.empty().append('<option value="">Select Aanchal</option>');
                    allAnchals.forEach(function(anchal) {
                        anchalSelect.append(`<option value="${anchal.anchal_id}">${anchal.name}</option>`);
                    });

                    anchalSelect.select2({
                        theme: 'bootstrap4'
                        , placeholder: "Select an option"
                        , allowClear: true
                        , width: '100%'
                    });
                }
                $("#aanchalLoader").hide();
            });


   $(document).ready(function() {
        // Restrict numbers from being entered in the Father Name field
        $('#father_name').on('input', function() {
            var inputValue = $(this).val();
            // Replace any number with an empty string
            $(this).val(inputValue.replace(/[0-9]/g, ''));
        });
    });


 $(document).ready(function() {
        // Allow only numbers in the MID field
        $('#mid').on('input', function() {
            var inputValue = $(this).val();
            // Replace anything that's not a number with an empty string
            $(this).val(inputValue.replace(/[^0-9]/g, ''));
        });
    });
 $(document).ready(function() {
        // Allow only numbers in the Aadhar Card Number field
        $('input[name="aadhar_number"]').on('input', function() {
            var inputValue = $(this).val();
            // Replace anything that's not a number with an empty string
            $(this).val(inputValue.replace(/[^0-9]/g, ''));
        });
    });



            // 🌆 When City is selected
            $("select[name='city']").change(function() {
                const cityId = $(this).val();

                if (cityId) {
                    $.get(`${apiBase}/location-details/${cityId}`, function(response) {
                        if (response.status) {
                            const stateId = response.data.state.state_id;
                            const anchalId = response.data.anchal.anchal_id;

                            // ✅ Ensure options exist in dropdown before setting
                            const $stateSelect = $("select[name='state']");
                            const $aanchalSelect = $("select[name='aanchal']");

                            // ✅ Regenerate options using saved data (if not already loaded)
                            if ($stateSelect.children("option").length <= 1) {
                                $stateSelect.empty().append('<option value="">Select State</option>');
                                allStates.forEach(state => {
                                    $stateSelect.append(`<option value="${state.state_id}">${state.state_name}</option>`);
                                });
                            }

                            if ($aanchalSelect.children("option").length <= 1) {
                                $aanchalSelect.empty().append('<option value="">Select Aanchal</option>');
                                allAnchals.forEach(anchal => {
                                    $aanchalSelect.append(`<option value="${anchal.anchal_id}">${anchal.name}</option>`);
                                });
                            }

                            // ✅ Now set the selected values
                            $stateSelect.val(stateId).trigger("change.select2");
                            $aanchalSelect.val(anchalId).trigger("change.select2");

                        } else {
                            Swal.fire("Oops!", "Location details not found.", "warning");
                        }
                    }).fail(function() {
                        Swal.fire("Error!", "Failed to fetch state and anchal for selected city.", "error");
                    });
                } else {
                    $("select[name='state']").val('').trigger('change.select2');
                    $("select[name='aanchal']").val('').trigger('change.select2');
                }
            });





       let isAlertOpen = false;
            //----------set select 2 for select box---------------------
            $('select[name="city"]').select2({
                theme: 'bootstrap4'
                , placeholder: "Select an option"
                , allowClear: true
                , width: '100%'
            });
$(document).ready(function () {
  $(document).on('blur', 'input[name="aadhar_number"], input[name^="members"][name$="[aadhar_number]"]', function () {
    var aadharInput = $(this);
    var aadharNumber = aadharInput.val().trim();

    // Step 1: Check if 12 digits and numeric only
    if (!/^\d{12}$/.test(aadharNumber)) {
        Swal.fire({
            icon: 'warning',
            title: 'Invalid Aadhar Number',
            text: 'Aadhar number must be exactly 12 digits.',
        });
        aadharInput.val('');
        return;
    }

    // Step 2: Check for duplicates within the form
    var isDuplicate = false;
    $('input[name="aadhar_number"], input[name^="members"][name$="[aadhar_number]"]').not(this).each(function () {
        if ($(this).val().trim() === aadharNumber) {
            isDuplicate = true;
            return false; // break
        }
    });

    if (isDuplicate) {
        Swal.fire({
            icon: 'error',
            title: 'Duplicate Aadhar in Form',
            text: 'This Aadhar number is already entered in the form.',
        });
        aadharInput.val('');
        return;
    }

    // Step 3: Check with backend if Aadhaar already exists
    $.ajax({
        url: '/check-aadhar',
        method: 'GET',
        data: { aadhar_number: aadharNumber },
        success: function (response) {
            if (response.exists) {
                Swal.fire({
                    icon: 'error',
                    title: 'Aadhar Already Registered',
                    text: 'This Aadhar number is already registered in the database.',
                });
                aadharInput.val('');
            }
        },
        error: function () {
            // Optional: if server fails
            Swal.fire({
                icon: 'error',
                title: 'Server Error',
                text: 'Unable to check Aadhar number. Please try again.',
            });
        }
    });
});

});

 });



</script>

</body>
</html>  
