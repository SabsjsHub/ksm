<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 d-flex justify-content-center align-items-center min-vh-100">

    <div class="bg-white p-5 rounded shadow text-center">
        <h2 class="text-primary">🎉 धन्यवाद आपका पंजीकरण सफलतापूर्वक हो चुका है ! 🎉</h2>
   <p>
    राम जनमभूमि चातुर्मास 2025 में पधारने पर देशनोक श्री संघ आपका हार्दिक स्वागत एवं अभिनंदन करता है,
    आपकी बुकिंग संख्या <strong>{{ $booking_id ?? 'N/A' }}</strong> है
</p>

    <br>
    <p>जल्द ही आपके रेजिस्टर्ड नंबर पर रुकने का स्थान एवं हेल्प लाइन नंबर सूचना प्राप्त हो जाएगी</p>
     <a href="{{ route('home') }}" class="btn btn-primary mt-3">Go to Home</a>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
