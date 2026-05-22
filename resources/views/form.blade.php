    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SABSJS-KSM </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Amita:wght@400;700&display=swap" rel="stylesheet"> 
    <link href="https://fonts.googleapis.com/css2?family=Mukta:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
<style>
        .red-text {
            color: red;
        }

        /* Premium Header Styles */
        .premium-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #4facfe 75%, #00f2fe 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            padding: 1.5rem 0;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            position: relative;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .header-content {
            position: relative;
            z-index: 2;
        }

        .logo-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: inline-block;
        }

        .logo-container:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 12px 48px rgba(0, 0, 0, 0.25);
        }

        .logo-img {
            height: 70px;
            width: auto;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
            transition: transform 0.3s ease;
        }

        .logo-img:hover {
            transform: scale(1.05);
        }

        .header-title {
            color: #ffffff;
            font-family: 'Amita', cursive;
            font-size: 2rem;
            font-weight: 700;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
            margin: 1rem 0 0.5rem 0;
            letter-spacing: 1px;
            animation: fadeInUp 1s ease;
        }

        .header-subtitle {
            color: #f0f0f0;
            font-family: 'Mukta', sans-serif;
            font-size: 1rem;
            font-weight: 500;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.2);
            margin: 0;
            animation: fadeInUp 1.2s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .logo-img {
                height: 55px;
            }
            .header-title {
                font-size: 1.5rem;
            }
            .header-subtitle {
                font-size: 0.9rem;
            }
            .premium-header {
                padding: 1.2rem 0;
            }
            .header-content {
                flex-direction: column !important;
                text-align: center !important;
            }
            .logo-container {
                margin-right: 0 !important;
                margin-bottom: 0.8rem !important;
            }
        }

        @media (max-width: 576px) {
            .logo-img {
                height: 50px;
            }
            .header-title {
                font-size: 1.2rem;
            }
            .header-subtitle {
                font-size: 0.8rem;
            }
        }

        .brand-lg {
            font-size: 30px;
            font-family: 'Amita', cursive;
        }
        
        .brand-sm {
            font-size: 30px;
            font-family: 'Amita', cursive;
        }
        
        .ui-autocomplete {
            z-index: 99999 !important;
            background-color: white;
            border: 1px solid #ced4da;
            max-height: 200px;
            overflow-y: auto;
        }

        .loader {
            display: inline-block;
            width: 18px;
            height: 18px;
            border: 2px solid #ccc;
            border-top: 2px solid #007bff;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
            margin-left: 8px;
            vertical-align: middle;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

</style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Optional Bootstrap 5 Theme for Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.3.0/dist/select2-bootstrap4.min.css" rel="stylesheet" />

</head>
<body>


 
<!-- Modal -->
<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content shadow-lg border-0 rounded-4">
            
            <!-- Header -->
            <div class="modal-header bg-light border-bottom">
                <h5 class="modal-title fw-bold text-primary">
                    🌟 स्वागत है! 🌟
                </h5>
                <button type="button" class="btn-close" 
                        data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body p-3 p-sm-4" style="line-height: 1.7;">
                <p class="fs-6 fs-sm-5 text-center fw-semibold text-primary mb-3">
                    जय गुरु नाना 🙏 | जय गुरु राम 🙏
                </p>

                <p class="mb-4 small small-sm">
                    श्री अखिल भारतवर्षीय साधुमार्गी जैन संघ की राष्ट्रीय संघ एवं महिला समिति की कार्यकारिणी बैठकें  <br>
                                        <strong>📍 स्थान: किशनगढ़-दूदू (सिद्धिम ग्लोबल स्कूल प्रांगण में)  </strong>प्रस्तावित हैं।

                </p>

                <!-- Sessions List -->
                <div class="mb-4">
                    <h6 class="fw-bold text-success fs-6 fs-sm-5">🔹 श्री अखिल भारतवर्षीय साधुमार्गी जैन संघ</h6>
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item small">सत्र-1➡ </strong> 01 जुलाई 2026, दोपहर 3:00 बजे से</li>                   

                        <li class="list-group-item small">सत्र-2➡ </strong> 01 जुलाई 2026, रात्रि 8:15 बजे से</li>
                    </ul>

                    <h6 class="fw-bold text-danger fs-6 fs-sm-5">🔹 श्री अखिल भारतवर्षीय साधुमार्गी जैन महिला समिति</h6>
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item small">➡ </strong> 01 जुलाई 2026, दोपहर 3:00 बजे से</li>     
                    </ul>

                    <h6 class="fw-bold text-info fs-6 fs-sm-5">🔹 संयुक्त बैठक</h6>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item small">समन्वय सत्र➡ </strong> 02 जुलाई, 2026 (गुरुवार), दोपहर 1:30 बजे से </li>     
                    </ul>
                </div>

                <!-- Highlight Notice -->
                <div class="alert alert-warning text-center fw-semibold small" role="alert">
                    📝 कृपया <strong> 15 जून 2026 </strong> तक अपने आगमन एवं प्रस्थान की जानकारी साझा करें <br>
                    ताकि आवास-निवास की समुचित व्यवस्था की जा सके।
                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer flex-column flex-sm-row">
                <button type="button" class="btn btn-danger w-100 w-sm-auto px-4" data-bs-dismiss="modal">❌ Close</button>
            </div>
        </div>
    </div>
</div>







  <!-- Premium Header with Logo and Gradient -->
  <header class="premium-header">
    <div class="container">
        <div class="header-content d-flex align-items-center justify-content-center flex-wrap">
            <!-- Logo -->
            <div class="logo-container me-3 mb-3 mb-md-0">
                <img src="{{ asset('images/logo.png') }}" alt="संघ लोगो" class="logo-img">
            </div>
            
            <!-- Title and Subtitle -->
            <div class="text-center text-md-start">
                <h1 class="header-title mb-2">
                    श्री अखिल भारतवर्षीय साधुमार्गी जैन संघ
                </h1>
                <!-- <p class="header-subtitle mb-0">
                    🙏 जय गुरु नाना | जय गुरु राम 🙏
                </p> -->
            </div>
        </div>
    </div>
  </header>



    <!-- Notification Section -->
    <div class="container mt-3">

        <div class="alert alert-warning text-center">
            <p class="mb-2">
                📌 <strong class="me-1">सूचना:- यह फॉर्म सिर्फ कार्यसमिति बैठक में आमंत्रित सदस्यों के लिए है!</strong>
                <span class="red-text">
                    <strong> सभी सदस्य कृपया MID के साथ रजिस्टर्ड मोबाइल नंबर से ही पंजीकरण करे | </strong>
                </span>
            </p>
            <div class="text-start d-inline-block mt-2" style="max-width: 800px;">
                <strong class="d-block mb-1">ग्रुप में आने वाले प्रत्येक व्यक्ति के लिए अलग-अलग ऑनलाइन पंजीकरण अनिवार्य है।</strong>
                <ul class="mb-0 ps-3">
                    <li><strong>एक व्यक्ति, एक एंट्री:</strong> प्रत्येक सदस्य केवल अपनी व्यक्तिगत एंट्री ही कर सकता है।</li>
                    <li><strong>साथ आने वालों के लिए:</strong> उनके साथ आने वाले अन्य सदस्यों को अलग फॉर्म भरकर अपनी एंट्री दर्ज करनी होगी ताकि आपकी आवास की सुनिश्चित व्यवस्था की जा सके।</li>
                </ul>
            </div>
        </div>
 </div>



    <div class="container-fluid px-0">
        <div class="card">
            <form id="combinedForm">
                @csrf
                <div class="header-container text-center">
                    <img src="{{ asset('images/ksm1.png') }}" alt="कार्यसमिति बैठक" class="img-fluid w-100" style="max-width: 100%; height: auto;">
                </div>
                <div class="container px-4">
                    <!-- Added padding -->
                    <hr>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">मोबाइल नंबर 10 अंको में <span style="color: red;">*</span> </label>
                            <input type="text" name="phone" class="form-control" maxlength="10" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label"> नाम <span style="color: red;">*</span> </label>
                            <input type="text" name="name" class="form-control" required>
                            <div id="nameLoader" class="loader" style="display: none;"></div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">पिता का नाम <span style="color: red;">*</span></label>
                            <input type="text" name="father_name" id="father_name_field" class="form-control" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label"><span style="color: red;">MID*</span></label>
                            <input type="text" name="mid" class="form-control" id="member_id_field">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">आधार कार्ड नंबर</label>
                            <input type="text" name="aadhar_number" class="form-control" maxlength="12">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">शहर <span style="color: red;">*</span> </label>
                            <div class="d-flex align-items-center">
                                <select name="city" class="form-select"></select>
                                <div id="cityLoader" class="loader" style="display: none;"></div>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">राज्य <span style="color: red;">*</span> </label>
                            <div class="d-flex align-items-center">
                                <select name="state" class="form-select"></select>
                                <div id="stateLoader" class="loader" style="display: none;"></div>
                            </div>
                        </div>

                        <div class="col-md-5 mb-3">
                            <label class="form-label">अंचल <span style="color: red;">*</span></label>
                            <div class="d-flex align-items-center">
                                <select name="aanchal" class="form-select"></select>
                                <div id="aanchalLoader" class="loader" style="display: none;"></div>
                            </div>
                        </div>



                        <!-- Department Section -->
                        <div class="col-md-8 mb-3">
                            <label class="form-label">आप संघ के किस इकाई से सम्बंध रखते हैं <span style="color: red;">*</span> </label>
                            <div class="department-container border">
                                <label class="form-check-label">
                                    <input type="radio" name="department" value="SHRI SANGH" required> श्री संघ
                                </label>
                                <label class="form-check-label">
                                    <input type="radio" name="department" value="MAHILA SAMITI" required> महिला समिति
                                </label>
                                <label class="form-check-label">
                                    <input type="radio" name="department" value="YUVA SANGH"> युवा संघ
                                </label>
                            </div>
                        </div>


                        <!--</div>-->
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
                                    <input type="radio" name="post" value="SIKHAR SADASYA"> शिखर सदस्य
                                </label>
                                <label class="form-check-label">
                                    <input type="radio" name="post" value="MAHAPRABHAVAK SADASYA"> महाप्रभावक सदस्य
                                </label>
                                <label class="form-check-label">
                                    <input type="radio" name="post" value="NIYAMAK PARISHAD"> नियामक परिषद
                                </label>
                                <label class="form-check-label">
                                    <input type="radio" name="post" value="RASHTRIYA PRABHARI"> राष्ट्रीय प्रभारी (युवा संघ)
                                </label>
                                <label class="form-check-label">
                                    <input type="radio" name="post" value="SANBHAG PRAMUKHA"> संभाग प्रमुखा (महिला समिति)
                                </label>
                                <label class="form-check-label">
                                    <input type="radio" name="post" value="UPADHYAKSH/MANTRI"> उपाध्यक्ष/मंत्री
                                </label>
                                <label class="form-check-label">
                                    <input type="radio" name="post" value="KARYASAMITI SADASYA"> कार्यसमिति सदस्य
                                </label>

                                <label class="form-check-label">
                                    <input type="radio" name="post" value="PRAVARTI SANYOJIKA/SANYOJAK/SANYOJAN MANDAL SADASYA">प्रवृत्ति संयोजिका / संयोजक/ संयोजन मण्डल सदस्य
                                </label>
                                <label class="form-check-label">
                                    <input type="radio" name="post" value="VISESH AAMANTRIT"> विशेष आमंत्रित
                                </label>
                                <label class="form-check-label">
                                    <input type="radio" name="post" value="OTHER"> Other (अन्य )
                                </label>
                                <div id="otherPostField" class="mt-2" style="display:none; width: 100%;">
                                    <input type="text" name="other_post_text" id="otherPostInput" class="form-control" placeholder="Please specify your post (कृपया अपना पद लिखें)">
                                </div>

                            </div>


                            <div class="row align-items-center">
                                <!-- ✅ उपस्थिति प्रश्न (छोटा साइज - 5 कॉलम) -->
                                <div class="col-md-5 mb-3">
                                    <label class="form-label fw-bold">क्या आप कार्यसमिति/संयुक्त बैठक  में उपस्थित हो रहे हैं ? <span style="color: red;">*</span> </label>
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
                                    <label class="form-label fw-semibold">रहने की व्यवस्था<span style="color: red;">*</span> </label>
                                    <div class="p-3 border rounded bg-light" style="border: 2px solid #28a745;">
                                        <div class="d-flex gap-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="stay_arrangement" value="SANGH KI VYAVASTA" id="stay_sangh" required>
                                                <label class="form-check-label text-success" for="stay_sangh">संघ की व्यवस्था</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="stay_arrangement" value="SWAM KI VYAWASTA" id="stay_self" required>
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
                                        <label class="form-label fw-semibold">आने का वाहन <span style="color: red;">*</span></label>
                                            <select name="travel_type" id="travel_type" class="form-select shadow-sm">
                                                <option value="">आने का वाहन</option>
                                                <option value="Flight">✈️ विमान</option>
                                                <option value="Train">🚆 ट्रैन</option>
                                                <option value="Bus">🚌 बस</option>
                                                <option value="Car">🚗 कार</option>
                                            </select>
                                    </div>

                                    <div class="col-md-4 mb-3" id="train_number_field" style="display: none;">
                                        <label class="form-label fw-semibold">ट्रैन नंबर</label>
                                        <input type="text" name="train_number" class="form-control shadow-sm rounded" placeholder="ट्रैन नंबर दर्ज करें">
                                    </div>

                                    <div class="col-md-4 mb-3" id="return_train_number_field">
                                        <label class="form-label fw-semibold">वापसी ट्रैन नंबर</label>
                                        <input type="text" name="return_train_number" class="form-control shadow-sm rounded" placeholder="वापसी ट्रैन नंबर दर्ज करें">
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-semibold">आगमन की दिनांक <span style="color: red;">*</span></label>
                                        <input type="date" name="check_in_date" class="form-control shadow-sm rounded">
                                    </div>


                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-semibold">आगमन का समय<span style="color: red;">*</span></label>
                                        <input type="time" name="check_in_time" class="form-control shadow-sm rounded">
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-semibold">प्रस्थान की दिनांक<span style="color: red;">*</span></label>
                                        <input type="date" name="check_out_date" class="form-control shadow-sm rounded">
                                    </div>



                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-semibold">प्रस्थान का समय<span style="color: red;">*</span></label>
                                        <input type="time" name="check_out_time" class="form-control shadow-sm rounded">
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label class="form-label fw-semibold">टिप्पणी / Remarks</label>
                                        <textarea name="remarks" class="form-control shadow-sm rounded" rows="3" placeholder="कोई भी अतिरिक्त जानकारी यहाँ लिखें... (Any additional remarks)"></textarea>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 mt-3 fw-bold shadow">✅ सबमिट करें</button>
                            </div>
            </form>
        </div>
    </div>
    </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <script>
        $(document).ready(function() {
        let isAlertOpen = false;
            //----------set select 2 for select box---------------------
            $('select[name="city"]').select2({
                theme: 'bootstrap4'
                , placeholder: "Select an option"
                , allowClear: true
                , width: '100%'
            });

            //-----------------------------------------------------------------
            
            // ✅ Handle "Other" Post selection - Using event delegation for better reliability
            $(document).on('change', "input[name='post']", function() {
                console.log("Post radio changed, value:", $(this).val()); // Debug log
                if ($(this).val() === "OTHER") {
                    console.log("Showing other post field"); // Debug log
                    $("#otherPostField").slideDown();
                    $("#otherPostInput").prop('required', true);
                } else {
                    console.log("Hiding other post field"); // Debug log
                    $("#otherPostField").slideUp();
                    $("#otherPostInput").prop('required', false).val('');
                }
            });
            
            // ✅ Also check on page load if "Other" is already selected
            if ($("input[name='post']:checked").val() === "OTHER") {
                $("#otherPostField").show();
                $("#otherPostInput").prop('required', true);
            }

            // ✅ पहले सब कुछ छुपाएँ
            $(".travel-details").hide();
            $(".stay-arrangement").hide();
            $("#submitBtn").hide();
            $("#otherPostField").hide();

            // ✅ "क्या आप आ रहे हैं?" (Yes/No) का Event
            $("input[name='is_coming']").change(function() {
                if ($(this).val() == "1") {
                    $(".stay-arrangement").show(); // रहने की व्यवस्था दिखाएँ
                    $(".stay-arrangement input").prop("disabled", false);
                    $("#submitBtn").hide();
                } else {
                    $(".stay-arrangement").hide();
                    $(".travel-details").hide();
                    $(".stay-arrangement input, .travel-details input").prop("disabled", true);
                    $("#submitBtn").show();
                }
            });

            // ✅ रहने की व्यवस्था चेंज इवेंट
            $("input[name='stay_arrangement']").change(function () {
        if ($(this).val() === "SANGH KI VYAVASTA") {
            $(".travel-details").show();
            $(".travel-details input").prop("disabled", false);
            
            // Add required only to specific fields that should always be required
            $("input[name='check_in_date']").attr("required", true);
            $("input[name='check_in_time']").attr("required", true);
            $("input[name='check_out_date']").attr("required", true);
            $("input[name='check_out_time']").attr("required", true);
            $("select[name='travel_type']").attr("required", true);
            
            // train_number will be handled separately based on travel_type selection
            
            $("#submitBtn").hide();
        } else {
            $(".travel-details").hide();
            $(".travel-details input").prop("disabled", true).removeAttr("required");
            $(".travel-details select").removeAttr("required");
            $("#submitBtn").show();
        }
    });

            // ✅ नाम फील्ड वैलिडेशन (केवल अक्षर + ऑटो अपरकेस)
            $("input[name='name'], input[name='father_name']").on("input", function() {
                this.value = this.value.replace(/[^a-zA-Z\s]/g, '').toUpperCase();
            });

            // ✅ मोबाइल और आधार नंबर इनपुट क्लीनर
            $("input[name='phone'], input[name='aadhar_number']").on("input", function() {
                this.value = this.value.replace(/\D/g, '');
            });

            // ✅ मोबाइल नंबर वैलिडेशन
            $("input[name='phone']").on("blur", function() {
                checkLength($(this), 10, "मोबाइल नंबर");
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
                     Swal.fire("Error!", `कृपया मोबाइल नंबर 10 अंको का दर्ज करें`, "error").then(() => {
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
                        url: "/check-duplicate"
                        , type: "POST"
                        , data: {
                            aadhar_number: value
                        }
                        , success: function(response) {
                            if (response.exists) {
                                isAlertOpen = true;
                                Swal.fire("Error!", "आधार नंबर पहले से मौजूद है! कृपया अलग विवरण दर्ज करें.", "error").then(() => {
                                    $field.val("");
                                    setTimeout(() => {
                                        isAlertOpen = false;
                                    }, 10);
                                });
                            }
                        }
                        , error: function() {
                            Swal.fire("Error!", "Duplicate check failed. Try again.", "error");
                        }
                    });
                }
            }



// Set date range: 30 June 2026 to 02 July 2026
let checkInInput = document.querySelector("input[name='check_in_date']");
let checkoutInput = document.querySelector("input[name='check_out_date']");

const minDate = new Date("2026-06-30");
const maxDate = new Date("2026-07-02");

const formatDate = (date) => {
    const yyyy = date.getFullYear();
    const mm = String(date.getMonth() + 1).padStart(2, '0');
    const dd = String(date.getDate()).padStart(2, '0');
    return `${yyyy}-${mm}-${dd}`;
};

if (checkInInput) {
    // Set min and max date in HTML input for arrival
    checkInInput.min = formatDate(minDate);
    checkInInput.max = formatDate(maxDate);

    // ✅ Validate arrival date on blur
    checkInInput.addEventListener("blur", function () {
        const inputVal = this.value;

        // Only validate if full date format is entered
        if (!/^\d{4}-\d{2}-\d{2}$/.test(inputVal)) return;

        const checkInDate = new Date(inputVal);

        if (isNaN(checkInDate)) return;

        // Validate against allowed date range
        if (checkInDate < minDate || checkInDate > maxDate) {
            alert("आगमन की तारीख 30 जून 2026 से 02 जुलाई 2026 के बीच होनी चाहिए");
            this.value = '';
            return;
        }

        // Set valid range for check-out date (same range)
        if (checkoutInput) {
            checkoutInput.min = formatDate(minDate);
            checkoutInput.max = formatDate(maxDate);

            // Reset if current check-out value is invalid
            const currentCheckout = new Date(checkoutInput.value);
            if (checkoutInput.value &&
                (currentCheckout < minDate || currentCheckout > maxDate || currentCheckout < checkInDate)) {
                checkoutInput.value = '';
            }
        }
    });
}

// ✅ Validate departure date
if (checkoutInput) {
    checkoutInput.min = formatDate(minDate);
    checkoutInput.max = formatDate(maxDate);

    checkoutInput.addEventListener("blur", function () {
        const inputVal = this.value;

        if (!/^\d{4}-\d{2}-\d{2}$/.test(inputVal)) return;

        const checkoutDate = new Date(inputVal);
        const checkInDate = new Date(checkInInput.value);

        if (isNaN(checkoutDate)) return;

        // Validate against allowed date range
        if (checkoutDate < minDate || checkoutDate > maxDate) {
            alert("प्रस्थान की तारीख 30 जून 2026 से 02 जुलाई 2026 के बीच होनी चाहिए");
            this.value = '';
            return;
        }

        // Ensure checkout is not before checkin
        if (checkInInput.value && checkoutDate < checkInDate) {
            alert("प्रस्थान की तारीख आगमन की तारीख से पहले नहीं हो सकती");
            this.value = '';
            return;
        }
    });
}




            function validateAadhar(field, length) {
                let $field = $(field);
                let value = $field.val().trim();

                // If empty, it's optional - no validation needed
                if (value.length === 0) {
                    return;
                }

                if (value.length !== length) {
                    isAlertOpen = true;
                    Swal.fire("Error!", "आधार नंबर 12 अंकों का होना चाहिए.", "error").then(() => {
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
            $("#combinedForm").submit(function(e) {
                e.preventDefault();
                Swal.fire({
                    title: "Confirm Submission"
                    , text: "क्या आप सभी जानकारी सही से भर चुके हैं?"
                    , icon: "question"
                    , showCancelButton: true
                    , confirmButtonText: "Yes, Submit"
                    , cancelButtonText: "Cancel"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "/submit-form"
                            , type: "POST"
                            , data: $("#combinedForm").serialize()
                            , beforeSend: function() {
                                Swal.fire({
                                    title: "Processing..."
                                    , text: "कृपया प्रतीक्षा करें..."
                                    , icon: "info"
                                    , showConfirmButton: false
                                    , allowOutsideClick: false
                                });
                            }
                            , success: function(response) {
                                Swal.fire("Success!", response.message, "success");
                                $("#combinedForm")[0].reset();
                                $(".travel-details, .stay-arrangement").hide();
                                $("#submitBtn").hide();
                                
                                // Refresh CSRF token after successful submission
                                $.get('/refresh-csrf', function(data) {
                                    $('meta[name="csrf-token"]').attr('content', data.token);
                                    $('input[name="_token"]').val(data.token);
                                });
                            }
                            , error: function(xhr, status, error) {
                                // Check if it's a CSRF token mismatch error
                                if (xhr.status === 419) {
                                    Swal.fire({
                                        title: "Session Expired!",
                                        text: "आपका सेशन समाप्त हो गया है। कृपया पेज को रिफ्रेश करें।",
                                        icon: "warning",
                                        showCancelButton: true,
                                        confirmButtonText: "Refresh Page",
                                        cancelButtonText: "Cancel"
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            location.reload();
                                        }
                                    });
                                } else {
                                    Swal.fire("Error!", "Submission failed. Try again.", "error");
                                }
                            }
                        });
                    }
                });
            });

            // ✅ Laravel के लिए CSRF टोकन सेट करें
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // ✅ "Other Post" ऑप्शन
            $("input[name='post']").change(function() {
                $("#otherPostField").toggle($(this).val() === "Other");
            });

            // ✅ Train Number Field - Show/Hide based on Travel Type
            $("#travel_type").change(function() {
                if ($(this).val() === "Train") {
                    $("#train_number_field").show();
                    $("input[name='train_number']").attr("required", true);
                } else {
                    $("#train_number_field").hide();
                    $("input[name='train_number']").val("").removeAttr("required"); // Clear value and remove required when hidden
                }
                // Note: return_train_number_field is always visible, no need to show/hide
            });

            // ✅ बूटस्ट्रैप मोडल ऑटो ओपन करें
            let myModal = new bootstrap.Modal(document.getElementById("myModal"));
            myModal.show();



            //---------Api Backend----------------
            const apiBase = "https://apiv1.sadhumargi.com/api";
            const token = "vPW6doIdkAdf"; 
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





            //----------fetch member id api process
            $("input[name='phone']").on("blur", function() {
                const phone = $(this).val().trim();
                if (phone.length === 10) {
                    $("#nameLoader").show(); // 🔄 Show loader
                    $.ajax({
                        url: "https://apiv1.sadhumargi.com/api/fetch-profiles"
                        , method: "POST"
                        , headers: {
                            "Authorization": "Bearer vPW6doIdkAdf"
                            , "Accept": "application/json"
                        }
                        , data: {
                            mobile_number: phone
                        }
                        , success: function(response) {
                            if (response.profiles && response.profiles.length > 0) {
                                const firstProfile = response.profiles[0];
                                // 🔍 DEBUG: Console me API response dekho
                                console.log('API Profile Response:', firstProfile);

                                // 🔹 Autocomplete Name + MID
                                let nameSuggestions = response.profiles.map(profile => {
                                    return {
                                        label: `${profile.first_name} ${profile.last_name}`
                                        , value: `${profile.first_name} ${profile.last_name}`
                                        , member_id: profile.member_id
                                        , father_name: profile.father_name || profile.fathers_name || profile.guardian_name || ''
                                    };
                                });

                                const nameInput = $("input[name='name']");
                                nameInput.autocomplete({
                                    source: nameSuggestions
                                    , minLength: 0
                                    , delay: 0
                                    , select: function(event, ui) {
                                        $("#member_id_field").val(ui.item.member_id);
                                        // ✅ Father name update when selection changes
                                        if (ui.item.father_name) {
                                            $("#father_name_field").val(ui.item.father_name.toUpperCase());
                                        }
                                    }
                                }).focus().autocomplete("search", "");

                                // 🔹 Set father_name from first profile (default)
                                const fatherNameFromApi = firstProfile.father_name || firstProfile.fathers_name || firstProfile.guardian_name || '';
                                $("#father_name_field").val(fatherNameFromApi ? fatherNameFromApi.toUpperCase() : '');

                                // 🔹 Set city from profile
                                if (firstProfile.city) {
                                    $("select[name='city'] option").filter(function() {
                                        return $(this).text().trim() === firstProfile.city.trim();
                                    }).prop("selected", true).trigger("change");
                                }

                            } else {
                                Swal.fire("Oops!", "कोई प्रोफ़ाइल नहीं मिली!", "info");
                            }
                        }
                        , error: function() {
                             Swal.fire("Error!", "आपके द्वारा दर्ज मोबाइल नंबर से MID का डाटा प्राप्त नहीं हो रहा है।  यदि कोई अन्य नंबर है तो उससे पुनः प्रयास करे।  !!!धन्यवाद!!! ", "error");
                        },
                        complete: function() {
                            $("#nameLoader").hide(); // ✅ Always hide loader at end
                        }
                    });
                }
            });


            $("input[name='phone']").on("input", function() {
                $("input[name='name']").val("");
                $("#father_name_field").val("");
                $("#member_id_field").val("");
                // 🔄 Reset City dropdown to default
                $("select[name='city']").val(""); // sets to <option value=""> if exists
                $("select[name='city']").trigger("change"); // so state/anchal bhi reset ho

                // 🔄 Optionally reset state and aanchal dropdowns too
                $("select[name='state']").html('<option value="">Select State</option>');
                $("select[name='aanchal']").html('<option value="">Select Aanchal</option>');
            });


        });

    </script>



    <!-- Footer -->
    <footer class="footer bg-dark text-white py-3">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 श्री साधुमार्गी जैन संघ | All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>
