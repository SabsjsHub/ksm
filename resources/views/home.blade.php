@extends('layouts.app')

@section('content')

@include('includes.header')

<!-- Google Fonts & Icons -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Amita:wght@400;700&family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    /* ==========================================================================
       GLOBAL DESIGN SYSTEM & VARIABLES
       ========================================================================== */
    :root {
        --ksm-gold: #C4841D;
        --ksm-gold-bright: #FFD700;
        --ksm-gold-hover: #E5A323;
        --ksm-gold-subtle: rgba(196, 132, 29, 0.15);
        --ksm-crimson: #8B1A1A;
        --ksm-crimson-dark: #5A0E0E;
        --ksm-crimson-gradient: linear-gradient(135deg, #7A1212 0%, #9E1B1B 50%, #680F0F 100%);
        --ksm-bg: #FAF6F0;
        --ksm-card-bg: #FFFFFF;
        --ksm-text: #2D1810;
        --ksm-text-muted: #6C584C;
        --ksm-shadow-sm: 0 4px 12px rgba(138, 28, 28, 0.05);
        --ksm-shadow-md: 0 10px 30px rgba(138, 28, 28, 0.08);
        --ksm-shadow-lg: 0 20px 50px rgba(90, 14, 14, 0.15);
        --ksm-radius: 20px;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background-color: var(--ksm-bg);
        background-image: 
            radial-gradient(circle at 10% 20%, rgba(196, 132, 29, 0.04) 0%, transparent 40%),
            radial-gradient(circle at 90% 80%, rgba(139, 26, 26, 0.04) 0%, transparent 40%);
        background-attachment: fixed;
        color: var(--ksm-text);
        overflow-x: hidden;
        padding-bottom: 80px;
    }

    /* Container refinement - clean maximum width layout without horizontal scrollbar hacks */
    .ksm-main-wrapper {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* ==========================================================================
       TYPOGRAPHY & DECORATIVE HEADINGS
       ========================================================================== */
    .ksm-heading-font {
        font-family: 'Poppins', sans-serif;
    }

    .ksm-devnagari-heading {
        font-family: 'Amita', 'Poppins', cursive, sans-serif;
    }

    .ksm-section-header {
        text-align: center;
        margin-bottom: 2rem;
        position: relative;
    }

    .ksm-section-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 1.2rem;
        background: linear-gradient(135deg, rgba(196, 132, 29, 0.12) 0%, rgba(196, 132, 29, 0.05) 100%);
        border: 1px solid rgba(196, 132, 29, 0.3);
        border-radius: 50rem;
        color: var(--ksm-crimson);
        font-weight: 600;
        font-size: 0.875rem;
        letter-spacing: 0.03em;
        margin-bottom: 0.75rem;
    }

    .ksm-section-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 1.85rem;
        color: var(--ksm-crimson-dark);
        margin-bottom: 0.5rem;
        letter-spacing: -0.02em;
    }

    .ksm-section-subtitle {
        font-size: 1rem;
        color: var(--ksm-text-muted);
        max-width: 650px;
        margin: 0 auto;
    }

    /* ==========================================================================
       HERO BANNER SECTION (ksm1.png)
       ========================================================================== */
    .ksm-hero-banner-container {
        margin-top: 0.75rem;
        margin-bottom: 2rem;
    }

    .ksm-banner-card {
        background: var(--ksm-card-bg);
        border-radius: var(--ksm-radius);
        overflow: hidden;
        border: 1px solid rgba(196, 132, 29, 0.25);
        box-shadow: var(--ksm-shadow-md);
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        position: relative;
    }

    .ksm-banner-card:hover {
        box-shadow: var(--ksm-shadow-lg);
        transform: translateY(-2px);
    }

    .ksm-banner-card img {
        width: 100%;
        height: auto;
        display: block;
        object-fit: cover;
    }

    /* ==========================================================================
       MAIN REGISTRATION HERO BLOCK (ULTRA PROFESSIONAL CENTERPIECE)
       ========================================================================== */
    .ksm-registration-hero {
        position: relative;
        background: linear-gradient(135deg, #5C0B0B 0%, #8B1A1A 35%, #A61E1E 70%, #4A0808 100%);
        border-radius: 28px;
        padding: 3.25rem 2.75rem;
        color: #ffffff;
        box-shadow: 
            0 25px 60px rgba(90, 14, 14, 0.35),
            0 10px 20px rgba(0, 0, 0, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.25),
            inset 0 -3px 12px rgba(0, 0, 0, 0.4);
        border: 2px solid rgba(255, 215, 0, 0.45);
        margin-bottom: 3.5rem;
        overflow: hidden;
    }

    /* Ambient Gold Shimmer Overlay */
    .ksm-registration-hero::before {
        content: '';
        position: absolute;
        top: -40%;
        right: -25%;
        width: 650px;
        height: 650px;
        background: radial-gradient(circle, rgba(255, 215, 0, 0.18) 0%, rgba(255, 215, 0, 0.05) 45%, transparent 70%);
        pointer-events: none;
    }

    .ksm-registration-hero::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #FFD700 0%, #F5B000 50%, #FFD700 100%);
    }

    .ksm-reg-live-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.65rem;
        background: rgba(15, 5, 5, 0.45);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 215, 0, 0.5);
        padding: 0.5rem 1.35rem;
        border-radius: 50rem;
        font-size: 0.925rem;
        font-weight: 600;
        color: #FFD700;
        margin-bottom: 1.25rem;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.3);
    }

    .ksm-pulse-dot {
        width: 10px;
        height: 10px;
        background-color: #00E676;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 12px #00E676;
        animation: pulse-ring 1.8s ease-out infinite;
    }

    @keyframes pulse-ring {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(0, 230, 118, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(0, 230, 118, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(0, 230, 118, 0); }
    }

    .ksm-reg-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: 2.45rem;
        line-height: 1.2;
        color: #ffffff;
        margin-bottom: 0.85rem;
        text-shadow: 0 3px 10px rgba(0, 0, 0, 0.4);
        letter-spacing: -0.01em;
    }

    .ksm-reg-desc {
        font-size: 1.125rem;
        color: rgba(255, 255, 255, 0.93);
        max-width: 720px;
        margin-bottom: 2rem;
        line-height: 1.65;
    }

    /* Structured Micro-Card Feature Grid */
    .ksm-feature-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .ksm-feature-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 215, 0, 0.25);
        padding: 0.9rem 1.15rem;
        border-radius: 16px;
        display: flex;
        align-items: center;
        gap: 0.85rem;
        transition: all 0.3s ease;
    }

    .ksm-feature-card:hover {
        background: rgba(255, 255, 255, 0.18);
        border-color: rgba(255, 215, 0, 0.6);
        transform: translateY(-2px);
    }

    .ksm-feature-icon {
        width: 44px;
        height: 44px;
        background: linear-gradient(135deg, rgba(255, 215, 0, 0.3) 0%, rgba(255, 215, 0, 0.1) 100%);
        border: 1px solid rgba(255, 215, 0, 0.5);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #FFD700;
        font-size: 1.35rem;
        flex-shrink: 0;
    }

    .ksm-feature-info {
        text-align: left;
    }

    .ksm-feature-label {
        font-size: 0.775rem;
        color: rgba(255, 255, 255, 0.75);
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 0.15rem;
    }

    .ksm-feature-value {
        font-size: 0.95rem;
        font-weight: 700;
        color: #FFF9E6;
    }

    /* High-impact golden registration CTA button */
    .ksm-btn-registration {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.85rem;
        background: linear-gradient(135deg, #FFD700 0%, #F5B000 50%, #D48400 100%);
        color: #3D0909;
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: 1.3rem;
        padding: 1.2rem 3.25rem;
        border-radius: 18px;
        border: 2px solid rgba(255, 255, 255, 0.7);
        text-decoration: none;
        box-shadow: 
            0 10px 35px rgba(255, 215, 0, 0.5),
            0 4px 12px rgba(0, 0, 0, 0.25);
        transition: all 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
    }
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.85rem;
        background: linear-gradient(135deg, #FFD700 0%, #F5B000 50%, #D48400 100%);
        color: #4A0E0E;
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: 1.25rem;
        padding: 1.15rem 3rem;
        border-radius: 16px;
        border: 2px solid rgba(255, 255, 255, 0.6);
        text-decoration: none;
        box-shadow: 
            0 8px 30px rgba(255, 215, 0, 0.45),
            0 4px 10px rgba(0, 0, 0, 0.2);
        transition: all 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
    }

    .ksm-btn-registration::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        transition: left 0.6s ease;
    }

    .ksm-btn-registration:hover::before {
        left: 100%;
    }

    .ksm-btn-registration:hover {
        transform: translateY(-4px) scale(1.02);
        color: #2D0808;
        background: linear-gradient(135deg, #FFE44D 0%, #FFD700 50%, #E69500 100%);
        box-shadow: 
            0 14px 40px rgba(255, 215, 0, 0.65),
            0 6px 15px rgba(0, 0, 0, 0.25);
    }

    .ksm-btn-registration:active {
        transform: translateY(-1px) scale(0.99);
    }

    /* ==========================================================================
       SPECIAL NOTICE & FEATURED BANNER CARDS (ksm2.png & ksm3.png)
       ========================================================================== */
    .ksm-content-card {
        background: var(--ksm-card-bg);
        border-radius: var(--ksm-radius);
        padding: 1.5rem;
        border: 1px solid rgba(196, 132, 29, 0.2);
        box-shadow: var(--ksm-shadow-md);
        margin-bottom: 3rem;
        transition: box-shadow 0.3s ease;
    }

    .ksm-content-card:hover {
        box-shadow: var(--ksm-shadow-lg);
    }

    .ksm-card-header-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 2px solid rgba(196, 132, 29, 0.15);
        padding-bottom: 1rem;
        margin-bottom: 1.5rem;
    }

    .ksm-card-header-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 1.35rem;
        color: var(--ksm-crimson);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin: 0;
    }

    .ksm-card-header-title i {
        color: var(--ksm-gold);
        font-size: 1.5rem;
    }

    .ksm-image-showcase {
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0, 0, 0, 0.05);
        position: relative;
    }

    .ksm-image-showcase img,
    .ksm-banner-card img {
        width: 100%;
        height: auto;
        display: block;
        transition: transform 0.5s ease, filter 0.3s ease;
    }

    .ksm-image-showcase:hover img,
    .ksm-banner-card:hover img {
        transform: scale(1.015);
    }

    /* Clickable Image Lightbox Styles */
    .ksm-clickable-image {
        cursor: pointer;
        position: relative;
    }

    .ksm-clickable-image:hover img {
        filter: brightness(0.97);
    }

    /* ==========================================================================
       RESPONSIVE DESIGNS
       ========================================================================== */
    @media (max-width: 992px) {
        .ksm-registration-hero {
            padding: 2.25rem 1.75rem;
        }

        .ksm-reg-title {
            font-size: 1.85rem;
        }

        .ksm-btn-registration {
            font-size: 1.1rem;
            padding: 1rem 2.25rem;
            width: 100%;
        }
    }

    @media (max-width: 768px) {
        .ksm-hero-banner-container {
            margin-top: 0.25rem !important;
            margin-bottom: 1.25rem !important;
        }
    }

    @media (max-width: 576px) {
        .ksm-main-wrapper {
            padding: 0 0.75rem;
        }

        .ksm-registration-hero {
            padding: 1.75rem 1.25rem;
            border-radius: 18px;
        }

        .ksm-reg-title {
            font-size: 1.45rem;
            margin-bottom: 0.75rem;
        }

        .ksm-reg-desc {
            font-size: 0.95rem;
            margin-bottom: 1.25rem;
        }

        .ksm-chip {
            font-size: 0.85rem;
            padding: 0.4rem 0.85rem;
            width: 100%;
        }

        .ksm-btn-registration {
            font-size: 1rem;
            padding: 0.9rem 1.5rem;
            border-radius: 12px;
        }

        .ksm-section-title {
            font-size: 1.4rem;
        }
    }
</style>    

@php
    $evDefaults = \App\Models\Event::defaultTemplateAttributes();
    $evLocation = $event?->location ?: $evDefaults['location'];
    $evDisplayDate = $event?->display_date ?: $evDefaults['display_date'];
    $evTitle = $event?->title ?: $evDefaults['title'];

    $homeLiveBadge = $event?->home_live_badge ?: ('ऑनलाइन पंजीकरण प्रारंभ • 📍 ' . $evLocation . ' • 📅 ' . $evDisplayDate);
    $homeHeroTitle = $event?->home_hero_title ?: $evTitle;
    $homeHeroDesc = $event?->home_hero_description ?: ('श्री अखिल भारतवर्षीय साधुमार्गी जैन संघ द्वारा ' . $evLocation . ' में आयोजित ' . $evTitle . ' में भाग लेने हेतु सभी आमंत्रित प्रतिनिधि कृपया अपना ऑनलाइन पंजीकरण पूर्ण करें।');
    $homeCard1Label = $event?->home_card1_label ?: $evDefaults['home_card1_label'];
    $homeCard1Value = $event?->home_card1_value ?: $evLocation;
    $homeCard2Label = $event?->home_card2_label ?: $evDefaults['home_card2_label'];
    $homeCard2Value = $event?->home_card2_value ?: $evDisplayDate;
    $homeCard3Label = $event?->home_card3_label ?: $evDefaults['home_card3_label'];
    $homeCard3Value = $event?->home_card3_value ?: $evDefaults['home_card3_value'];
    $homeCtaText = $event?->home_cta_text ?: $evDefaults['home_cta_text'];
    $homeCtaSubtext = $event?->home_cta_subtext ?: $evDefaults['home_cta_subtext'];

    $showBanner1 = $event ? (bool) $event->show_home_banner_1 : true;
    $banner1 = $event ? $event->home_banner_1 : $evDefaults['home_banner_1'];
    $banner1Title = $event?->home_banner_1_title ?: $evDefaults['home_banner_1_title'];

    $showBanner2 = $event ? (bool) $event->show_home_banner_2 : true;
    $banner2 = $event ? $event->home_banner_2 : $evDefaults['home_banner_2'];
    $banner2Heading = $event?->home_banner_2_heading ?: $evDefaults['home_banner_2_heading'];
    $banner2Badge = $event?->home_banner_2_badge ?? $evDefaults['home_banner_2_badge'];

    $showBanner3 = $event ? (bool) $event->show_home_banner_3 : true;
    $banner3 = $event ? $event->home_banner_3 : $evDefaults['home_banner_3'];
    $banner3Heading = $event?->home_banner_3_heading ?: $evDefaults['home_banner_3_heading'];
@endphp

<!-- Main Wrapper -->
<main class="ksm-main-wrapper">

    <!-- ==========================================================================
         HERO EVENT BANNER (Image 1)
         ========================================================================== -->
    @if($showBanner1 && $banner1)
        <section class="ksm-hero-banner-container">
            <div class="ksm-banner-card ksm-clickable-image" data-img-src="{{ asset($banner1) }}" data-img-title="{{ $banner1Title }}">
                <img src="{{ asset($banner1) }}" class="img-fluid" alt="{{ $banner1Title }}">
            </div>
        </section>
    @endif

    <!-- ==========================================================================
         MAIN REGISTRATION HERO BLOCK (ULTRA PROFESSIONAL CENTERPIECE)
         ========================================================================== -->
    <section class="ksm-registration-hero text-center text-lg-start">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <!-- Status & Location Badge Bar -->
                <div class="ksm-reg-live-badge">
                    <span class="ksm-pulse-dot"></span>
                    <span>{{ $homeLiveBadge }}</span>
                </div>

                <!-- Main Heading -->
                <h1 class="ksm-reg-title">
                    {{ $homeHeroTitle }}
                </h1>

                <!-- Description -->
                <p class="ksm-reg-desc">
                    {{ $homeHeroDesc }}
                </p>

                <!-- Feature Micro-Cards Grid -->
                <div class="ksm-feature-grid">
                    <div class="ksm-feature-card">
                        <div class="ksm-feature-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div class="ksm-feature-info">
                            <div class="ksm-feature-label">{{ $homeCard1Label }}</div>
                            <div class="ksm-feature-value">{{ $homeCard1Value }}</div>
                        </div>
                    </div>

                    <div class="ksm-feature-card">
                        <div class="ksm-feature-icon">
                            <i class="bi bi-calendar2-week-fill"></i>
                        </div>
                        <div class="ksm-feature-info">
                            <div class="ksm-feature-label">{{ $homeCard2Label }}</div>
                            <div class="ksm-feature-value">{{ $homeCard2Value }}</div>
                        </div>
                    </div>

                    <div class="ksm-feature-card">
                        <div class="ksm-feature-icon">
                            <i class="bi bi-person-check-fill"></i>
                        </div>
                        <div class="ksm-feature-info">
                            <div class="ksm-feature-label">{{ $homeCard3Label }}</div>
                            <div class="ksm-feature-value">{{ $homeCard3Value }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Call to Action Button Column -->
            <div class="col-lg-4 text-center text-lg-end">
                <a href="{{ route('form') }}" class="ksm-btn-registration">
                    <i class="bi bi-pencil-square fs-2"></i>
                    <span>{{ $homeCtaText }}</span>
                    <i class="bi bi-arrow-right-circle-fill fs-3 d-none d-sm-inline"></i>
                </a>
                @if($homeCtaSubtext)
                    <div class="mt-2 text-white-50 small" style="font-size: 0.85rem;">
                        {{ $homeCtaSubtext }}
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         SPECIAL NOTICE & MEETING DETAILS (Image 2)
         ========================================================================== -->
    @if($showBanner2 && $banner2)
        <section class="ksm-content-card">
            <div class="ksm-card-header-bar">
                <h2 class="ksm-card-header-title">
                    <i class="bi bi-megaphone-fill"></i>
                    <span>{{ $banner2Heading }}</span>
                </h2>
                @if($banner2Badge)
                    <span class="badge bg-danger px-3 py-2 rounded-pill" style="font-size: 0.8rem; background-color: var(--ksm-crimson) !important;">
                        {{ $banner2Badge }}
                    </span>
                @endif
            </div>
            <div class="ksm-image-showcase ksm-clickable-image" data-img-src="{{ asset($banner2) }}" data-img-title="{{ $banner2Heading }}">
                <img src="{{ asset($banner2) }}" alt="{{ $banner2Heading }}" class="img-fluid">
            </div>
        </section>
    @endif

    <!-- ==========================================================================
         ORGANIZERS & PATRONS BANNER (Image 3)
         ========================================================================== -->
    @if($showBanner3 && $banner3)
        <section class="ksm-content-card">
            <div class="ksm-card-header-bar">
                <h2 class="ksm-card-header-title">
                    <i class="bi bi-award-fill"></i>
                    <span>{{ $banner3Heading }}</span>
                </h2>
            </div>
            <div class="ksm-image-showcase ksm-clickable-image" data-img-src="{{ asset($banner3) }}" data-img-title="{{ $banner3Heading }}">
                <img src="{{ asset($banner3) }}" alt="{{ $banner3Heading }}" class="img-fluid">
            </div>
        </section>
    @endif

</main>

<!-- ==========================================================================
     IMAGE LIGHTBOX / PREVIEW MODAL
     ========================================================================== -->
<div class="modal fade" id="ksmImageLightboxModal" tabindex="-1" aria-labelledby="ksmImageLightboxModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg" style="background: rgba(20, 10, 10, 0.94); backdrop-filter: blur(15px); border-radius: 20px; border: 1px solid rgba(255, 215, 0, 0.35) !important;">
            <div class="modal-header border-0 pb-0 pt-3 px-3 d-flex align-items-center justify-content-between">
                <h5 class="modal-title text-warning fw-bold" id="ksmModalTitle" style="font-family: 'Poppins', sans-serif; font-size: 1.1rem; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">
                    <i class="bi bi-image me-2"></i> छवि पूर्वावलोकन
                </h5>
                <button type="button" class="btn-close btn-close-white bg-danger p-2 rounded-circle opacity-100 shadow" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-2 p-md-3">
                <img id="ksmModalPreviewImg" src="" class="img-fluid rounded-3 shadow" alt="Full Image View" style="max-height: 85vh; width: auto; max-width: 100%; object-fit: contain;">
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
@includeIf('includes.footer')

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<!-- Lightbox Modal Handler Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalElement = document.getElementById('ksmImageLightboxModal');
        const modalImage = document.getElementById('ksmModalPreviewImg');
        const modalTitle = document.getElementById('ksmModalTitle');
        
        if (modalElement && modalImage) {
            const bsModal = new bootstrap.Modal(modalElement);
            
            document.querySelectorAll('.ksm-clickable-image').forEach(item => {
                item.addEventListener('click', function () {
                    const imgSrc = this.getAttribute('data-img-src') || this.querySelector('img')?.getAttribute('src');
                    const titleText = this.getAttribute('data-img-title') || this.querySelector('img')?.getAttribute('alt') || 'चित्र विवरण';
                    
                    if (imgSrc) {
                        modalImage.setAttribute('src', imgSrc);
                        if (modalTitle) {
                            modalTitle.innerHTML = `<i class="bi bi-zoom-in me-2"></i> ${titleText}`;
                        }
                        bsModal.show();
                    }
                });
            });
        }
    });
</script>

@endsection
