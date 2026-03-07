@extends('layouts.app')

@section('content')

@include('includes.header')

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
        background: linear-gradient(180deg, #fdf6ee 0%, #faf0e4 30%, #f5e6d3 60%, #fdf6ee 100%);
        color: #3a2218;
        line-height: 1.6;
        overflow-x: hidden;
        padding-top: 0;
        padding-left: 0;
        padding-right: 0;
        padding-bottom: 200px;
        margin: 0;
        min-height: 100vh;
        position: relative;
    }

    /* Subtle ornamental background pattern */
    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: 
            radial-gradient(circle at 20% 50%, rgba(180, 100, 30, 0.03) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(180, 100, 30, 0.03) 0%, transparent 50%),
            radial-gradient(circle at 50% 80%, rgba(180, 100, 30, 0.03) 0%, transparent 50%);
        pointer-events: none;
        z-index: 0;
    }

    /* ========================================
       TYPOGRAPHY
    ======================================== */
    h1, h2, h3, h4, h5, h6 {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #5a1a0a;
        letter-spacing: -0.02em;
    }

    .section-heading {
        font-size: 2.25rem;
        font-weight: 700;
        color: #5a1a0a;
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
        background: linear-gradient(90deg, #c4841d 0%, #d4a03c 100%);
        border-radius: 2px;
    }

    .section-subheading {
        font-size: 1.05rem;
        color: #7a5c3e;
        font-weight: 400;
        margin-bottom: 3rem;
        max-width: 600px;
    }

    /* ========================================
       DECORATIVE DIVIDER
    ======================================== */
    .ornamental-divider {
        width: 100%;
        text-align: center;
        padding: 0.5rem 0;
        position: relative;
        z-index: 1;
    }

    .ornamental-divider::before {
        content: '✦ ✦ ✦';
        display: block;
        font-size: 0.85rem;
        color: #c4841d;
        letter-spacing: 12px;
        opacity: 0.6;
    }

    /* ========================================
       HERO BANNER SECTION
    ======================================== */
    .hero-section {
        padding: 0;
        margin: 0;
        margin-top: -20px;
        margin-bottom: 2rem;
        width: 100vw;
        position: relative;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
        z-index: 1;
    }

    .hero-banner-wrapper {
        position: relative;
        overflow: hidden;
        background: linear-gradient(180deg, #fff9f0 0%, #fdf3e7 100%);
        width: 100%;
        margin: 0;
        padding: 0;
        border-bottom: 3px solid #c4841d;
        box-shadow: 0 4px 20px rgba(180, 100, 30, 0.15);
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
        margin-bottom: 2rem;
        background: linear-gradient(135deg, #8b1a1a 0%, #a82020 30%, #c42727 60%, #8b1a1a 100%);
        width: 100vw;
        position: relative;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
        box-shadow: 
            0 -4px 0 #c4841d,
            0 4px 0 #c4841d,
            0 10px 40px rgba(139, 26, 26, 0.3);
        z-index: 1;
        overflow: hidden;
    }

    /* Subtle shimmer overlay */
    .registration-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 200%;
        height: 100%;
        background: linear-gradient(
            90deg,
            transparent 0%,
            rgba(196, 132, 29, 0.05) 25%,
            rgba(196, 132, 29, 0.1) 50%,
            rgba(196, 132, 29, 0.05) 75%,
            transparent 100%
        );
        animation: shimmer-slide 6s ease-in-out infinite;
        pointer-events: none;
    }

    @keyframes shimmer-slide {
        0% { transform: translateX(-25%); }
        50% { transform: translateX(25%); }
        100% { transform: translateX(-25%); }
    }

    /* Corner decorations */
    .registration-section::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image:
            radial-gradient(circle at 0% 0%, rgba(196, 132, 29, 0.2) 0%, transparent 15%),
            radial-gradient(circle at 100% 0%, rgba(196, 132, 29, 0.2) 0%, transparent 15%),
            radial-gradient(circle at 0% 100%, rgba(196, 132, 29, 0.2) 0%, transparent 15%),
            radial-gradient(circle at 100% 100%, rgba(196, 132, 29, 0.2) 0%, transparent 15%);
        pointer-events: none;
    }

    .registration-card {
        background: transparent;
        padding: 3rem 5%;
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 2.5rem;
        width: 100%;
        margin: 0;
        max-width: 1400px;
        margin-left: auto;
        margin-right: auto;
        border-top: 2px solid rgba(196, 132, 29, 0.5);
        border-bottom: 2px solid rgba(196, 132, 29, 0.5);
        position: relative;
        z-index: 2;
    }

    .registration-card .card-icon {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, rgba(196, 132, 29, 0.3) 0%, rgba(196, 132, 29, 0.15) 100%);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(196, 132, 29, 0.6);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        animation: icon-float 3s ease-in-out infinite;
    }

    @keyframes icon-float {
        0%, 100% {
            transform: translateY(0);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }
        50% {
            transform: translateY(-5px);
            box-shadow: 0 14px 35px rgba(0, 0, 0, 0.25);
        }
    }

    .registration-card .card-icon i {
        font-size: 3rem;
        color: #ffd700;
        filter: drop-shadow(0 3px 6px rgba(0, 0, 0, 0.3));
    }

    .registration-content {
        flex: 1;
        text-align: left;
    }

    .registration-card h5 {
        font-size: 1.85rem;
        font-weight: 800;
        color: #ffffff;
        margin-bottom: 0.75rem;
        line-height: 1.3;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.4);
    }

    .registration-card p {
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.95);
        margin-bottom: 1rem;
        line-height: 1.6;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
    }

    .registration-card .notice-text {
        background: rgba(196, 132, 29, 0.2);
        border-left: 3px solid #ffd700;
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
        background: linear-gradient(135deg, #ffd700 0%, #e6b800 50%, #c4841d 100%);
        color: #5a1a0a;
        box-shadow: 0 6px 25px rgba(196, 132, 29, 0.4);
        font-size: 1.15rem;
        padding: 1rem 2.5rem;
        font-weight: 800;
        border: 2px solid rgba(255, 215, 0, 0.5);
        animation: btn-glow 2.5s ease-in-out infinite;
    }

    @keyframes btn-glow {
        0%, 100% {
            box-shadow: 0 6px 25px rgba(196, 132, 29, 0.4);
        }
        50% {
            box-shadow: 0 8px 40px rgba(255, 215, 0, 0.6);
        }
    }

    .registration-actions .btn-primary-custom:hover {
        background: linear-gradient(135deg, #ffe44d 0%, #ffd700 50%, #d4a03c 100%);
        color: #3a1505;
        transform: translateY(-3px);
        box-shadow: 0 10px 35px rgba(255, 215, 0, 0.5);
    }

    /* ========================================
       BUTTONS
    ======================================== */
    .btn-primary-custom {
        background: linear-gradient(135deg, #c42727 0%, #8b1a1a 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        padding: 0.875rem 2rem;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(139, 26, 26, 0.3);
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
        background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.2), transparent);
        transition: left 0.5s ease;
    }

    .btn-primary-custom:hover::before {
        left: 100%;
    }

    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(139, 26, 26, 0.4);
        color: #ffffff;
    }

    .btn-primary-custom:active {
        transform: translateY(0);
    }

    /* ========================================
       SPECIAL SECTION (ksm2 - Meeting Details)
    ======================================== */
    .special-section {
        padding: 0;
        margin: 0;
        margin-bottom: 2rem;
        background: transparent;
        width: 100vw;
        position: relative;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
        z-index: 1;
    }

    .special-image-wrapper {
        background: linear-gradient(180deg, #fdf3e7 0%, #ffffff 5%, #ffffff 95%, #fdf3e7 100%);
        overflow: hidden;
        margin: 0;
        padding: 2rem 0;
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        border-top: 3px solid #c4841d;
        border-bottom: 3px solid #c4841d;
        box-shadow: 
            0 6px 30px rgba(180, 100, 30, 0.12),
            inset 0 0 60px rgba(196, 132, 29, 0.05);
    }

    .special-image-wrapper img {
        width: auto;
        max-width: 750px;
        height: auto;
        display: block;
        margin: 0 auto;
        padding: 0;
        border-radius: 16px;
        box-shadow: 0 8px 40px rgba(139, 26, 26, 0.1);
    }

    /* ========================================
       FEATURED BANNER SECTION (ksm3 - Footer Banner)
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
        z-index: 1;
    }

    .featured-banner-card {
        background: linear-gradient(180deg, #fdf3e7 0%, #fff9f0 50%, #fdf3e7 100%);
        overflow: hidden;
        margin: 0;
        padding: 0;
        width: 100%;
        border-top: 3px solid #c4841d;
        box-shadow: 0 -4px 20px rgba(180, 100, 30, 0.1);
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

        .special-image-wrapper img {
            max-width: 90%;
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
            margin-bottom: 0 !important;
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
            margin-bottom: 1.25rem;
        }

        .special-section,
        .registration-section {
            margin-bottom: 1.25rem;
        }

        .featured-banner-section {
            margin-bottom: 6rem !important;
        }

        .btn-primary-custom {
            padding: 0.75rem 1.5rem;
            font-size: 0.95rem;
        }

        .special-image-wrapper {
            padding: 1rem 0;
        }

        .special-image-wrapper img {
            max-width: 95%;
            border-radius: 10px;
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

        .special-image-wrapper img {
            max-width: 100%;
            border-radius: 0;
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

    /* Selection Color - matching theme */
    ::selection {
        background: #c4841d;
        color: #ffffff;
    }

    ::-moz-selection {
        background: #c4841d;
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
     SPECIAL SECTION (Meeting Details)
======================================== -->
<section class="special-section">
    <div class="special-image-wrapper">
        <img src="{{ asset('images/ksm2.png') }}" alt="विशेष सूचना" class="img-fluid">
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
        <img src="{{ asset('images/ksm3.png') }}" alt="निवेदक बैनर" class="img-fluid">
    </div>
</section>

<!-- Footer -->
@includeIf('includes.footer')

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

@endsection
