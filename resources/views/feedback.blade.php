<!DOCTYPE html>
<html>
<head>
    <title>Feedback Form</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .feedback-card {
            max-width: 600px;
            margin: 0 auto;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .form-label {
            font-weight: 600;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
        }
    </style>
</head>
<body>

    {{-- ✅ Include Header --}}
    @include('includes.header')

    <div class="container my-5">
        <div class="feedback-card bg-white p-4">
            <h2 class="text-center text-primary mb-4">📋 Feedback Form</h2>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('feedback.submit') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">👤 नाम</label>
        <input type="text" name="name" class="form-control" placeholder="अपना नाम दर्ज करें" required>
    </div>
    <div class="mb-3">
        <label class="form-label">📧 ईमेल</label>
        <input type="email" name="email" class="form-control" placeholder="example@email.com" required>
    </div>
    <div class="mb-3">
        <label class="form-label">📞 फ़ोन नंबर</label>
        <input type="tel" name="phone" class="form-control" placeholder="अपना फ़ोन नंबर दर्ज करें" pattern="[0-9]{10}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">💬 संदेश</label>
        <textarea name="message" class="form-control" rows="4" placeholder="अपना संदेश यहाँ लिखें..." required></textarea>
    </div>
    <div class="text-center">
        <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm">🚀 सबमिट करें</button>
    </div>
</form>

        </div>
    </div>

    {{-- ✅ Include Footer --}}
    @include('includes.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
