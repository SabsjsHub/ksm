@extends('layouts.app')

@section('content')

@include('includes.header')

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Bootstrap 5 CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    /* ========================================
       GLOBAL STYLES & RESET
    ======================================== */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
        color: #2c3e50;
        line-height: 1.6;
        overflow-x: hidden;
        padding-top: 0;
        padding-left: 0;
        padding-right: 0;
        padding-bottom: 200px;
        margin: 0;
        min-height: 100vh;
    }

    /* ========================================
       TYPOGRAPHY
    ======================================== */
    h1, h2, h3, h4, h5, h6 {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #1a202c;
        letter-spacing: -0.02em;
    }

    .section-heading {
        font-size: 2.25rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 1rem;
        position: relative;
        display: inline-block;
    }

    .section-heading::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 60px;
        height: 4px;
        background: linear-gradient(90deg, #3b82f6 0%, #2563eb 100%);
        border-radius: 2px;
    }

    .section-subheading {
        font-size: 1.05rem;
        color: #64748b;
        font-weight: 400;
        margin-bottom: 3rem;
        max-width: 600px;
    }

    /* ========================================
       HERO BANNER SECTION
    ======================================== */
    .hero-section {
        padding: 0;
        margin: 0;
        margin-top: -20px;
        margin-bottom: 1.5rem;
        width: 100vw;
        position: relative;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
    }

    .hero-banner-wrapper {
        position: relative;
        overflow: hidden;
        background: #ffffff;
        width: 100%;
        margin: 0;
        padding: 0;
    }

    .hero-banner-wrapper img {
        width: 100%;
        height: auto;
        display: block;
        margin: 0;
        padding: 0;
    }

    /* ========================================
       REGISTRATION SECTION
    ======================================== */
    .registration-section {
        padding: 0;
        margin: 0;
        margin-bottom: 1.5rem;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 50%, #1d4ed8 100%);
        width: 100vw;
        position: relative;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
        box-shadow: 0 10px 40px rgba(59, 130, 246, 0.4);
        animation: pulse-section 3s ease-in-out infinite;
    }

    @keyframes pulse-section {
        0%, 100% {
            box-shadow: 0 10px 40px rgba(59, 130, 246, 0.4);
        }
        50% {
            box-shadow: 0 15px 60px rgba(59, 130, 246, 0.6);
        }
    }

    .registration-card {
        background: transparent;
        padding: 3.5rem 5%;
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 3rem;
        width: 100%;
        margin: 0;
        max-width: 1400px;
        margin-left: auto;
        margin-right: auto;
        border-top: 3px solid rgba(255, 255, 255, 0.3);
        border-bottom: 3px solid rgba(255, 255, 255, 0.3);
    }

    .registration-card .card-icon {
        width: 140px;
        height: 140px;
        background: rgba(255, 255, 255, 0.25);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        backdrop-filter: blur(10px);
        border: 3px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 10px 30px rgba(255, 255, 255, 0.3);
        animation: icon-glow 2s ease-in-out infinite;
    }

    @keyframes icon-glow {
        0%, 100% {
            box-shadow: 0 10px 30px rgba(255, 255, 255, 0.3);
            transform: scale(1);
        }
        50% {
            box-shadow: 0 15px 50px rgba(255, 255, 255, 0.5);
            transform: scale(1.05);
        }
    }

    .registration-card .card-icon i {
        font-size: 3.5rem;
        color: #ffffff;
        filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3));
    }

    .registration-content {
        flex: 1;
        text-align: left;
    }

    .registration-card h5 {
        font-size: 2rem;
        font-weight: 800;
        color: #ffffff;
        margin-bottom: 0.75rem;
        line-height: 1.3;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .registration-card p {
        font-size: 1.15rem;
        color: rgba(255, 255, 255, 0.98);
        margin-bottom: 1rem;
        line-height: 1.6;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
    }

    .registration-card .notice-text {
        background: rgba(255, 255, 255, 0.15);
        border-left: 3px solid #fbbf24;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        font-size: 0.95rem;
        color: #ffffff;
        margin-bottom: 1.5rem;
        backdrop-filter: blur(5px);
    }

    .registration-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-shrink: 0;
    }

    .registration-actions .btn-primary-custom {
        background: #ffffff;
        color: #2563eb;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.2);
        font-size: 1.2rem;
        padding: 1.1rem 3rem;
        font-weight: 800;
        animation: button-pulse 2s ease-in-out infinite;
    }

    @keyframes button-pulse {
        0%, 100% {
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.2);
        }
        50% {
            box-shadow: 0 8px 35px rgba(255, 255, 255, 0.4);
        }
    }

    .registration-actions .btn-primary-custom:hover {
        background: #fef3c7;
        color: #1d4ed8;
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
    }

    /* ========================================
       BUTTONS
    ======================================== */
    .btn-primary-custom {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        padding: 0.875rem 2rem;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        position: relative;
        overflow: hidden;
    }

    .btn-primary-custom::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s ease;
    }

    .btn-primary-custom:hover::before {
        left: 100%;
    }

    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
        color: #ffffff;
    }

    .btn-primary-custom:active {
        transform: translateY(0);
    }

    /* ========================================
       SPECIAL SECTION
    ======================================== */
    .special-section {
        padding: 0;
        margin: 0;
        margin-bottom: 1.5rem;
        background: transparent;
        width: 100vw;
        position: relative;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
    }

    .special-image-wrapper {
        background: #ffffff;
        overflow: hidden;
        margin: 0;
        padding: 0;
        width: 100%;
    }

    .special-image-wrapper img {
        width: 100%;
        height: auto;
        display: block;
        margin: 0;
        padding: 0;
    }

    /* ========================================
       FEATURED BANNER SECTION
    ======================================== */
    .featured-banner-section {
        padding: 0;
        margin: 0;
        margin-bottom: 5rem;
        background: transparent;
        width: 100vw;
        position: relative;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
    }

    .featured-banner-card {
        background: #ffffff;
        overflow: hidden;
        margin: 0;
        padding: 0;
        width: 100%;
    }

    .featured-banner-card img {
        width: 100%;
        height: auto;
        display: block;
        margin: 0;
        padding: 0;
    }

    /* ========================================
       RESPONSIVE DESIGN
    ======================================== */
    @media (max-width: 992px) {
        .registration-card {
            flex-direction: column;
            text-align: center;
            padding: 2.5rem 3rem;
            gap: 2rem;
        }

        .registration-content {
            text-align: center;
        }

        .registration-card h5 {
            font-size: 1.5rem;
        }

        .registration-card p {
            font-size: 1rem;
        }

        .registration-actions {
            justify-content: center;
        }
    }

    @media (max-width: 768px) {
        body {
            padding-top: 60px;
            padding-bottom: 180px !important;
        }

        .section-heading {
            font-size: 1.75rem;
        }

        .section-subheading {
            font-size: 0.95rem;
        }

        .hero-section {
            margin-top: -40px !important;
            margin-bottom: 1rem !important;
        }

        .registration-card {
            flex-direction: column !important;
            padding: 1.75rem 1.25rem !important;
            gap: 1.25rem !important;
            text-align: center !important;
        }

        .registration-content {
            text-align: center !important;
        }

        .registration-card .card-icon {
            width: 70px !important;
            height: 70px !important;
            margin: 0 auto !important;
        }

        .registration-card .card-icon i {
            font-size: 2rem !important;
        }

        .registration-card h5 {
            font-size: 1.15rem !important;
            line-height: 1.4 !important;
        }

        .registration-card p {
            font-size: 0.9rem !important;
            line-height: 1.5 !important;
        }

        .registration-card .notice-text {
            font-size: 0.8rem !important;
            padding: 0.6rem 0.85rem !important;
        }

        .registration-actions {
            width: 100%;
            justify-content: center !important;
        }

        .registration-actions .btn-primary-custom {
            font-size: 0.95rem !important;
            padding: 0.75rem 1.75rem !important;
            width: auto !important;
        }

        .hero-section {
            padding: 0;
            margin-bottom: 1rem;
        }

        .special-section,
        .registration-section {
            margin-bottom: 1rem;
        }

        .featured-banner-section {
            margin-bottom: 6rem !important;
        }

        .btn-primary-custom {
            padding: 0.75rem 1.5rem;
            font-size: 0.95rem;
        }
    }

    @media (max-width: 576px) {
        .section-heading {
            font-size: 1.5rem;
        }

        .registration-card {
            padding: 1.5rem 1rem !important;
            gap: 1rem !important;
        }

        .registration-card .card-icon {
            width: 70px;
            height: 70px;
        }

        .registration-card .card-icon i {
            font-size: 1.75rem;
        }

        .registration-card h5 {
            font-size: 1.15rem;
        }

        .registration-card p {
            font-size: 0.9rem;
        }

        .special-image-wrapper,
        .featured-banner-card {
            padding: 0;
        }
    }

    /* ========================================
       UTILITY CLASSES
    ======================================== */
    .text-center {
        text-align: center;
    }

    .mb-section {
        margin-bottom: 4rem;
    }

    /* Smooth Scrolling */
    html {
        scroll-behavior: smooth;
    }

    /* Selection Color */
    ::selection {
        background: #3b82f6;
        color: #ffffff;
    }

    ::-moz-selection {
        background: #3b82f6;
        color: #ffffff;
    }
</style>

<!-- ========================================
     HERO BANNER SECTION
======================================== -->
<section class="hero-section">
    <div class="hero-banner-wrapper">
        <img src="{{ asset('images/ksm1.png') }}" class="img-fluid" alt="संघ समर्पणा महोत्सव एवं वार्षिक अधिवेशन">
    </div>
</section>

<!-- ========================================
     SPECIAL SECTION
======================================== -->
<section class="special-section">
    <div class="special-image-wrapper">
        <img src="{{ asset('images/ksm2_11zon.png') }}" alt="विशेष सूचना" class="img-fluid">
    </div>
</section>

<!-- ========================================
     REGISTRATION SECTION
======================================== -->
<section class="registration-section">
    <div class="registration-card">
        <div class="card-icon">
            <i class="bi bi-calendar-event"></i>
        </div>
        
        <div class="registration-content">
            <h5>कार्यसमिति बैठक -सत्र 2025-2027</h5>
            
            <p>
                 कार्यसमिति मीटिंग में भाग लेने हेतु कृपया पंजीकरण करें।  
            </p>

           
        </div>

        <div class="registration-actions">
            <a href="{{ route('form') }}" class="btn-primary-custom">
                <i class="bi bi-pencil-square"></i>
                पंजीकरण करें
            </a>
        </div>
    </div>
</section>

<!-- ========================================
     FEATURED BANNER SECTION
======================================== -->
<section class="featured-banner-section">
    <div class="featured-banner-card">
        <img src="{{ asset('images/ksm3_11zon.png') }}" alt="निवेदक बैनर" class="img-fluid">
    </div>
</section>

<!-- Footer -->
@includeIf('includes.footer')

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

@endsection
