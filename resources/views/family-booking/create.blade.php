<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Family Booking</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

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
    <!-- jQuery -->
      <!-- Select2 CSS -->

    <!-- Optional Bootstrap 5 Theme for Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.3.0/dist/select2-bootstrap4.min.css" rel="stylesheet" />
    
<style>
.spinner-border {
    display: inline-block;
    width: 3rem;
    height: 3rem;
    border: 0.25em solid currentColor;
    border-right-color: transparent;
    border-radius: 50%;
    animation: spinner-border .75s linear infinite;
}

@keyframes spinner-border {
    100% {
        transform: rotate(360deg);
    }
}
</style>

    <style>
    /* Hide default radio button */
    .form-check-input[type="radio"] {
        appearance: none;
        -webkit-appearance: none;
        background-color: #fff;
        margin: 0;
        font: inherit;
        color: currentColor;
        width: 1.15em;
        height: 1.15em;
        border: 2px solid #dc3545; /* 🔴 Red border */
        border-radius: 50%;
        display: grid;
        place-content: center;
        cursor: pointer;
        transition: border 0.2s ease-in-out;
    }

    .form-check-input[type="radio"]::before {
        content: "";
        width: 0.65em;
        height: 0.65em;
        border-radius: 50%;
        transform: scale(0);
        transition: 120ms transform ease-in-out;
        box-shadow: inset 1em 1em #dc3545; /* 🔴 Red inner dot */
    }

    .form-check-input[type="radio"]:checked::before {
        transform: scale(1);
    }

    .form-check-input[type="radio"]:checked {
        border-color: #dc3545; /* 🔴 Red outer ring when checked */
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
  📌 <strong class="me-1" style="color: red;">सभी सदस्य कृपया MID से ही पंजीकरण करे! </strong> 
    <span class="red-text">
        </span>
  </div>
</div>


<!-- Gap between navbar and banner -->
<div class="mb-4"></div>

<!-- Header Banner + Contact Info inside a Stylish Card -->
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


<!-- Main Content -->
<div class="container px-1"> <!-- Added padding -->
<form id="bookingForm" method="POST" action="{{ route('family-booking.store') }}">
            @csrf
            <div class="row g-2">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">  <span style="color: red;">*</span> नाम </label>  
                    <input type="text" name="name" class="form-control" style="border: 2px solid #333;" required>
                </div>
            
                <div class="col-md-3">
                    <label class="form-label fw-semibold">  <span style="color: red;">*</span> पिता/पति का नाम </label>  
                    <input type="text" name="father_name" class="form-control" style="border: 2px solid #333;" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">  <span style="color: red;">*</span> उम्र</label>
                    <input type="text" name="age" class="form-control" style="border: 2px solid #333;"  required>
                </div>  

                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">  <span style="color: red;">*</span> मोबाइल नंबर   </label>
                    <input type="text" name="phone" class="form-control" maxlength="10"  style="border: 2px solid #333;" required>
                </div>  

<div class="col-md-3 mb-3">
    <label class="form-label" style="color: red;">MID</label>
    <input type="text" name="mid" class="form-control" id="mid" maxlength="12" style="border: 2px solid #333;">
</div>


                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">  <span style="color: red;">*</span>  आधार कार्ड नंबर</label>
                      <input type="text" name="aadhar_number" class="form-control aadhar-check" maxlength="12" style="border: 2px solid #333;" required>
                    </div>

              <div class="col-md-3 mb-3">
                            <label class="form-label  fw-semibold">शहर <span style="color: red;">*</span> </label>
                            <div class="d-flex align-items-center">
                                <select name="city" class="form-select"></select>
                                <div id="cityLoader" class="loader" style="display: none;"></div>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label  fw-semibold">राज्य <span style="color: red;">*</span> </label>
                            <div class="d-flex align-items-center">
                                <select name="state" class="form-select"></select>
                                <div id="stateLoader" class="loader" style="display: none;"></div>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label  fw-semibold">अंचल <span style="color: red;">*</span></label>
                            <div class="d-flex align-items-center">
                                <select name="aanchal" class="form-select"></select>
                                <div id="aanchalLoader" class="loader" style="display: none;"></div>
                            </div>
                        </div>
<div class="col-md-3 mb-3">
    <label class="form-label fw-semibold">क्या आप वीर परिवार से हैं? <span style="color: red;">*</span></label>
    <div class="d-flex align-items-center gap-3">
        <div class="form-check">
            <input class="form-check-input" type="radio" name="is_veer_parivar" value="1" id="veerYes">
            <label class="form-check-label" for="veerYes">हाँ</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="is_veer_parivar" value="0" id="veerNo" checked>
            <label class="form-check-label" for="veerNo">नहीं</label>
        </div>
    </div>
</div>

<div class="col-md-3 mb-3" id="veer-relation-group" style="display: none;">
    <label class="form-label fw-semibold">रिश्ता <span style="color: red;">*</span></label>
    <select name="veer_relation" class="form-select">
        <option value="">-- चुनें --</option>
        <option value="Mother">माता</option>
        <option value="Father">पिता</option>
        <option value="Son">पुत्र</option>
        <option value="Daughter">पुत्री (विवाहित/अविवाहित)</option>
        <option value="brother">भाई</option>
        <option value="Sister"> बहन (विवाहित/अविवाहित)</option>
        <option value="Husband">पति</option>
        <option value="wife">पत्नि</option>
    </select>
</div>

<div class="col-md-3 mb-3" id="ms-name-group" style="display: none;">
    <label class="form-label fw-semibold">परिवार से दीक्षित म.सा.का नाम
 <span style="color: red;">*</span></label>
    <input type="text" name="ms_name" class="form-control" placeholder="परिवार से दीक्षित म.सा.का नाम
">
</div>


    <div class="col-md-3    mb-3   ">
    <label class="form-label fw-semibold">  <span style="color: red;">*</span>  क्या आपके साथ कोई सदस्य आ रहा है ?</label>
    <div class="border p-1 rounded">
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="family_coming" value="1" style="border: 2px solid #333;" required>
            <label class="form-check-label">हाँ</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="family_coming" value="0" style="border: 2px solid #333;" required>
            <label class="form-check-label">नहीं </label>
        </div>
    </div>
</div>

<div class="col-md-3 mb-3" id="people_count"  > 
    <label class="form-label fw-semibold">  <span style="color: red;">*</span>  आपके साथ आने वाले सदस्यों की संख्या  </label>
    <input type="number" name="no_of_people" class="form-control" id="no_of_people" min="1" max="10" style="border: 2px solid #333;"  required>
    <small id="people_error" class="text-danger d-none">आप अधिकतम 10 सादस्य का ही पंजीकरण  यहा करवा सकते है! </small>
</div>

<input type="hidden" name="total_persons" value="">

<div class="col-md-3 mb-3" id="children_count" style="display: none;"> 
    <label class="form-label fw-semibold">  
        <span style="color: red;">*</span>  बच्चो की संख्या 10 साल तक की  
    </label>
    <input type="number" name="no_of_children" class="form-control" id="no_of_children" style="border: 2px solid #333;"  required>
</div>


<!-- Family Members Details -->
<div id="family_members_section"></div>

<div class="col-md-3 mb-3 family-dependent">
    <label class="form-label fw-semibold">  <span style="color: red;">*</span>  कुल पुरुष </label>
    <input type="number" name="total_male" class="form-control" max="10" style="border: 2px solid #333;"  required>
</div>

<div class="col-md-3 mb-3 family-dependent">
    <label class="form-label fw-semibold">  <span style="color: red;">*</span>  कुल महिला </label>
    <input type="number" name="total_female" class="form-control"  max="10" style="border: 2px solid #333;"  required>
</div>

<div class="col-md-4 mb-4 family-dependent">
    <label class="form-label fw-semibold">  <span style="color: red;">*</span>  60 वर्ष से अधिक आयु का कोई व्यक्ति </label>
    <select id="sixty_plus_option" class="form-control" style="border: 2px solid #333;"  required>
        <option value="no">नहीं </option>
        <option value="yes">हाँ</option>
    </select>
</div>

<div class="col-md-1 mb-6 family-dependent" id="sixty_plus_male">
    <label class="form-label fw-semibold">  <span style="color: red;">*</span> संख्या पुरुष  </label>
    <input type="number" name="sixty_plus_male" class="form-control"  min="1" max="10" style="border: 2px solid #333;"  required>
</div>

<div class="col-md-1 mb-6 family-dependent" id="sixty_plus_female">
    <label class="form-label fw-semibold" >   संख्या  महिला </label>
    <input type="number" name="sixty_plus_female" class="form-control" min="1" max="10" style="border: 2px solid #333;"  required>
</div>



<div class="travel-details p-3 rounded shadow-sm bg-white"  border: 2px solid #007bff;>
    <h4 class="section-title text-center text-primary fw-bold mb-3">यात्रा विवरण (Travel Details)</h4>
    
    
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">  <span style="color: red;">*</span> आने का वाहन</label>
            <select name="travel_type" class="form-select shadow-sm" style="border: 2px solid #333;" required >
                            <option value="Train">🚆 ट्रैन</option>      
            <option value="Flight">✈️ विमान</option>
                <option value="Bus">🚌 बस</option>
                <option value="Car">🚗 कार</option>
            </select>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">  <span style="color: red;">*</span> आगमन की दिनांक</label>
            <input type="date" name="check_in_date" class="form-control shadow-sm rounded" style="border: 2px solid #333;" required>
        </div>


        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">  <span style="color: red;">*</span> आगमन का समय</label>
            <input type="time" name="check_in_time" class="form-control shadow-sm rounded" style="border: 2px solid #333;" required>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">  <span style="color: red;">*</span>  प्रस्थान की दिनांक</label>
            <input type="date" name="check_out_date" class="form-control shadow-sm rounded" style="border: 2px solid #333;" required>
        </div>

        

        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">  <span style="color: red;">*</span> प्रस्थान का समय</label>
            <input type="time" name="check_out_time" class="form-control shadow-sm rounded" style="border: 2px solid #333;" required >
        </div>
    </div>
    <button type="button" id="submitButton" class="btn btn-primary w-100 mt-3 fw-bold shadow">
    ✅ सबमिट करें
</button>

       </div>
            </div>
        </form>
    </div>
</div>

<!-- Footer  -->
<footer class="footer bg-dark text-white py-3">
    <div class="container text-center">
        <p class="mb-0">&copy; 2025 श्री साधुमार्गी जैन संघ | All Rights Reserved.</p>
    </div>
</footer>
   

<script>

let cachedFamilyData = {
    no_of_people: "",
    no_of_children: "",
    total_male: "",
    total_female: "",
    sixty_plus_option: "",
    sixty_plus_male: "",
    sixty_plus_female: "",
    members: [] 
};



$(document).on('input', '.name-field', function () {
    let cleanVal = $(this).val().replace(/[^a-zA-Z\u0900-\u097F .'-]/g, ''); // Hindi + English letters
    $(this).val(cleanVal);
});

   
$(document).ready(function () {

    let peopleCount = $("#people_count");
    let totalMale = $("input[name='total_male']").closest(".family-dependent");
    let totalFemale = $("input[name='total_female']").closest(".family-dependent");
    let sixtyPlusOption = $("#sixty_plus_option").closest(".family-dependent");
    let sixtyPlusMale = $("#sixty_plus_male").closest(".family-dependent");
    let sixtyPlusFemale = $("#sixty_plus_female").closest(".family-dependent");
    let noOfPeopleInput = $("input[name='no_of_people']");
    let familyMembersSection = $("#family_members_section");
    const nameRegex = "^[\\p{L} .'-]+$";       
    const aadharRegex = "^[0-9]{12}$"; 

    $('input[name="family_coming"]').on('change', function () {
            if ($(this).val() === '1') {
                $('#children_count').show();
            } else {
                $('#children_count').hide();
                $('#no_of_children').val(''); // Clear value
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


    // Function to toggle the 'required' attribute
    function toggleRequired(field, condition) {
        if (condition) {
            field.prop("required", true);
        } else {
            field.prop("required", false);
        }
    }

    // Add Family Member
  function addFamilyMember(index, data = null) {
    let memberDiv = $(`
        <div class="row border rounded p-2 mb-2 bg-light family-member" data-index="${index}">
            <div class="col-md-3 mb-2">
                <label class="form-label">सदस्य का नाम </label>
                <input type="text" name="family_members[${index}][name]"
                       class="form-control name-field" required>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label">सदस्य के  पिता/ पति का नाम </label>
                <input type="text" name="family_members[${index}][father_name]"
                       class="form-control name-field" required>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label">उम्र</label>
                <input type="number" name="family_members[${index}][age]"
                       class="form-control" min="0" required>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label">मोबाइल नंबर</label>
                <input type="tel" name="family_members[${index}][mobile]"
                       class="form-control" pattern="^[0-9]{10}$"
                       maxlength="10" title="10-अंकों का मोबाइल नंबर" required>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label">आधार नंबर </label>
                <input type="text" name="family_members[${index}][aadhar_number]"
                       class="form-control aadhar-field" maxlength="12"
                       pattern="^[0-9]{12}$" title="12-अंकों का आधार नंबर" required>
            </div>
            <div class="col-md-3 mb-2 d-flex align-items-center">
                <button type="button" class="btn btn-danger btn-sm remove-member mx-1">✖</button>
                <button type="button" class="btn btn-success btn-sm add-member">➕</button>
            </div>
        </div>
    `);

    // Pre-fill data if available
    if (data) {
        memberDiv.find(`[name='family_members[${index}][name]']`).val(data.name);
        memberDiv.find(`[name='family_members[${index}][father_name]']`).val(data.father_name);
        memberDiv.find(`[name='family_members[${index}][age]']`).val(data.age);
        memberDiv.find(`[name='family_members[${index}][mobile]']`).val(data.mobile);
        memberDiv.find(`[name='family_members[${index}][aadhar_number]']`).val(data.aadhar_number);
    }

    familyMembersSection.append(memberDiv);
    updatePeopleCount();
}


    // Update people count based on added family members
    function updatePeopleCount() {
        let count = $(".family-member").length;
        noOfPeopleInput.val(count);
    }

    // Generate family member fields based on the input number of people
    function generateFamilyMemberFields(count) {
        familyMembersSection.html("");
        for (let i = 1; i <= count; i++) {
            addFamilyMember(i);
        }
    }

    // Add new family member
    familyMembersSection.on("click", ".add-member", function () {
        let newIndex = $(".family-member").length + 1;
        if (newIndex > 20) {
            Swal.fire({
                icon: "warning",
                title: "Limit Exceeded",
                text: "You cannot add more than 20 members.",
            });
            return;
        }
        addFamilyMember(newIndex);
    });

    // Remove family member
    familyMembersSection.on("click", ".remove-member", function () {
        $(this).closest(".family-member").remove();
        updatePeopleCount();
    });

    // Validate the number of people
    noOfPeopleInput.on("blur", function () {
        let count = parseInt($(this).val());
        if (isNaN(count) || count < 1 || count > 20) {
            Swal.fire({
                icon: "error",
                title: "Invalid Number",
                text: "Number of people must be between 1 and 20.",
            });
            $(this).val("");
            familyMembersSection.html("");
        } else {
            generateFamilyMemberFields(count);
        }
    });

    // Hide family-related fields
    function hideFamilyFields() {
        peopleCount.hide();
        totalMale.hide();
        totalFemale.hide();
        sixtyPlusOption.hide();
        sixtyPlusMale.hide();
        sixtyPlusFemale.hide();
        familyMembersSection.html("");
    }

    hideFamilyFields();

    // Toggle the visibility of family fields based on radio selection
  function toggleFamilyFields(show) {
    if (show) {
        // Restore family fields
        peopleCount.show();
        totalMale.show();
        totalFemale.show();
        sixtyPlusOption.show();

        $("#no_of_people").val(cachedFamilyData.no_of_people);
        $("#no_of_children").val(cachedFamilyData.no_of_children);
        $("input[name='total_male']").val(cachedFamilyData.total_male);
        $("input[name='total_female']").val(cachedFamilyData.total_female);
        $("#sixty_plus_option").val(cachedFamilyData.sixty_plus_option);
        $("input[name='sixty_plus_male']").val(cachedFamilyData.sixty_plus_male);
        $("input[name='sixty_plus_female']").val(cachedFamilyData.sixty_plus_female);

        // Recreate family members
        familyMembersSection.empty();
        cachedFamilyData.members.forEach((member, index) => {
            addFamilyMember(index, member); // Pass data here
        });
    } else {
        // Cache the data before hiding
        cachedFamilyData.no_of_people = $("#no_of_people").val();
        cachedFamilyData.no_of_children = $("#no_of_children").val();
        cachedFamilyData.total_male = $("input[name='total_male']").val();
        cachedFamilyData.total_female = $("input[name='total_female']").val();
        cachedFamilyData.sixty_plus_option = $("#sixty_plus_option").val();
        cachedFamilyData.sixty_plus_male = $("input[name='sixty_plus_male']").val();
        cachedFamilyData.sixty_plus_female = $("input[name='sixty_plus_female']").val();

        // Cache each family member's data
        cachedFamilyData.members = [];
        $(".family-member").each(function () {
            let $row = $(this);
            let index = $row.data("index");
            cachedFamilyData.members.push({
                name: $row.find(`[name='family_members[${index}][name]']`).val(),
                father_name: $row.find(`[name='family_members[${index}][father_name]']`).val(),
                age: $row.find(`[name='family_members[${index}][age]']`).val(),
                mobile: $row.find(`[name='family_members[${index}][mobile]']`).val(),
                aadhar_number: $row.find(`[name='family_members[${index}][aadhar_number]']`).val()
            });
        });

        hideFamilyFields();
    }
}


    // Toggle the visibility of sixty-plus fields
    function toggleSixtyPlusFields() {
        if ($("#sixty_plus_option").val() === "yes") {
            sixtyPlusMale.show();
            sixtyPlusFemale.show();
        } else {
            sixtyPlusMale.hide();
            sixtyPlusFemale.hide();
        }
    }

 $(document).ready(function () {
    // 🛑 Block alphabet characters on Aadhaar input
    $(document).on('input', 'input[name="aadhar_number"], input[name^="family_members"][name$="[aadhar_number]"]', function () {
        this.value = this.value.replace(/[^0-9]/g, ''); // Allow only numbers
    });





    // ✅ Check for existing Aadhaar on blur
   $(document).on('blur', 'input[name="aadhar_number"], input[name^="family_members"][name$="[aadhar_number]"]', function () {
    let aadharInput = $(this);
    let aadharNumber = aadharInput.val().trim();

    // Skip if not 12 digits
     if (!/^\d{12}$/.test(aadharNumber)) {
        Swal.fire({
            icon: 'warning',
            title: 'अवैध आधार नंबर',
            text: 'कृपया 12 अंकों का वैध आधार नंबर दर्ज करें।',
            confirmButtonText: 'ठीक है'
        });
        aadharInput.val('');
        return;
    }


    // 🔁 Check duplicate within the form
    let duplicate = false;
    $('input[name="aadhar_number"], input[name^="family_members"][name$="[aadhar_number]"]').not(this).each(function () {
        if ($(this).val().trim() === aadharNumber) {
            duplicate = true;
            return false;
        }
    });

    if (duplicate) {
        Swal.fire({
            icon: 'error',
            title: 'डुप्लीकेट आधार नंबर',
            text: 'यह आधार नंबर पहले से दर्ज किया गया है। कृपया अलग नंबर डालें।',
            confirmButtonText: 'ठीक है'
        });
        aadharInput.val('');
        return;
    }

    // 🟢 If no duplicate, then check with backend
    $.ajax({
        url: "{{ route('check.aadhar') }}",
        method: 'POST',
        data: {
            aadhar_number: aadharNumber,
            _token: '{{ csrf_token() }}'
        },
        success: function (response) {
            if (response.exists) {
                Swal.fire({
                    icon: 'error',
                    title: 'Duplicate Aadhaar (Server)',
                    text: 'यह आधार नंबर पहले से डेटाबेस में मौजूद है।',
                    confirmButtonText: 'ठीक है'
                });
                aadharInput.val('');
            }
        }
    });
});





});

$(document).ready(function () {
    // Allow only letters and space in name and father's name
    $('input[name="name"], input[name="father_name"]').on('input', function () {
        this.value = this.value.replace(/[^a-zA-Z\u0900-\u097F\s]/g, ''); // English + Hindi + spaces
    });
});

$(document).ready(function () {
    // Allow only digits in phone and aadhar_number fields
    $('input[name="phone"], input[name="aadhar_number"], input[name="age"]').on('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '');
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



    // Event for "Family Coming" selection
    $("input[name='family_coming']").on("change", function () {
        toggleFamilyFields($(this).val() === "1");
    });

    // Event for "Sixty Plus Option" selection
    $("#sixty_plus_option").on("change", function () {
        toggleSixtyPlusFields();
    });

    // Handle hidden fields visibility based on trigger
    $("#trigger").change(function() {
        if ($(this).val() === "yes") {
            $("#hiddenFields").removeClass("hidden");
            $("#extraInfo").prop("required", true);
        } else {
            $("#hiddenFields").addClass("hidden");
            $("#extraInfo").prop("required", false);
        }
    });

    $("#submitButton").on("click", function (e) {
        e.preventDefault(); // Stop default form submission


         let familyComing = $("input[name='family_coming']:checked").val();

    // Step 0: If "No", clear all related values
    if (familyComing === "0") {
        // Clear all family-related values before submission
        $("input[name='no_of_people']").val("");
        $("input[name='no_of_children']").val("");
        $("input[name='total_male']").val("");
        $("input[name='total_female']").val("");
        $("input[name='sixty_plus_male']").val("");
        $("input[name='sixty_plus_female']").val("");
        $("#sixty_plus_option").val("no");
        $("#family_members_section").html(""); // remove family member blocks
    }


        // Step 1: Validate required visible fields
        let invalidFields = [];
        $("#bookingForm")
            .find("input, select, textarea")
            .each(function () {
                let $el = $(this);
                if ($el.is(":visible") && $el.prop("required") && !$el.val()) {
                    invalidFields.push($el);
                }
            });

        if (invalidFields.length > 0) {
            Swal.fire({
                icon: "error",
                title: "⚠️ सभी जरूरी फ़ील्ड भरें",
                text: "कृपया सभी दिखाई दे रहे आवश्यक फ़ील्ड भरें।",
                confirmButtonText: "ठीक है"
            });
            invalidFields[0].focus();
            return;
        }

        // Step 2: Confirmation dialog
        Swal.fire({
            title: "पुष्टि करें",
            text: "क्या आप वाकई फॉर्म सबमिट करना चाहते हैं?",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "हाँ, सबमिट करें",
            cancelButtonText: "नहीं"
        }).then((result) => {
            if (result.isConfirmed) {
                let formData = new FormData($("#bookingForm")[0]);
                $("#formLoader").show();

                $.ajax({
                    url: "{{ route('family-booking.store') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                    },
                    success: function (response) {
                        $("#formLoader").hide();

                        if (response.success && response.redirect) {
                            // Optional success alert before redirect
                            Swal.fire({
                                icon: "success",
                                title: "✅ सफलतापूर्वक सबमिट",
                                text: "आपका फॉर्म सफलतापूर्वक सबमिट हो गया है।",
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = response.redirect;
                            });
                        } else {
                            Swal.fire("Success", "फॉर्म सबमिट हुआ!", "success");
                            $("#bookingForm")[0].reset();
                        }
                    },
                    error: function (xhr) {
                        $("#formLoader").hide();

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            let msg = "";
                            $.each(errors, function (key, val) {
                                msg += val[0] + "\n";
                            });

                            Swal.fire("Validation Error", msg, "error");
                        } else {
                            Swal.fire("Error", "कुछ गलत हो गया है।", "error");
                        }
                    }
                });
            }
        });
    });


});

</script>
<script>
    document.querySelectorAll('input[name="is_veer_parivar"]').forEach((elem) => {
        elem.addEventListener('change', function() {
            const relationGroup = document.getElementById('veer-relation-group');
            const nameGroup = document.getElementById('ms-name-group'); // 👈 New line added

            if (this.value == '1') {
                relationGroup.style.display = 'block';
                nameGroup.style.display = 'block'; // 👈 Show ms_name field
            } else {
                relationGroup.style.display = 'none';
                nameGroup.style.display = 'none'; // 👈 Hide ms_name field
                document.querySelector('select[name="veer_relation"]').value = '';
                document.querySelector('input[name="ms_name"]').value = ''; // 👈 Clear value
            }
        });
    });
</script>

<!-- Bootstrap 5 CSS  --> 
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap 5 JS (Modal के लिए ज़रूरी)  -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


</body>
</html>





