<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Laravel AJAX Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&amp;display=swap" rel="stylesheet">

    <!-- CSS -->
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<style>
    .red-text {
  color: red;
}

    </style>
</head>
<body>



<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg"> 
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">🌟 स्वागत है! 🌟</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>जय गुरु नाना, जय गुरु राम</p>

                <p>श्री अखिल भारतवर्षीय साधुमार्गी जैन संघ के तीनों इकाइयों की कार्यसमिति बैठकें गंगाशहर-भीनासर (बीकानेर) में आयोजित होंगी—</p>

                <ul>
                    <li>🔹 <strong>श्री अखिल भारतवर्षीय साधुमार्गी जैन संघ</strong><br>
                         ➡ सत्र-1: 29 अप्रैल 2025, दोपहर 04:15 बजे<br>
                         ➡ सत्र-2: 29 अप्रैल 2025, रात्रि 08:15 बजे</li>
                    <li>🔹 <strong>श्री अखिल भारतवर्षीय साधुमार्गी जैन महिला समिति</strong><br>
                         ➡ 28 अप्रैल 2025, रात्रि 08:15 बजे</li>
                    <li>🔹 <strong>श्री अखिल भारतवर्षीय साधुमार्गी जैन समता युवा संघ</strong><br>
                         ➡ 29 अप्रैल 2025, दोपहर 04:15 बजे</li>
                </ul>
                
                <p>सभी संघ पदाधिकारी, कार्यसमिति सदस्य एवं प्रवृत्ति संयोजक सादर आमंत्रित हैं। कृपया <strong>15 अप्रैल 2025</strong> तक अपने आगमन एवं प्रस्थान की जानकारी साझा करें ताकि आवास-निवास की समुचित व्यवस्था की जा सके।</p>
            </div>
        </div>
    </div>
</div>




<nav class="navbar navbar-dark bg-primary">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a class="navbar-brand text-white d-flex align-items-center" href="#">
      <img src="{{ asset('images/logo.png') }}" alt="Logo" width="50" height="34" class="me-2">
      ⚡ श्री अखिल भारतवर्षीय साधुमार्गी जैन संघ 📝
    </a>
    <a href="{{ route('home') }}" class="btn btn-light">Home</a>
  </div>
</nav>

<div class="container mt-3">
  <div class="alert alert-warning text-center d-flex align-items-center justify-content-center flex-wrap">
    📌 <strong class="me-1">सूचना:यह फॉर्म सिर्फ कार्यसमिति बैठक में आमंत्रित सदस्यों के लिए है!</strong> 
    <span class="red-text">
    <strong >  सभी सदस्य कृपया MID से ही पंजीकरण करे! </strong> 
    </span>
  </div>
</div>


  <div class="alert alert-danger d-flex align-items-center justify-content-center flex-wrap">
    📌 <strong class="me-1">सुचना:</strong> परिवार / मित्रजन के साथ आने वाले अमंत्रित कार्यसमिति सदस्य अपना पंजीकरण स्थानिया संग के आवास-निवास कार्यालय में कराएं!
  </div>
</div>



<div class="container">
    <div class="card">
        <form id="combinedForm" method="post">
            @csrf   
            <div class="header-container text-center p-2 rounded shadow-sm" style="background: linear-gradient(to right,rgb(99, 122, 146), #dff3ff); border: 4px solid #007bff;">
    <div class="banner bg-danger text-white p-3 rounded" style="display: inline-block; padding: 10px 20px; font-size: 22px; font-weight: bold;">
        कार्यसमिति बैठक (सत्र 23-25)
    </div>
    
    <h2 class="mt-2" style="color: #002f6c; font-weight: bold; text-shadow: 1px 1px 3px rgba(25, 2, 2, 0.2);">
    स्थान - गंगाशहर - भीनासर / जिला - बीकानेर (राजस्थान)
    </h2>
    
    <h3 class="text-danger fw-bold">28-29 अप्रैल 2025</h3>
</div>
<div class="container px-4"> <!-- Added padding   -->
            <hr>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label"> 
                    <span style="color: red;">*</span>    यात्रा प्रमुख का नाम</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

               

                <div class="col-md-3 mb-3">
  <label class="form-label">
    <span style="color: red;">*</span> मोबाइल नंबर 10 अंको में
  </label>
  <input type="text" name="phone" class="form-control" maxlength="10" required>
</div>

               

                <div class="col-md-3 mb-3">
    <label class="form-label" style="color: red;">MID</label>
    <input type="text" name="mid" class="form-control">
</div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">
                    <span style="color: red;">*</span>आधार कार्ड नंबर</label>
                    <input type="text" name="aadhar_number" class="form-control" maxlength="12" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">
                    <span style="color: red;">*</span>शहर </label>
                    <select name="city" class="form-select">
                        <option value="City1">City1</option>
                        <option value="City2">City2</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">
                    <span style="color: red;">*</span>
                    राज्य</label>
                    <select name="state" class="form-select">
                        <option value="State1">State1</option>
                        <option value="State2">State2</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">
                    <span style="color: red;">*</span>अंचल</label>
                    <select name="aanchal" class="form-select">
                        <option value="Aanchal1">Aanchal1</option>
                        <option value="Aanchal2">Aanchal2</option>
                    </select>
                </div>
 <!-- Department Section -->
 <div class="col-md-8 mb-3">
    <label class="form-label"><span style="color: red;">*</span> आप संघ के किस इकाई से सम्बंध रखते हैं</label>
    <div class="department-container border p-3 rounded">
        <div class="d-flex align-items-center flex-wrap gap-3">
            <label class="form-check-label d-flex align-items-center gap-6">
                <input type="radio" name="department" value="श्री संघ" required> श्री संघ
            </label>
            <label class="form-check-label d-flex align-items-center gap-6">
                <input type="radio" name="department" value="महिला समिति" required> महिला समिति
            </label>
            <label class="form-check-label d-flex align-items-center gap-6">
                <input type="radio" name="department" value="युवा संघ"> युवा संघ
            </label>
        </div>
    </div>
</div>

<!-- Post Section -->
<div class="col-md-12 mb-3">
    <label class="form-label">
    <span style="color: red;">*</span>आप संघ में किस पद पर हैं ?</label>
    <div class="post-container border">
        <label class="form-check-label">
            <input type="radio" name="post" value="PST" required> PST
        </label>
        <label class="form-check-label">
            <input type="radio" name="post" value="Ex-PST" required> Ex-PST
        </label>
        <label class="form-check-label">
            <input type="radio" name="post" value="शिखर सदस्य"> शिखर सदस्य
        </label>
        <label class="form-check-label">
            <input type="radio" name="post" value="महाप्रभावक सदस्य"> महाप्रभावक सदस्य
        </label>
        <label class="form-check-label">
            <input type="radio" name="post" value="नियामक परिषद"> नियामक परिषद
        </label>
        <label class="form-check-label">
            <input type="radio" name="post" value="राष्ट्रीय प्रभारी"> राष्ट्रीय प्रभारी (युवा संघ)
        </label>
        <label class="form-check-label">
            <input type="radio" name="post" value="संभाग प्रमुखा"> संभाग प्रमुखा (महिला समिति)
        </label>
        <label class="form-check-label">
            <input type="radio" name="post" value="उपाध्यक्ष/मंत्री"> उपाध्यक्ष/मंत्री
        </label>
        <label class="form-check-label">
            <input type="radio" name="post" value="कार्यसमिति सदस्य"> कार्यसमिति सदस्य
        </label>
        <!-- <label class="form-check-label">
            <input type="radio" name="post" value="स्थानीय अध्यक्ष/मंत्री"> स्थानीय अध्यक्ष/मंत्री
        </label> -->
        <label class="form-check-label">
            <input type="radio" name="post" value="प्रवृत्ति संयोजिका/संयोजक/ संयोजन मण्डल सदस्य">प्रवृत्ति संयोजिका / संयोजक/ संयोजन मण्डल सदस्य
        </label>
        <label class="form-check-label">
            <input type="radio" name="post" value="विशेष आमंत्रित"> विशेष आमंत्रित
        </label>
        <!-- <label class="form-check-label">
            <input type="radio" name="post" value="Other" id="otherPost"> अन्य
        </label>
        <input type="text" name="other_post" class="form-control mt-2" id="otherPostField" placeholder="आपका पद ">
    </div> -->
    
</div>
<div class="row align-items-center">
    <!-- ✅ उपस्थिति प्रश्न (छोटा साइज - 5 कॉलम) -->
    <div class="col-md-5 mb-3">
        <label class="form-label fw-bold">  <span style="color: red;">*</span>क्या आप कार्यसमिति बैठक हेतु कवर्धा में उपस्थित हो रहे हैं ?*</label>
        <div class="border rounded p-3 bg-light text-dark" style="border: 2px solid #007bff;">
            <div class="d-flex gap-4">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="is_coming" value="1" id="is_coming_yes" required style="accent-color: #28a745;">
                    <label class="form-check-label fw-semibold text-success" for="is_coming_yes">हाँ</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="is_coming" value="0" id="is_coming_no" required style="accent-color: #dc3545;">
                    <label class="form-check-label fw-semibold text-danger" for="is_coming_no">नहीं</label>
                </div>
            </div>
        </div>
    </div>

    <!-- ✅ रहने की व्यवस्था (बड़ा साइज - 7 कॉलम, पहले से छुपा हुआ) -->
    <div class="col-md-7 mb-3 stay-arrangement" style="display: none;">
    <label class="form-label fw-semibold">  <span style="color: red;">*</span>रहने की व्यवस्था*</label>
        <div class="p-3 border rounded bg-light" style="border: 2px solid #28a745;">
            <div class="d-flex gap-4">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="stay_arrangement" value="संघ की व्यवस्था" id="stay_sangh" required>
                    <label class="form-check-label text-success" for="stay_sangh">संघ की व्यवस्था</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="stay_arrangement" value="स्वयं की व्यवस्था" id="stay_self" required>
                    <label class="form-check-label text-danger" for="stay_self">स्वयं की व्यवस्था</label>
                </div>
            </div>
        </div>
    </div>
</div>
<button type="submit" class="btn btn-primary w-100 mt-3" id="submitBtn" style="display:none;">✅ सबमिट करें</button>
<div class="travel-details p-3 rounded shadow-sm bg-white" style="display:none; border: 2px solid #007bff;">
    <h4 class="section-title text-center text-primary fw-bold mb-3">यात्रा विवरण (Travel Details)</h4>
    
    
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">  <span style="color: red;">*</span>आने का वाहन</label>
            <select name="travel_type" class="form-select shadow-sm" >
            <option value="Train">🚆 ट्रैन</option> 
                <option value="Flight">✈️ विमान</option> 
                <option value="Bus">🚌 बस</option>
                <option value="Car">🚗 कार</option>
            </select>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">  <span style="color: red;">*</span>आगमन की दिनांक</label>
            <input type="date" name="check_in_date" class="form-control shadow-sm rounded" >
        </div>


        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">  <span style="color: red;">*</span>आगमन का समय</label>
            <input type="time" name="check_in_time" class="form-control shadow-sm rounded" >
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">  <span style="color: red;">*</span>प्रस्थान की दिनांक</label>
            <input type="date" name="check_out_date" class="form-control shadow-sm rounded" >
        </div>

        

        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">  <span style="color: red;">*</span>प्रस्थान का समय</label>
            <input type="time" name="check_out_time" class="form-control shadow-sm rounded" >
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 mt-3 fw-bold shadow">✅ सबमिट करें</button>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function () {
    let isAlertOpen = false;

    // ✅ पहले सब कुछ छुपाएँ
    $(".travel-details").hide();
    $(".stay-arrangement").hide();
    $("#submitBtn").hide();
    $("#otherPostField").hide();

    // ✅ "क्या आप आ रहे हैं?" (Yes/No) का Event
    $("input[name='is_coming']").change(function () {
        if ($(this).val() == "1") {
            $(".stay-arrangement").show(); // रहने की व्यवस्था दिखाएँ
            $(".stay-arrangement input").prop("disabled", false).attr("required", true);
            $("#submitBtn").hide();
        } else {
            $(".stay-arrangement, .travel-details").hide();
            $(".stay-arrangement input, .travel-details input").prop("disabled", true).removeAttr("required");
            $("#submitBtn").show();
        }
    });

    // ✅ रहने की व्यवस्था चेंज इवेंट
    $("input[name='stay_arrangement']").change(function () {
        if ($(this).val() === "संघ की व्यवस्था") {
            $(".travel-details").show();
            $(".travel-details input").prop("disabled", false).attr("required", true);
            $("#submitBtn").hide();
        } else {
            $(".travel-details").hide();
            $(".travel-details input").prop("disabled", true).removeAttr("required");
            $("#submitBtn").show();
        }
    });

    // ✅ नाम फील्ड वैलिडेशन (केवल अक्षर + ऑटो अपरकेस)
    $("input[name='name']").on("input", function () {
        this.value = this.value.replace(/[^a-zA-Z\s]/g, '').toUpperCase();
    }).attr("required", true);

    // ✅ मोबाइल और आधार नंबर इनपुट क्लीनर (सिर्फ अंक)  
    $("input[name='phone'], input[name='aadhar_number']").on("input", function () {
        this.value = this.value.replace(/\D/g, '');
    }).attr("required", true);

    // ✅ मोबाइल नंबर वैलिडेशन
    $("input[name='phone']").on("blur", function () {
        if (!isAlertOpen) {
            checkLength(this, 10, "मोबाइल नंबर");
        }
    });

    // ✅ आधार नंबर वैलिडेशन और डुप्लीकेट चेक
    $("input[name='aadhar_number']").on("blur", function () {
        if (!isAlertOpen) {
            validateAadhar(this, 12);
        }
    });

    function checkLength(field, length, fieldName) {
        let $field = $(field);
        let value = $field.val().trim();

        if (value.length !== length) {
            isAlertOpen = true; 
            Swal.fire("Error!", `${fieldName} को ${length} अंकों का होना चाहिए.`, "error").then(() => {
                $field.val("");
                setTimeout(() => { 
                    isAlertOpen = false;
                }, 10);
            });
        }
    }
    function checkDuplicateAadhar($field) {
        let value = $field.val().trim();
        if (value) {
            $.ajax({
                url: "/check-duplicate",
                type: "POST",
                data: { aadhar_number: value },
                success: function (response) {
                    if (response.exists) {
                        isAlertOpen = true;
                        Swal.fire("Error!", "आधार नंबर पहले से मौजूद है! कृपया अलग विवरण दर्ज करें.", "error").then(() => {
                            $field.val(""); 
                            setTimeout(() => { 
                                isAlertOpen = false;
                            }, 10);
                        });
                    }
                },
                error: function () {
                    Swal.fire("Error!", "Duplicate check failed. Try again.", "error");
                }
            });
        }
    }

    function validateAadhar(field, length) {
        let $field = $(field);
        let value = $field.val().trim();

        if (value.length !== length) {
            isAlertOpen = true;
            Swal.fire("Error!", `आधार नंबर को ${length} अंकों का होना चाहिए.`, "error").then(() => {
                $field.val("");
                setTimeout(() => { 
                    isAlertOpen = false;
                }, 10);
            });
            return; 
        }
        checkDuplicateAadhar($field);
    }

    // ✅ फ़ॉर्म सबमिट इवेंट
    $("#combinedForm").submit(function (e) {
        e.preventDefault();
        Swal.fire({
            title: "Confirm Submission",
            text: "क्या आप सभी जानकारी सही से भर चुके हैं?",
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
                    beforeSend: function () {
                        Swal.fire({
                            title: "Processing...",
                            text: "कृपया प्रतीक्षा करें...",
                            icon: "info",
                            showConfirmButton: false,
                            allowOutsideClick: false
                        });
                    },
                    success: function (response) {
                        Swal.fire("Success!", response.message, "success");
                        $("#combinedForm")[0].reset();
                        $(".travel-details, .stay-arrangement").hide();
                        $("#submitBtn").hide();
                    },
                    error: function () {
                        Swal.fire("Error!", "Submission failed. Try again.", "error");
                    }
                });
            }
        });
    });

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });
});

</script>
</body>
</html>  

