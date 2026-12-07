@php
    $defaults = \App\Models\Event::defaultTemplateAttributes();
    $modalTitle = $event?->modal_title ?: $defaults['modal_title'];
    $modalSubtitle = $event?->modal_subtitle ?: trim(
        ($event?->location ? '📍 स्थान: ' . $event->location : '') .
        ($event?->location && $event?->subtitle ? ' | ' : '') .
        ($event?->subtitle ?: '')
    ) ?: $defaults['modal_subtitle'];
    $modalGreeting = $event?->modal_greeting ?? $defaults['modal_greeting'];
    $showPoster = $event ? (bool) $event->show_modal_poster : true;
    $posterPath = $event?->modal_poster_image ?? $defaults['modal_poster_image'];
    $scheduleHeading = $event?->modal_schedule_heading ?: $defaults['modal_schedule_heading'];
    $scheduleBadge = $event?->modal_schedule_badge ?: $defaults['modal_schedule_badge'];
    $scheduleDays = $event && is_array($event->modal_schedule_days)
        ? $event->modal_schedule_days
        : $defaults['modal_schedule_days'];
    $extraNotes = $event?->modal_extra_html;
    $noticeText = $event?->modal_notice_text ?? $defaults['modal_notice_text'];
    $buttonText = $event?->modal_button_text ?: $defaults['modal_button_text'];
@endphp

<!-- Welcome & Schedule Modal -->
<div class="modal fade" id="myModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content shadow-lg border-0 rounded-4" style="overflow: hidden;">

            <!-- Header -->
            <div class="modal-header border-0 text-white p-3 p-sm-4" style="background: linear-gradient(135deg, #7A1212 0%, #9E1B1B 50%, #680F0F 100%);">
                <div>
                    <h5 class="modal-title fw-bold text-warning mb-1" style="font-family: 'Poppins', sans-serif;">
                        {{ $modalTitle }}
                    </h5>
                    @if($modalSubtitle)
                        <div class="small text-white-50" style="font-size: 0.9rem;">
                            {{ $modalSubtitle }}
                        </div>
                    @endif
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body p-3 p-sm-4" style="line-height: 1.6; background-color: #FAF6F0;">

                <!-- Spiritual Greeting -->
                @if($modalGreeting)
                    <div class="text-center mb-3">
                        <span class="badge px-3 py-2 rounded-pill bg-white text-danger border shadow-sm fs-6 fw-bold" style="color: #8B1A1A !important;">
                            {{ $modalGreeting }}
                        </span>
                    </div>
                @endif

                <!-- Poster Banner Image -->
                @if($showPoster && $posterPath)
                    <div class="text-center mb-4">
                        <img src="{{ asset($posterPath) }}" class="img-fluid rounded-3 shadow-sm border" alt="{{ $modalTitle }}" style="max-height: 380px; width: auto; object-fit: contain;">
                    </div>
                @endif

                <!-- Schedule Section Heading -->
                @if($scheduleHeading || $scheduleBadge || !empty($scheduleDays))
                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                        <h6 class="fw-bold m-0" style="color: #5A0E0E; font-size: 1.1rem;">
                            {{ $scheduleHeading }}
                        </h6>
                        @if($scheduleBadge)
                            <span class="badge bg-warning text-dark font-weight-bold">{{ $scheduleBadge }}</span>
                        @endif
                    </div>
                @endif

                <!-- Session Cards Grid -->
                @if(!empty($scheduleDays))
                    <div class="row g-3 mb-4">
                        @foreach($scheduleDays as $day)
                            @php
                                $colClass = ($day['col_class'] ?? 'col-12') === 'col-md-6' ? 'col-md-6' : 'col-12';
                                $headerStyle = $day['header_style'] ?? 'maroon';
                                $headerClass = match ($headerStyle) {
                                    'dark' => 'bg-dark text-warning',
                                    'primary' => 'bg-primary text-white',
                                    'success' => 'bg-success text-white',
                                    default => 'text-white',
                                };
                                $headerInline = $headerStyle === 'maroon' ? 'background-color: #8B1A1A !important;' : '';
                                $sessions = $day['sessions'] ?? [];
                            @endphp
                            <div class="{{ $colClass }}">
                                <div class="card border-0 shadow-sm rounded-3 overflow-hidden h-100">
                                    <div class="card-header {{ $headerClass }} fw-bold py-2 d-flex align-items-center justify-content-between" style="{{ $headerInline }}">
                                        <span>{{ $day['header_title'] ?? '' }}</span>
                                        @if(!empty($day['day_badge']))
                                            <span class="badge bg-warning text-dark">{{ $day['day_badge'] }}</span>
                                        @endif
                                    </div>
                                    <div class="card-body p-3 bg-white">
                                        @foreach($sessions as $session)
                                            @php
                                                $accent = $session['accent'] ?? 'danger';
                                                $titleClass = match ($accent) {
                                                    'warning' => 'text-warning-emphasis',
                                                    'primary' => 'text-primary',
                                                    'dark' => 'text-dark',
                                                    'success' => 'text-success',
                                                    'info' => 'text-info-emphasis',
                                                    default => 'text-danger',
                                                };
                                                $titleInline = $accent === 'warning' ? 'color: #9C6B00 !important;' : '';
                                            @endphp
                                            <div class="{{ !$loop->last ? 'mb-3 ' : '' }}p-2 rounded bg-light border-start border-3 border-{{ $accent }}">
                                                @if(!empty($session['title']))
                                                    <strong class="{{ $titleClass }} d-block mb-1" style="{{ $titleInline }}">{{ $session['title'] }}</strong>
                                                @endif
                                                @if(!empty($session['details']))
                                                    <div class="small text-dark">{!! nl2br(e($session['details'])) !!}</div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Extra Manual Details -->
                @if(!empty($extraNotes))
                    <div class="card border-0 shadow-sm rounded-3 mb-4 bg-white">
                        <div class="card-body p-3 small text-dark">
                            {!! nl2br(e($extraNotes)) !!}
                        </div>
                    </div>
                @endif

                <!-- Highlight Notice Alert -->
                @if(!empty($noticeText))
                    <div class="alert alert-warning border-start border-4 border-warning text-dark text-center fw-semibold small mb-0 rounded-3" role="alert">
                        📝 {!! nl2br(e($noticeText)) !!}
                    </div>
                @endif

            </div>

            <!-- Footer -->
            <div class="modal-footer bg-light p-3 justify-content-center">
                <button type="button" class="btn btn-warning fw-bold px-4 py-2 rounded-3 text-dark shadow-sm" data-bs-dismiss="modal">
                    {{ $buttonText }}
                </button>
            </div>

        </div>
    </div>
</div>
