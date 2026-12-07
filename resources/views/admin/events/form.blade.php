@extends('admin.layout')
@section('page_title', $isEdit ? 'Edit Event Configuration' : 'Create New Event')

@section('content')
@php
    $scheduleDays = old('schedule_days', $event->modal_schedule_days ?? []);
    if (empty($scheduleDays)) {
        $scheduleDays = [
            [
                'day_badge' => 'दिन 1',
                'header_title' => '',
                'header_style' => 'maroon',
                'col_class' => 'col-12',
                'sessions' => [
                    ['title' => '', 'details' => '', 'accent' => 'danger'],
                ],
            ],
        ];
    }
    $defaultScheduleJson = json_encode(\App\Models\Event::defaultScheduleDays(), JSON_UNESCAPED_UNICODE);
@endphp

<div class="container-fluid px-0">
    <div class="md-page-header">
        <div>
            <h2 class="md-page-title">{{ $isEdit ? 'Edit Event, Modal & Home Banners' : 'Create New Event' }}</h2>
            <p class="md-page-subtitle">Configure event dates, registration limits, popup modal schedule, and home page banners.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <button type="button" class="btn btn-outline-primary fw-semibold" id="openLiveModalPreview">
                <i class="bi bi-eye me-1"></i> Preview Popup Modal
            </button>
            <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to Events
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger shadow-sm">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $isEdit ? route('admin.events.update', $event->id) : route('admin.events.store') }}"
          method="POST"
          enctype="multipart/form-data"
          id="eventAdminForm">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <!-- SECTION 1: EVENT & DATE SETTINGS -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header text-white fw-bold py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <i class="bi bi-calendar-check me-2"></i>1. Event & Date Configuration
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Event Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required
                               placeholder="e.g., कार्यसमिति बैठक (सत्र 2025-2027)"
                               value="{{ old('title', $event->title) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Session / Subtitle</label>
                        <input type="text" name="subtitle" class="form-control"
                               placeholder="e.g., सत्र 2025-2027"
                               value="{{ old('subtitle', $event->subtitle) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Location / City</label>
                        <input type="text" name="location" class="form-control"
                               placeholder="e.g., बीकानेर (राजस्थान)"
                               value="{{ old('location', $event->location) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Display Date Text (on Home & Badge)</label>
                        <input type="text" name="display_date" class="form-control"
                               placeholder="e.g., 11 - 13 अक्टूबर 2026"
                               value="{{ old('display_date', $event->display_date) }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Event Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" class="form-control" required
                               value="{{ old('start_date', optional($event->start_date)->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Event End Date <span class="text-danger">*</span></label>
                        <input type="date" name="end_date" class="form-control" required
                               value="{{ old('end_date', optional($event->end_date)->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Form Min Date <span class="text-danger">*</span></label>
                        <input type="date" name="reg_min_date" class="form-control" required
                               value="{{ old('reg_min_date', optional($event->reg_min_date)->format('Y-m-d')) }}">
                        <small class="text-muted">Earliest check-in</small>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Form Max Date <span class="text-danger">*</span></label>
                        <input type="date" name="reg_max_date" class="form-control" required
                               value="{{ old('reg_max_date', optional($event->reg_max_date)->format('Y-m-d')) }}">
                        <small class="text-muted">Latest check-out</small>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded bg-light border h-100">
                            <div class="d-flex flex-wrap gap-4 align-items-center">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                           {{ old('is_active', $event->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="is_active">
                                        Set as Active Event (Show on Home & /form)
                                    </label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_registration_open" name="is_registration_open" value="1"
                                           {{ old('is_registration_open', $event->is_registration_open) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="is_registration_open">
                                        Registration Open
                                    </label>
                                </div>
                            </div>
                            <small class="text-muted d-block mt-2">
                                <i class="bi bi-info-circle me-1"></i>At a time only one registration can be open. Enabling <strong>Registration Open</strong> will automatically close all other events and make this event Active.
                            </small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Optional Top Notice on Form Page</label>
                        <textarea name="form_top_notice" class="form-control" rows="2"
                                  placeholder="Leave blank to use default registration notice...">{{ old('form_top_notice', $event->form_top_notice) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 2: POPUP MODAL DETAILS -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header text-white fw-bold py-3 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #7A1212 0%, #9E1B1B 100%);">
                <span><i class="bi bi-window-stack me-2"></i>2. Form Opening Popup Modal Details (Manually Editable)</span>
                <button type="button" class="btn btn-sm btn-warning fw-semibold" id="loadSampleScheduleBtn">
                    <i class="bi bi-magic me-1"></i> Load Sample 3-Day Schedule
                </button>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Modal Header Title</label>
                        <input type="text" name="modal_title" id="input_modal_title" class="form-control"
                               placeholder="📌 विशेष सूचना एवं कार्यक्रम विवरण"
                               value="{{ old('modal_title', $event->modal_title) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Modal Header Subtitle (Location / Session)</label>
                        <input type="text" name="modal_subtitle" id="input_modal_subtitle" class="form-control"
                               placeholder="📍 स्थान: बीकानेर (राजस्थान) | सत्र 2025-2027"
                               value="{{ old('modal_subtitle', $event->modal_subtitle) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Top Greeting Badge</label>
                        <input type="text" name="modal_greeting" id="input_modal_greeting" class="form-control"
                               placeholder="🙏 जय गुरु नाना | जय गुरु राम 🙏"
                               value="{{ old('modal_greeting', $event->modal_greeting) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Schedule Section Heading</label>
                        <input type="text" name="modal_schedule_heading" id="input_modal_schedule_heading" class="form-control"
                               placeholder="🗓️ कार्यक्रम विवरण (Schedule & Sessions)"
                               value="{{ old('modal_schedule_heading', $event->modal_schedule_heading) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Schedule Right Badge</label>
                        <input type="text" name="modal_schedule_badge" id="input_modal_schedule_badge" class="form-control"
                               placeholder="अधिवेशन 2026"
                               value="{{ old('modal_schedule_badge', $event->modal_schedule_badge) }}">
                    </div>
                </div>

                <!-- Poster Image Options -->
                <div class="p-3 rounded bg-light border mb-4">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="show_modal_poster" name="show_modal_poster" value="1"
                                       {{ old('show_modal_poster', $event->show_modal_poster ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="show_modal_poster">
                                    Show Poster Image in Modal
                                </label>
                            </div>
                            @if($event->modal_poster_image)
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" id="remove_poster" name="remove_poster" value="1">
                                    <label class="form-check-label text-danger small" for="remove_poster">
                                        Remove current poster image
                                    </label>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Upload New Poster Image</label>
                            <input type="file" name="modal_poster_image_file" id="input_poster_file" class="form-control form-control-sm" accept="image/*">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Or Poster Path (relative)</label>
                            <input type="text" name="modal_poster_image_path" id="input_poster_path" class="form-control form-control-sm"
                                   placeholder="images/ksm2.png"
                                   value="{{ old('modal_poster_image_path', $event->modal_poster_image) }}">
                        </div>
                        <div class="col-md-2 text-center">
                            @if($event->modal_poster_image)
                                <img src="{{ asset($event->modal_poster_image) }}" id="posterAdminThumb" class="img-thumbnail" style="max-height: 70px;" alt="Poster">
                            @else
                                <img src="" id="posterAdminThumb" class="img-thumbnail d-none" style="max-height: 70px;" alt="Poster">
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Schedule Days & Sessions Builder -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-list-task me-2 text-primary"></i>Modal Schedule Days & Sessions
                    </h5>
                    <button type="button" class="btn btn-sm btn-success fw-semibold" id="addDayBtn">
                        <i class="bi bi-plus-lg me-1"></i> Add Day Card
                    </button>
                </div>

                <div id="scheduleDaysContainer" class="row g-3 mb-4">
                    @foreach($scheduleDays as $dayIndex => $day)
                        <div class="col-12 schedule-day-item" data-day-index="{{ $dayIndex }}">
                            <div class="card border shadow-sm">
                                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-2">
                                    <span class="fw-bold day-card-label">Day #{{ $dayIndex + 1 }}</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-day-btn">
                                        <i class="bi bi-trash"></i> Remove Day
                                    </button>
                                </div>
                                <div class="card-body bg-light">
                                    <div class="row g-2 mb-3">
                                        <div class="col-md-5">
                                            <label class="form-label small fw-semibold">Day Header Title</label>
                                            <input type="text" name="schedule_days[{{ $dayIndex }}][header_title]"
                                                   class="form-control form-control-sm day-header-title"
                                                   placeholder="📅 11 अक्टूबर 2026 (रविवार) - ..."
                                                   value="{{ $day['header_title'] ?? '' }}">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label small fw-semibold">Day Badge</label>
                                            <input type="text" name="schedule_days[{{ $dayIndex }}][day_badge]"
                                                   class="form-control form-control-sm day-badge"
                                                   placeholder="दिन 1"
                                                   value="{{ $day['day_badge'] ?? '' }}">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label small fw-semibold">Header Color</label>
                                            <select name="schedule_days[{{ $dayIndex }}][header_style]" class="form-select form-select-sm day-header-style">
                                                <option value="maroon" {{ ($day['header_style'] ?? 'maroon') === 'maroon' ? 'selected' : '' }}>Maroon</option>
                                                <option value="dark" {{ ($day['header_style'] ?? '') === 'dark' ? 'selected' : '' }}>Dark</option>
                                                <option value="primary" {{ ($day['header_style'] ?? '') === 'primary' ? 'selected' : '' }}>Blue</option>
                                                <option value="success" {{ ($day['header_style'] ?? '') === 'success' ? 'selected' : '' }}>Green</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small fw-semibold">Card Width</label>
                                            <select name="schedule_days[{{ $dayIndex }}][col_class]" class="form-select form-select-sm day-col-class">
                                                <option value="col-12" {{ ($day['col_class'] ?? 'col-12') === 'col-12' ? 'selected' : '' }}>Full Width (100%)</option>
                                                <option value="col-md-6" {{ ($day['col_class'] ?? '') === 'col-md-6' ? 'selected' : '' }}>Half Width (50%)</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="small fw-bold text-muted">Sessions / Programs inside this Day</span>
                                        <button type="button" class="btn btn-sm btn-outline-primary add-session-btn">
                                            <i class="bi bi-plus-circle me-1"></i> Add Session
                                        </button>
                                    </div>

                                    <div class="sessions-container d-flex flex-column gap-2">
                                        @foreach(($day['sessions'] ?? []) as $sessIndex => $session)
                                            <div class="p-2 bg-white rounded border session-item">
                                                <div class="row g-2 align-items-start">
                                                    <div class="col-md-4">
                                                        <label class="form-label small mb-1">Session / Sangh Heading</label>
                                                        <input type="text"
                                                               name="schedule_days[{{ $dayIndex }}][sessions][{{ $sessIndex }}][title]"
                                                               class="form-control form-control-sm session-title"
                                                               placeholder="🚩 श्री अखिल भारतवर्षीय..."
                                                               value="{{ $session['title'] ?? '' }}">
                                                    </div>
                                                    <div class="col-md-5">
                                                        <label class="form-label small mb-1">Details / Timings (supports multiple lines)</label>
                                                        <textarea name="schedule_days[{{ $dayIndex }}][sessions][{{ $sessIndex }}][details]"
                                                                  class="form-control form-control-sm session-details"
                                                                  rows="2"
                                                                  placeholder="• सत्र - 1: सुबह 11:55 बजे से">{{ $session['details'] ?? '' }}</textarea>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label small mb-1">Border Color</label>
                                                        <select name="schedule_days[{{ $dayIndex }}][sessions][{{ $sessIndex }}][accent]"
                                                                class="form-select form-select-sm session-accent">
                                                            <option value="danger" {{ ($session['accent'] ?? 'danger') === 'danger' ? 'selected' : '' }}>Red</option>
                                                            <option value="warning" {{ ($session['accent'] ?? '') === 'warning' ? 'selected' : '' }}>Gold / Yellow</option>
                                                            <option value="primary" {{ ($session['accent'] ?? '') === 'primary' ? 'selected' : '' }}>Blue</option>
                                                            <option value="success" {{ ($session['accent'] ?? '') === 'success' ? 'selected' : '' }}>Green</option>
                                                            <option value="dark" {{ ($session['accent'] ?? '') === 'dark' ? 'selected' : '' }}>Dark</option>
                                                            <option value="info" {{ ($session['accent'] ?? '') === 'info' ? 'selected' : '' }}>Cyan</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-1 text-end pt-4">
                                                        <button type="button" class="btn btn-sm btn-outline-danger remove-session-btn" title="Remove Session">
                                                            <i class="bi bi-x-lg"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Extra Notes, Notice Alert & Button Text -->
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Additional Manual Details / Notes in Modal (Optional)</label>
                        <textarea name="modal_extra_html" id="input_modal_extra" class="form-control" rows="3"
                                  placeholder="Any extra instructions, venue address, contact numbers, or special announcement to display in the popup modal...">{{ old('modal_extra_html', $event->modal_extra_html) }}</textarea>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Bottom Highlight Notice Alert</label>
                        <textarea name="modal_notice_text" id="input_modal_notice" class="form-control" rows="2"
                                  placeholder="कृपया अपने आगमन एवं प्रस्थान की सटीक जानकारी फॉर्म में दर्ज करें...">{{ old('modal_notice_text', $event->modal_notice_text) }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Proceed Button Text</label>
                        <input type="text" name="modal_button_text" id="input_modal_button" class="form-control"
                               placeholder="✍️ पंजीकरण फॉर्म भरें / Proceed to Form"
                               value="{{ old('modal_button_text', $event->modal_button_text) }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 3: HOME PAGE REGISTRATION HERO CARD -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header text-white fw-bold py-3" style="background: linear-gradient(135deg, #5C0B0B 0%, #8B1A1A 100%);">
                <i class="bi bi-card-heading me-2"></i>3. Home Page Registration Hero Box (Maroon Card Details)
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Top Live Badge Text</label>
                        <input type="text" name="home_live_badge" class="form-control"
                               placeholder="ऑनलाइन पंजीकरण प्रारंभ • 📍 बीकानेर (राजस्थान) • 📅 11-13 अक्टूबर 2026"
                               value="{{ old('home_live_badge', $event->home_live_badge) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Main Hero Heading</label>
                        <input type="text" name="home_hero_title" class="form-control"
                               placeholder="कार्यसमिति बैठक (सत्र 2025-2027)"
                               value="{{ old('home_hero_title', $event->home_hero_title) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Hero Description</label>
                        <textarea name="home_hero_description" class="form-control" rows="2"
                                  placeholder="श्री अखिल भारतवर्षीय साधुमार्गी जैन संघ द्वारा...">{{ old('home_hero_description', $event->home_hero_description) }}</textarea>
                    </div>

                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded border h-100">
                            <div class="fw-bold small text-primary mb-2">Card 1 (Location)</div>
                            <label class="form-label small mb-1">Label</label>
                            <input type="text" name="home_card1_label" class="form-control form-control-sm mb-2"
                                   placeholder="आयोजन स्थल"
                                   value="{{ old('home_card1_label', $event->home_card1_label) }}">
                            <label class="form-label small mb-1">Value</label>
                            <input type="text" name="home_card1_value" class="form-control form-control-sm"
                                   placeholder="बीकानेर (राजस्थान)"
                                   value="{{ old('home_card1_value', $event->home_card1_value) }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded border h-100">
                            <div class="fw-bold small text-primary mb-2">Card 2 (Date)</div>
                            <label class="form-label small mb-1">Label</label>
                            <input type="text" name="home_card2_label" class="form-control form-control-sm mb-2"
                                   placeholder="आयोजन तिथि"
                                   value="{{ old('home_card2_label', $event->home_card2_label) }}">
                            <label class="form-label small mb-1">Value</label>
                            <input type="text" name="home_card2_value" class="form-control form-control-sm"
                                   placeholder="11 - 13 अक्टूबर 2026"
                                   value="{{ old('home_card2_value', $event->home_card2_value) }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded border h-100">
                            <div class="fw-bold small text-primary mb-2">Card 3 (Process)</div>
                            <label class="form-label small mb-1">Label</label>
                            <input type="text" name="home_card3_label" class="form-control form-control-sm mb-2"
                                   placeholder="डिजिटल प्रक्रिया"
                                   value="{{ old('home_card3_label', $event->home_card3_label) }}">
                            <label class="form-label small mb-1">Value</label>
                            <input type="text" name="home_card3_value" class="form-control form-control-sm"
                                   placeholder="त्वरित फॉर्म & पुष्टि"
                                   value="{{ old('home_card3_value', $event->home_card3_value) }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Registration Button Text</label>
                        <input type="text" name="home_cta_text" class="form-control"
                               placeholder="पंजीकरण करें"
                               value="{{ old('home_cta_text', $event->home_cta_text) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Sub-note Below Button</label>
                        <input type="text" name="home_cta_subtext" class="form-control"
                               placeholder="🔒 अधिकृत साधुमार्गी ऑनलाइन पंजीकरण"
                               value="{{ old('home_cta_subtext', $event->home_cta_subtext) }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 4: HOME PAGE 3 IMAGES & FORM TOP HEADER IMAGE -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header text-white fw-bold py-3" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
                <i class="bi bi-images me-2"></i>4. Home Page 3 Banner Images & Form Top Header Image
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <!-- Home Image 1 -->
                    <div class="col-md-6">
                        <div class="p-3 rounded bg-light border h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold mb-0 text-dark">Home Image 1 (Top Hero Banner)</h6>
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input" type="checkbox" id="show_home_banner_1" name="show_home_banner_1" value="1"
                                           {{ old('show_home_banner_1', $event->show_home_banner_1 ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label small fw-semibold" for="show_home_banner_1">Show</label>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small mb-1">Banner Title / Lightbox Title</label>
                                <input type="text" name="home_banner_1_title" class="form-control form-control-sm"
                                       value="{{ old('home_banner_1_title', $event->home_banner_1_title) }}"
                                       placeholder="संघ समर्पणा महोत्सव एवं वार्षिक अधिवेशन">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small mb-1">Upload Image</label>
                                <input type="file" name="home_banner_1_file" class="form-control form-control-sm banner-file-input" data-preview="preview_home_banner_1" accept="image/*">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small mb-1">Or Image Path (relative)</label>
                                <input type="text" name="home_banner_1_path" class="form-control form-control-sm"
                                       value="{{ old('home_banner_1_path', $event->home_banner_1) }}" placeholder="images/ksm1.png">
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <img id="preview_home_banner_1"
                                     src="{{ $event->home_banner_1 ? asset($event->home_banner_1) : '' }}"
                                     class="img-thumbnail {{ $event->home_banner_1 ? '' : 'd-none' }}"
                                     style="max-height: 75px;" alt="Home Banner 1">
                                @if($event->home_banner_1)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="remove_home_banner_1" name="remove_home_banner_1" value="1">
                                        <label class="form-check-label text-danger small" for="remove_home_banner_1">Remove</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Home Image 2 -->
                    <div class="col-md-6">
                        <div class="p-3 rounded bg-light border h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold mb-0 text-dark">Home Image 2 (Special Notice Card)</h6>
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input" type="checkbox" id="show_home_banner_2" name="show_home_banner_2" value="1"
                                           {{ old('show_home_banner_2', $event->show_home_banner_2 ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label small fw-semibold" for="show_home_banner_2">Show</label>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-8">
                                    <label class="form-label small mb-1">Section Heading</label>
                                    <input type="text" name="home_banner_2_heading" class="form-control form-control-sm"
                                           value="{{ old('home_banner_2_heading', $event->home_banner_2_heading) }}"
                                           placeholder="विशेष सूचना एवं कार्यक्रम विवरण">
                                </div>
                                <div class="col-4">
                                    <label class="form-label small mb-1">Badge</label>
                                    <input type="text" name="home_banner_2_badge" class="form-control form-control-sm"
                                           value="{{ old('home_banner_2_badge', $event->home_banner_2_badge) }}"
                                           placeholder="महत्वपूर्ण">
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small mb-1">Upload Image</label>
                                <input type="file" name="home_banner_2_file" class="form-control form-control-sm banner-file-input" data-preview="preview_home_banner_2" accept="image/*">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small mb-1">Or Image Path (relative)</label>
                                <input type="text" name="home_banner_2_path" class="form-control form-control-sm"
                                       value="{{ old('home_banner_2_path', $event->home_banner_2) }}" placeholder="images/ksm2.png">
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <img id="preview_home_banner_2"
                                     src="{{ $event->home_banner_2 ? asset($event->home_banner_2) : '' }}"
                                     class="img-thumbnail {{ $event->home_banner_2 ? '' : 'd-none' }}"
                                     style="max-height: 75px;" alt="Home Banner 2">
                                @if($event->home_banner_2)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="remove_home_banner_2" name="remove_home_banner_2" value="1">
                                        <label class="form-check-label text-danger small" for="remove_home_banner_2">Remove</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Home Image 3 -->
                    <div class="col-md-6">
                        <div class="p-3 rounded bg-light border h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold mb-0 text-dark">Home Image 3 (Organizers & Patrons)</h6>
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input" type="checkbox" id="show_home_banner_3" name="show_home_banner_3" value="1"
                                           {{ old('show_home_banner_3', $event->show_home_banner_3 ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label small fw-semibold" for="show_home_banner_3">Show</label>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small mb-1">Section Heading</label>
                                <input type="text" name="home_banner_3_heading" class="form-control form-control-sm"
                                       value="{{ old('home_banner_3_heading', $event->home_banner_3_heading) }}"
                                       placeholder="आयोजक एवं निवेदक">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small mb-1">Upload Image</label>
                                <input type="file" name="home_banner_3_file" class="form-control form-control-sm banner-file-input" data-preview="preview_home_banner_3" accept="image/*">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small mb-1">Or Image Path (relative)</label>
                                <input type="text" name="home_banner_3_path" class="form-control form-control-sm"
                                       value="{{ old('home_banner_3_path', $event->home_banner_3) }}" placeholder="images/ksm3.png">
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <img id="preview_home_banner_3"
                                     src="{{ $event->home_banner_3 ? asset($event->home_banner_3) : '' }}"
                                     class="img-thumbnail {{ $event->home_banner_3 ? '' : 'd-none' }}"
                                     style="max-height: 75px;" alt="Home Banner 3">
                                @if($event->home_banner_3)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="remove_home_banner_3" name="remove_home_banner_3" value="1">
                                        <label class="form-check-label text-danger small" for="remove_home_banner_3">Remove</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Form Top Header Image -->
                    <div class="col-md-6">
                        <div class="p-3 rounded bg-light border h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold mb-0 text-dark">Form Page Top Banner Image</h6>
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input" type="checkbox" id="show_form_banner" name="show_form_banner" value="1"
                                           {{ old('show_form_banner', $event->show_form_banner ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label small fw-semibold" for="show_form_banner">Show</label>
                                </div>
                            </div>
                            <p class="small text-muted mb-2">Shown at the top of the registration form (`/form`) above the input fields.</p>
                            <div class="mb-2">
                                <label class="form-label small mb-1">Upload Image</label>
                                <input type="file" name="form_banner_image_file" class="form-control form-control-sm banner-file-input" data-preview="preview_form_banner" accept="image/*">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small mb-1">Or Image Path (relative)</label>
                                <input type="text" name="form_banner_image_path" class="form-control form-control-sm"
                                       value="{{ old('form_banner_image_path', $event->form_banner_image) }}" placeholder="images/ksm1.png">
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <img id="preview_form_banner"
                                     src="{{ $event->form_banner_image ? asset($event->form_banner_image) : '' }}"
                                     class="img-thumbnail {{ $event->form_banner_image ? '' : 'd-none' }}"
                                     style="max-height: 75px;" alt="Form Banner">
                                @if($event->form_banner_image)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="remove_form_banner_image" name="remove_form_banner_image" value="1">
                                        <label class="form-check-label text-danger small" for="remove_form_banner_image">Remove</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            <button type="submit" class="btn btn-primary px-5 fw-semibold">
                <i class="bi bi-save me-2"></i>{{ $isEdit ? 'Save Event & Modal Details' : 'Create Event' }}
            </button>
        </div>
    </form>
</div>

<!-- Live Preview Modal -->
<div class="modal fade" id="livePreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content shadow-lg border-0 rounded-4" style="overflow: hidden;">
            <div class="modal-header border-0 text-white p-3 p-sm-4" style="background: linear-gradient(135deg, #7A1212 0%, #9E1B1B 50%, #680F0F 100%);">
                <div>
                    <h5 class="modal-title fw-bold text-warning mb-1" id="prevModalTitle"></h5>
                    <div class="small text-white-50" id="prevModalSubtitle"></div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3 p-sm-4" style="line-height: 1.6; background-color: #FAF6F0;">
                <div class="text-center mb-3" id="prevGreetingWrap">
                    <span class="badge px-3 py-2 rounded-pill bg-white text-danger border shadow-sm fs-6 fw-bold" style="color: #8B1A1A !important;" id="prevGreeting"></span>
                </div>
                <div class="text-center mb-4" id="prevPosterWrap">
                    <img id="prevPosterImg" src="" class="img-fluid rounded-3 shadow-sm border" style="max-height: 320px; width: auto; object-fit: contain;" alt="Poster">
                </div>
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                    <h6 class="fw-bold m-0" style="color: #5A0E0E; font-size: 1.1rem;" id="prevScheduleHeading"></h6>
                    <span class="badge bg-warning text-dark" id="prevScheduleBadge"></span>
                </div>
                <div class="row g-3 mb-4" id="prevDaysGrid"></div>
                <div class="card border-0 shadow-sm rounded-3 mb-4 bg-white d-none" id="prevExtraWrap">
                    <div class="card-body p-3 small text-dark" id="prevExtraBody"></div>
                </div>
                <div class="alert alert-warning border-start border-4 border-warning text-dark text-center fw-semibold small mb-0 rounded-3" id="prevNoticeWrap"></div>
            </div>
            <div class="modal-footer bg-light p-3 justify-content-center">
                <button type="button" class="btn btn-warning fw-bold px-4 py-2 rounded-3 text-dark shadow-sm" data-bs-dismiss="modal" id="prevButtonText"></button>
            </div>
        </div>
    </div>
</div>

<style>
    .modal { z-index: 9999 !important; }
    .modal-backdrop { z-index: 9998 !important; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const daysContainer = document.getElementById('scheduleDaysContainer');
    const addDayBtn = document.getElementById('addDayBtn');
    const loadSampleBtn = document.getElementById('loadSampleScheduleBtn');
    const defaultSchedule = @json(\App\Models\Event::defaultScheduleDays());

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function buildSessionHtml(dayIdx, sessIdx, data = {}) {
        const accent = data.accent || 'danger';
        return `
            <div class="p-2 bg-white rounded border session-item">
                <div class="row g-2 align-items-start">
                    <div class="col-md-4">
                        <label class="form-label small mb-1">Session / Sangh Heading</label>
                        <input type="text" name="schedule_days[${dayIdx}][sessions][${sessIdx}][title]"
                               class="form-control form-control-sm session-title"
                               placeholder="🚩 श्री अखिल भारतवर्षीय..." value="${escapeHtml(data.title || '')}">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small mb-1">Details / Timings (supports multiple lines)</label>
                        <textarea name="schedule_days[${dayIdx}][sessions][${sessIdx}][details]"
                                  class="form-control form-control-sm session-details" rows="2"
                                  placeholder="• सत्र - 1: सुबह 11:55 बजे से">${escapeHtml(data.details || '')}</textarea>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small mb-1">Border Color</label>
                        <select name="schedule_days[${dayIdx}][sessions][${sessIdx}][accent]"
                                class="form-select form-select-sm session-accent">
                            <option value="danger" ${accent === 'danger' ? 'selected' : ''}>Red</option>
                            <option value="warning" ${accent === 'warning' ? 'selected' : ''}>Gold / Yellow</option>
                            <option value="primary" ${accent === 'primary' ? 'selected' : ''}>Blue</option>
                            <option value="success" ${accent === 'success' ? 'selected' : ''}>Green</option>
                            <option value="dark" ${accent === 'dark' ? 'selected' : ''}>Dark</option>
                            <option value="info" ${accent === 'info' ? 'selected' : ''}>Cyan</option>
                        </select>
                    </div>
                    <div class="col-md-1 text-end pt-4">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-session-btn" title="Remove Session">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
    }

    function buildDayHtml(dayIdx, day = {}) {
        const headerStyle = day.header_style || 'maroon';
        const colClass = day.col_class || 'col-12';
        const sessions = Array.isArray(day.sessions) && day.sessions.length ? day.sessions : [{}];
        const sessionsHtml = sessions.map((s, idx) => buildSessionHtml(dayIdx, idx, s)).join('');

        return `
            <div class="col-12 schedule-day-item" data-day-index="${dayIdx}">
                <div class="card border shadow-sm">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-2">
                        <span class="fw-bold day-card-label">Day #${dayIdx + 1}</span>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-day-btn">
                            <i class="bi bi-trash"></i> Remove Day
                        </button>
                    </div>
                    <div class="card-body bg-light">
                        <div class="row g-2 mb-3">
                            <div class="col-md-5">
                                <label class="form-label small fw-semibold">Day Header Title</label>
                                <input type="text" name="schedule_days[${dayIdx}][header_title]"
                                       class="form-control form-control-sm day-header-title"
                                       placeholder="📅 11 अक्टूबर 2026 (रविवार) - ..." value="${escapeHtml(day.header_title || '')}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small fw-semibold">Day Badge</label>
                                <input type="text" name="schedule_days[${dayIdx}][day_badge]"
                                       class="form-control form-control-sm day-badge"
                                       placeholder="दिन ${dayIdx + 1}" value="${escapeHtml(day.day_badge || ('दिन ' + (dayIdx + 1)))}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small fw-semibold">Header Color</label>
                                <select name="schedule_days[${dayIdx}][header_style]" class="form-select form-select-sm day-header-style">
                                    <option value="maroon" ${headerStyle === 'maroon' ? 'selected' : ''}>Maroon</option>
                                    <option value="dark" ${headerStyle === 'dark' ? 'selected' : ''}>Dark</option>
                                    <option value="primary" ${headerStyle === 'primary' ? 'selected' : ''}>Blue</option>
                                    <option value="success" ${headerStyle === 'success' ? 'selected' : ''}>Green</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Card Width</label>
                                <select name="schedule_days[${dayIdx}][col_class]" class="form-select form-select-sm day-col-class">
                                    <option value="col-12" ${colClass === 'col-12' ? 'selected' : ''}>Full Width (100%)</option>
                                    <option value="col-md-6" ${colClass === 'col-md-6' ? 'selected' : ''}>Half Width (50%)</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold text-muted">Sessions / Programs inside this Day</span>
                            <button type="button" class="btn btn-sm btn-outline-primary add-session-btn">
                                <i class="bi bi-plus-circle me-1"></i> Add Session
                            </button>
                        </div>
                        <div class="sessions-container d-flex flex-column gap-2">${sessionsHtml}</div>
                    </div>
                </div>
            </div>
        `;
    }

    function reindexSchedule() {
        const dayEls = daysContainer.querySelectorAll('.schedule-day-item');
        dayEls.forEach((dayEl, dIdx) => {
            dayEl.dataset.dayIndex = dIdx;
            dayEl.querySelector('.day-card-label').textContent = `Day #${dIdx + 1}`;
            dayEl.querySelector('.day-header-title').name = `schedule_days[${dIdx}][header_title]`;
            dayEl.querySelector('.day-badge').name = `schedule_days[${dIdx}][day_badge]`;
            dayEl.querySelector('.day-header-style').name = `schedule_days[${dIdx}][header_style]`;
            dayEl.querySelector('.day-col-class').name = `schedule_days[${dIdx}][col_class]`;

            dayEl.querySelectorAll('.session-item').forEach((sessEl, sIdx) => {
                sessEl.querySelector('.session-title').name = `schedule_days[${dIdx}][sessions][${sIdx}][title]`;
                sessEl.querySelector('.session-details').name = `schedule_days[${dIdx}][sessions][${sIdx}][details]`;
                sessEl.querySelector('.session-accent').name = `schedule_days[${dIdx}][sessions][${sIdx}][accent]`;
            });
        });
    }

    addDayBtn.addEventListener('click', () => {
        const nextIdx = daysContainer.querySelectorAll('.schedule-day-item').length;
        daysContainer.insertAdjacentHTML('beforeend', buildDayHtml(nextIdx, {
            day_badge: 'दिन ' + (nextIdx + 1),
            header_style: 'maroon',
            col_class: 'col-12',
            sessions: [{}]
        }));
    });

    loadSampleBtn.addEventListener('click', () => {
        if (!confirm('Replace current schedule builder cards with the sample 3-day schedule?')) return;
        daysContainer.innerHTML = defaultSchedule.map((day, idx) => buildDayHtml(idx, day)).join('');
    });

    daysContainer.addEventListener('click', (e) => {
        const removeDayBtn = e.target.closest('.remove-day-btn');
        if (removeDayBtn) {
            removeDayBtn.closest('.schedule-day-item').remove();
            reindexSchedule();
            return;
        }

        const addSessBtn = e.target.closest('.add-session-btn');
        if (addSessBtn) {
            const dayEl = addSessBtn.closest('.schedule-day-item');
            const dIdx = dayEl.dataset.dayIndex;
            const sessContainer = dayEl.querySelector('.sessions-container');
            const sIdx = sessContainer.querySelectorAll('.session-item').length;
            sessContainer.insertAdjacentHTML('beforeend', buildSessionHtml(dIdx, sIdx, {}));
            return;
        }

        const removeSessBtn = e.target.closest('.remove-session-btn');
        if (removeSessBtn) {
            removeSessBtn.closest('.session-item').remove();
            reindexSchedule();
        }
    });

    // Live poster & banner preview when file chosen
    document.querySelectorAll('.banner-file-input').forEach(input => {
        input.addEventListener('change', function () {
            const targetId = this.getAttribute('data-preview');
            const previewEl = document.getElementById(targetId);
            if (this.files && this.files[0] && previewEl) {
                const reader = new FileReader();
                reader.onload = ev => {
                    previewEl.src = ev.target.result;
                    previewEl.classList.remove('d-none');
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });

    const posterFileInput = document.getElementById('input_poster_file');
    let uploadedPreviewDataUrl = null;
    posterFileInput?.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function (ev) {
                uploadedPreviewDataUrl = ev.target.result;
                const thumb = document.getElementById('posterAdminThumb');
                if (thumb) {
                    thumb.src = uploadedPreviewDataUrl;
                    thumb.classList.remove('d-none');
                }
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Live Popup Modal Preview
    document.getElementById('openLiveModalPreview').addEventListener('click', function () {
        const title = document.getElementById('input_modal_title').value || '📌 विशेष सूचना एवं कार्यक्रम विवरण';
        const subtitle = document.getElementById('input_modal_subtitle').value || '';
        const greeting = document.getElementById('input_modal_greeting').value || '';
        const heading = document.getElementById('input_modal_schedule_heading').value || '🗓️ कार्यक्रम विवरण';
        const badge = document.getElementById('input_modal_schedule_badge').value || '';
        const extra = document.getElementById('input_modal_extra').value || '';
        const notice = document.getElementById('input_modal_notice').value || '';
        const btnText = document.getElementById('input_modal_button').value || '✍️ पंजीकरण फॉर्म भरें / Proceed to Form';
        const showPoster = document.getElementById('show_modal_poster').checked && !document.getElementById('remove_poster')?.checked;
        const posterPath = document.getElementById('input_poster_path').value.trim();

        document.getElementById('prevModalTitle').textContent = title;
        document.getElementById('prevModalSubtitle').textContent = subtitle;
        document.getElementById('prevGreeting').textContent = greeting;
        document.getElementById('prevGreetingWrap').classList.toggle('d-none', !greeting);
        document.getElementById('prevScheduleHeading').textContent = heading;
        document.getElementById('prevScheduleBadge').textContent = badge;
        document.getElementById('prevScheduleBadge').classList.toggle('d-none', !badge);
        document.getElementById('prevButtonText').textContent = btnText;

        const posterWrap = document.getElementById('prevPosterWrap');
        const posterImg = document.getElementById('prevPosterImg');
        if (showPoster && (uploadedPreviewDataUrl || posterPath)) {
            posterImg.src = uploadedPreviewDataUrl || ("{{ asset('') }}" + posterPath.replace(/^\/+/, ''));
            posterWrap.classList.remove('d-none');
        } else {
            posterWrap.classList.add('d-none');
        }

        const extraWrap = document.getElementById('prevExtraWrap');
        if (extra.trim()) {
            document.getElementById('prevExtraBody').innerHTML = escapeHtml(extra).replace(/\n/g, '<br>');
            extraWrap.classList.remove('d-none');
        } else {
            extraWrap.classList.add('d-none');
        }

        const noticeWrap = document.getElementById('prevNoticeWrap');
        if (notice.trim()) {
            noticeWrap.innerHTML = '📝 ' + escapeHtml(notice).replace(/\n/g, '<br>');
            noticeWrap.classList.remove('d-none');
        } else {
            noticeWrap.classList.add('d-none');
        }

        const daysGrid = document.getElementById('prevDaysGrid');
        daysGrid.innerHTML = '';
        daysContainer.querySelectorAll('.schedule-day-item').forEach(dayEl => {
            const hTitle = dayEl.querySelector('.day-header-title').value;
            const dBadge = dayEl.querySelector('.day-badge').value;
            const hStyle = dayEl.querySelector('.day-header-style').value;
            const colCls = dayEl.querySelector('.day-col-class').value;
            const headerCls = hStyle === 'dark' ? 'bg-dark text-warning' : (hStyle === 'primary' ? 'bg-primary text-white' : (hStyle === 'success' ? 'bg-success text-white' : 'text-white'));
            const inlineStyle = hStyle === 'maroon' ? 'background-color: #8B1A1A !important;' : '';

            let sessHtml = '';
            dayEl.querySelectorAll('.session-item').forEach((sEl, idx, arr) => {
                const sTitle = sEl.querySelector('.session-title').value;
                const sDet = sEl.querySelector('.session-details').value;
                const accent = sEl.querySelector('.session-accent').value;
                if (!sTitle.trim() && !sDet.trim()) return;
                const textCls = accent === 'warning' ? 'text-warning-emphasis' : (accent === 'info' ? 'text-info-emphasis' : `text-${accent}`);
                sessHtml += `
                    <div class="${idx < arr.length - 1 ? 'mb-3 ' : ''}p-2 rounded bg-light border-start border-3 border-${accent}">
                        ${sTitle ? `<strong class="${textCls} d-block mb-1">${escapeHtml(sTitle)}</strong>` : ''}
                        ${sDet ? `<div class="small text-dark">${escapeHtml(sDet).replace(/\n/g, '<br>')}</div>` : ''}
                    </div>
                `;
            });

            daysGrid.insertAdjacentHTML('beforeend', `
                <div class="${colCls}">
                    <div class="card border-0 shadow-sm rounded-3 overflow-hidden h-100">
                        <div class="card-header ${headerCls} fw-bold py-2 d-flex align-items-center justify-content-between" style="${inlineStyle}">
                            <span>${escapeHtml(hTitle)}</span>
                            ${dBadge ? `<span class="badge bg-warning text-dark">${escapeHtml(dBadge)}</span>` : ''}
                        </div>
                        <div class="card-body p-3 bg-white">${sessHtml}</div>
                    </div>
                </div>
            `);
        });

        new bootstrap.Modal(document.getElementById('livePreviewModal')).show();
    });
});
</script>
@endsection
