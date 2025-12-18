<!DOCTYPE html>
<html>
<head>
    <title>हमारी Location</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f7f9fc;
        }
        .location-card {
            max-width: 900px;
            margin: 0 auto;
            padding: 30px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        h2 {
            font-weight: 700;
        }
    </style>
</head>
<body>

    {{-- ✅ Header --}}
    @include('includes.header')

    <div class="container my-5">
    <div class="location-card">
        <h2 class="text-center text-success mb-4">📍 हमारी Location</h2>

        <div class="ratio ratio-16x9 rounded shadow mb-4">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3529.4010113787845!2d73.33950527447604!3d27.797424821514575!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x393ffbd0e4e22685%3A0xd105ba6b29d1efec!2sShree%20Jain%20Jawahar%20Mandal%2C%20Deshnoke%2C%20Bikaner%2Crajasthan.!5e0!3m2!1sen!2sin!4v1750148771561!5m2!1sen!2sin" 
                style="border:0;" 
                allowfullscreen 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

        <!-- ✅ Manual Address Section -->
        <div class="p-4 bg-light border rounded shadow-sm">
            <h5 class="text-primary fw-bold mb-2">📌 पता:</h5>
            <p class="mb-0 fs-5">
                श्री जैन जवाहर मंडल,<br>
                देशनोक, जिला बीकानेर,<br>
                राजस्थान - 334801, भारत
            </p>
        </div>
    </div>
</div>


    {{-- ✅ Footer --}}
    @include('includes.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
