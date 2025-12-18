@extends('layouts.app')

@section('content')

@include('includes.header')

<!-- Top Padding to offset fixed navbar -->
<div style="padding-top: 120px;">
    <div class="container mb-5">
        <div class="row g-4 justify-content-center">
            <!-- Personal Booking -->
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body text-center">
                        <h4 class="text-primary fw-bold mb-3">
                            🧍 व्यक्तिगत बुकिंग
                        </h4>
                        <p class="text-dark">
                            अगर आप व्यक्तिगत बुकिंग करना चाहते है तो नीचे दिए गए बटन पर क्लिक करें।<br>
                            <strong>(20 से कम व्यक्तियों के लिए)</strong>
                        </p>
                        <a href="{{ route('family-booking.create') }}" class="btn btn-lg btn-outline-primary rounded-pill mt-3 px-4">
                            👉 Apply Now
                        </a>
                    </div>
                </div>
            </div>

            <!-- Group Booking -->
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body text-center">
                        <h4 class="text-success fw-bold mb-3">
                            👥 समूह / संघ बुकिंग
                        </h4>
                        <p class="text-dark">
                            अगर आप समूह या संघ के रूप में बुकिंग करना चाहते हैं तो नीचे क्लिक करें।<br>
                            <strong>(20 या अधिक व्यक्तियों के लिए)</strong>
                        </p>
                        <a href="{{ route('group.booking') }}" class="btn btn-lg btn-outline-success rounded-pill mt-3 px-4">
                            👉 Apply Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- General Instructions -->
    <div class="container mb-5">
        <div class="card border-0 shadow-sm rounded-4 bg-light p-4">
            <h3 class="text-center text-primary fw-bold mb-3">🙏 विनम्र निवेदन</h3>
            <hr class="mb-4">
            <ul class="list-unstyled fs-6">
                <li class="mb-3"><strong>1.</strong> सभी आगन्तुक अपना पहचान पत्र साथ लेकर पधारें एवं कार्यालय में दें। (आधार कार्ड, ड्राइविंग लाइसेंस, वोटर कार्ड आदि)</li>
                <li class="mb-3"><strong>2.</strong> आने की सूचना कम से कम 3 दिन पूर्व देने की कृपा करे।</li>
                <li class="mb-3"><strong>3.</strong> आपकी बुकिंग अधिकतम 7 दिवस के लिए की जाएगी।</li>
                <li class="mb-3"><strong>4.</strong> सभी आगन्तुक विराजित संत म.सा / सतियाजी म.सा के दर्शन का लक्ष्य रखें।</li>
                <li class="mb-3"><strong>5.</strong> कीमती सामान का स्वयं ध्यान रखें।</li>
                <li class="mb-3"><strong>6.</strong> प्रार्थना, प्रवचन, प्रतिक्रमण, संवर आदि सभी धार्मिक क्रियाओं में भाग लेने का लक्ष्य रखे।</li>
            </ul>
        </div>
    </div>
</div>

@include('includes.footer')

@endsection
