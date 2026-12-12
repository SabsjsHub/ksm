@extends('admin.layout')
@section('page_title', 'Office Staff Calling Desk')

@section('content')
@php
    $regMinDate = optional($event?->reg_min_date)->format('Y-m-d') ?? '2026-10-10';
    $regMaxDate = optional($event?->reg_max_date)->format('Y-m-d') ?? '2026-10-13';
    $regMinDateLabel = optional($event?->reg_min_date)->format('d-m-Y') ?? '10-10-2026';
    $regMaxDateLabel = optional($event?->reg_max_date)->format('d-m-Y') ?? '13-10-2026';
@endphp

<div class="container-fluid px-0">
    <!-- Top Staff Header -->
    <div class="md-page-header">
        <div>
            <h2 class="md-page-title">Office Staff Calling Desk</h2>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                <span class="md-page-subtitle">Caller: <strong class="text-dark">{{ $user->name }}</strong></span>
                <span class="md-chip md-chip-primary">{{ $user->roleLabel() }}</span>
                <span class="md-chip md-chip-neutral">{{ $user->departmentsSummary() }}</span>
                @if($event)
                    <span class="md-chip md-chip-success">
                        <span class="status-dot open"></span> {{ $event->title }}
                    </span>
                @endif
            </div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @if($user->isSuperAdmin())
                <a href="{{ route('admin.calling.report') }}" class="btn btn-primary">
                    <i class="bi bi-bar-chart-line me-1"></i> Staff Calling Report
                </a>
            @endif
            <a href="{{ route('forms.index', ['filled_by' => 'OFFICE_STAFF']) }}" class="btn btn-outline-secondary">
                <i class="bi bi-table me-1"></i> View Staff Entries
            </a>
        </div>
    </div>

    <!-- Summary Stats Row -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md">
            <div class="md-kpi-card text-center">
                <div class="text-uppercase text-muted fw-bold" style="font-size: 11px; letter-spacing: 0.05em;">Total Calls</div>
                <div class="fs-3 fw-bold text-primary tabular-nums mt-1">{{ $stats['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="md-kpi-card text-center">
                <div class="text-uppercase text-muted fw-bold" style="font-size: 11px; letter-spacing: 0.05em;">✅ Coming</div>
                <div class="fs-3 fw-bold text-success tabular-nums mt-1">{{ $stats['coming'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="md-kpi-card text-center">
                <div class="text-uppercase text-muted fw-bold" style="font-size: 11px; letter-spacing: 0.05em;">❌ Not Coming</div>
                <div class="fs-3 fw-bold text-danger tabular-nums mt-1">{{ $stats['not_coming'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="md-kpi-card text-center">
                <div class="text-uppercase text-muted fw-bold" style="font-size: 11px; letter-spacing: 0.05em;">🤔 Not Sure</div>
                <div class="fs-3 fw-bold tabular-nums mt-1" style="color: #b06000;">{{ $stats['not_sure'] }}</div>
            </div>
        </div>
        <div class="col-12 col-md">
            <div class="md-kpi-card text-center">
                <div class="text-uppercase text-muted fw-bold" style="font-size: 11px; letter-spacing: 0.05em;">📵 No Answer</div>
                <div class="fs-3 fw-bold text-secondary tabular-nums mt-1">{{ $stats['call_not_received'] }}</div>
            </div>
        </div>
    </div>

    @if(!$event || !$event->is_registration_open)
        <div class="alert alert-warning shadow-sm mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Registration Closed:</strong> Active event registration is currently closed. Ask Super Admin to open an event before logging new calls.
        </div>
    @else
        <!-- Calling Entry Form Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header text-white fw-bold py-3 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
                <span><i class="bi bi-headset me-2"></i>New Calling Registration / Follow-up Entry</span>
                <span class="badge bg-warning text-dark">Caller: {{ $user->name }}</span>
            </div>
            <div class="card-body p-4">
                <form id="officeCallingForm">
                    @csrf
                    <input type="hidden" name="event_id" value="{{ $event->id }}">
                    <input type="hidden" name="filled_by" value="OFFICE_STAFF">
                    <input type="hidden" name="is_coming" id="oc_is_coming_hidden" value="">

                    <div class="row g-3">
                        <!-- Logged-in Staff Name (Auto-filled) -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">कॉलिंग स्टाफ का नाम (Logged-in Staff)</label>
                            <input type="text" name="caller_name" class="form-control bg-light fw-bold text-primary" value="{{ $user->name }}" readonly>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">मोबाइल नंबर (10 अंक) <span class="text-danger">*</span></label>
                            <input type="text" name="phone" id="oc_phone" class="form-control" maxlength="10" required placeholder="10 digit mobile">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">नाम <span class="text-danger">*</span></label>
                            <div class="d-flex align-items-center">
                                <input type="text" name="name" id="oc_name" class="form-control" required>
                                <div id="oc_nameLoader" class="spinner-border spinner-border-sm text-primary ms-2" style="display: none;"></div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">पिता का नाम <span class="text-danger oc-req-star">*</span></label>
                            <input type="text" name="father_name" id="oc_father_name" class="form-control" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">MID</label>
                            <input type="text" name="mid" id="oc_mid" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">आधार कार्ड नंबर</label>
                            <input type="text" name="aadhar_number" id="oc_aadhar" class="form-control" maxlength="12">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-semibold">शहर</label>
                            <select name="city" id="oc_city" class="form-select"></select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-semibold">राज्य</label>
                            <select name="state" id="oc_state" class="form-select"></select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-semibold">अंचल</label>
                            <select name="aanchal" id="oc_aanchal" class="form-select"></select>
                        </div>

                        <!-- Department (Scoped to User's Allowed Units) -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">इकाई (Unit) <span class="text-danger oc-req-star">*</span></label>
                            <div class="border rounded p-2 px-3 bg-light d-flex flex-wrap gap-3">
                                @foreach($departmentOptions as $deptKey => $deptLabel)
                                    <label class="form-check-label d-flex align-items-center gap-1" style="cursor: pointer;">
                                        <input type="radio" name="department" value="{{ $deptKey }}"
                                               class="form-check-input oc-dept-radio"
                                               {{ count($departmentOptions) === 1 ? 'checked' : '' }} required>
                                        <span>{{ $deptLabel }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Post -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">पद (Post) <span class="text-danger oc-req-star">*</span></label>
                            <select name="post" id="oc_post" class="form-select" required>
                                <option value="">-- Select Post --</option>
                                @foreach(($posts ?? \App\Models\Post::activeOrdered()) as $postItem)
                                    <option value="{{ $postItem->value }}">{{ $postItem->name }}</option>
                                @endforeach
                                <option value="OTHER">Other (अन्य)</option>
                            </select>
                            <input type="text" name="other_post_text" id="oc_other_post" class="form-control mt-2" style="display: none;" placeholder="अन्य पद लिखें...">
                        </div>

                        <!-- Call Response / Attendance Status -->
                        <div class="col-12">
                            <label class="form-label fw-bold">कॉल रिस्पॉन्स / उपस्थिति स्थिति (Call Response) <span class="text-danger">*</span></label>
                            <div class="border rounded p-3 bg-light">
                                <div class="d-flex flex-wrap gap-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="attendance_status" value="COMING" id="oc_att_coming" required>
                                        <label class="form-check-label fw-semibold text-success" for="oc_att_coming">✅ हाँ (आ रहे हैं)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="attendance_status" value="NOT_COMING" id="oc_att_not_coming" required>
                                        <label class="form-check-label fw-semibold text-danger" for="oc_att_not_coming">❌ नहीं आ रहे</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="attendance_status" value="NOT_SURE" id="oc_att_not_sure" required>
                                        <label class="form-check-label fw-semibold" style="color: #b45309;" for="oc_att_not_sure">🤔 अभी निश्चित नहीं (Not Sure)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="attendance_status" value="CALL_NOT_RECEIVED" id="oc_att_call_not_received" required>
                                        <label class="form-check-label fw-semibold text-secondary" for="oc_att_call_not_received">📵 कॉल रिसीव नहीं हुआ (Call Not Received)</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Stay Arrangement (when COMING) -->
                        <div class="col-md-6" id="oc_stay_section" style="display: none;">
                            <label class="form-label fw-semibold">रहने की व्यवस्था <span class="text-danger">*</span></label>
                            <div class="p-3 border rounded bg-light d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="stay_arrangement" value="SANGH KI VYAVASTA" id="oc_stay_sangh">
                                    <label class="form-check-label text-success fw-semibold" for="oc_stay_sangh">संघ की व्यवस्था</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="stay_arrangement" value="SWAM KI VYAWASTA" id="oc_stay_self">
                                    <label class="form-check-label text-danger fw-semibold" for="oc_stay_self">स्वयं की व्यवस्था</label>
                                </div>
                            </div>
                        </div>

                        <!-- Reason / Call Notes (when NOT_COMING, NOT_SURE, or CALL_NOT_RECEIVED) -->
                        <div class="col-12" id="oc_reason_section" style="display: none;">
                            <div class="p-3 rounded border bg-light" style="border-color: #ffc107 !important;">
                                <label class="form-label fw-bold" id="oc_reason_label">कारण / कॉल विवरण <span class="text-danger">*</span></label>
                                <div class="d-flex flex-wrap gap-1 mb-2" id="oc_quick_chips"></div>
                                <textarea name="non_attendance_reason" id="oc_reason_input" class="form-control" rows="2" placeholder="कारण या कॉल स्थिति लिखें..."></textarea>
                            </div>
                        </div>

                        @include('partials.accompanying_fields')

                        <!-- Travel Details (when SANGH KI VYAVASTA) -->
                        <div class="col-12" id="oc_travel_section" style="display: none;">
                            <div class="p-3 rounded border bg-white shadow-sm">
                                <h6 class="fw-bold text-primary mb-3">यात्रा विवरण (Travel Details)</h6>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold">आने का वाहन <span class="text-danger">*</span></label>
                                        <select name="travel_type" id="oc_travel_type" class="form-select">
                                            <option value="">आने का वाहन</option>
                                            <option value="Flight">✈️ विमान</option>
                                            <option value="Train">🚆 ट्रैन</option>
                                            <option value="Bus">🚌 बस</option>
                                            <option value="Car">🚗 कार</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4" id="oc_train_wrap" style="display: none;">
                                        <label class="form-label small fw-semibold">ट्रैन नंबर</label>
                                        <input type="text" name="train_number" id="oc_train_number" class="form-control" placeholder="ट्रैन नंबर">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold">वापसी ट्रैन नंबर</label>
                                        <input type="text" name="return_train_number" class="form-control" placeholder="वापसी ट्रैन नंबर">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-semibold">आगमन दिनांक <span class="text-danger">*</span></label>
                                        <input type="date" name="check_in_date" id="oc_check_in_date" class="form-control" min="{{ $regMinDate }}" max="{{ $regMaxDate }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-semibold">आगमन समय <span class="text-danger">*</span></label>
                                        <input type="time" name="check_in_time" id="oc_check_in_time" class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-semibold">प्रस्थान दिनांक <span class="text-danger">*</span></label>
                                        <input type="date" name="check_out_date" id="oc_check_out_date" class="form-control" min="{{ $regMinDate }}" max="{{ $regMaxDate }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-semibold">प्रस्थान समय <span class="text-danger">*</span></label>
                                        <input type="time" name="check_out_time" id="oc_check_out_time" class="form-control">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">टिप्पणी / Remarks</label>
                                        <textarea name="remarks" class="form-control" rows="2" placeholder="अतिरिक्त टिप्पणी..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary fw-bold px-4 py-2 shadow-sm" id="oc_submit_btn" style="display: none;">
                                <i class="bi bi-check2-circle me-1"></i> Save Calling Entry
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Recent Office Calling Logs -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 py-3">
            <h5 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Recent Calling Logs</h5>
            <form method="GET" action="{{ route('admin.calling.index') }}" class="d-flex gap-2 align-items-center">
                <select name="attendance_status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Call Statuses</option>
                    <option value="COMING" {{ request('attendance_status') === 'COMING' ? 'selected' : '' }}>✅ Coming</option>
                    <option value="NOT_COMING" {{ request('attendance_status') === 'NOT_COMING' ? 'selected' : '' }}>❌ Not Coming</option>
                    <option value="NOT_SURE" {{ request('attendance_status') === 'NOT_SURE' ? 'selected' : '' }}>🤔 Not Sure</option>
                    <option value="CALL_NOT_RECEIVED" {{ request('attendance_status') === 'CALL_NOT_RECEIVED' ? 'selected' : '' }}>📵 Call Not Received</option>
                </select>
                @if(request('attendance_status'))
                    <a href="{{ route('admin.calling.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3">ID</th>
                            <th class="px-3">Member</th>
                            <th class="px-3">Phone</th>
                            <th class="px-3">Unit / Post</th>
                            <th class="px-3">Call Status</th>
                            <th class="px-3">Reason / Note</th>
                            <th class="px-3">Called By</th>
                            <th class="px-3">Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($callingLogs as $log)
                            <tr>
                                <td class="px-3"><span class="badge bg-light text-dark">#{{ $log->id }}</span></td>
                                <td class="px-3 fw-semibold">{{ $log->name }}</td>
                                <td class="px-3">{{ $log->phone }}</td>
                                <td class="px-3 small">
                                    {{ $log->department ?: 'N/A' }}
                                    @if($log->post)
                                        <span class="text-muted d-block">{{ $log->post }}</span>
                                    @endif
                                </td>
                                <td class="px-3">
                                    @php $st = $log->resolvedAttendanceStatus(); @endphp
                                    @if($st === 'COMING')
                                        <span class="badge bg-success">Coming</span>
                                        @if(($log->accompanying_count ?? 0) > 0)
                                            <span class="badge bg-info text-dark">+{{ $log->accompanying_count }}</span>
                                        @endif
                                    @elseif($st === 'NOT_SURE')
                                        <span class="badge bg-warning text-dark">Not Sure</span>
                                    @elseif($st === 'CALL_NOT_RECEIVED')
                                        <span class="badge bg-secondary">Call Not Received</span>
                                    @else
                                        <span class="badge bg-danger">Not Coming</span>
                                    @endif
                                </td>
                                <td class="px-3 small">
                                    {{ $log->non_attendance_reason ?: ($log->stay_arrangement ?: '-') }}
                                    @if(($log->accompanying_count ?? 0) > 0)
                                        <div class="text-muted mt-1">With: {{ $log->accompanyingSummary() }}</div>
                                    @endif
                                </td>
                                <td class="px-3 small fw-semibold text-primary">{{ $log->caller_name ?: '-' }}</td>
                                <td class="px-3 small text-muted">{{ $log->created_at?->format('d M, h:i A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">No calling records logged yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($callingLogs->hasPages())
                <div class="p-3 border-top">
                    {{ $callingLogs->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function () {
    const apiBase = "https://apiv1.sadhumargi.com/api";
    const apiToken = "vPW6doIdkAdf";
    const MIN_DATE = "{{ $regMinDate }}";
    const MAX_DATE = "{{ $regMaxDate }}";
    const MIN_LABEL = "{{ $regMinDateLabel }}";
    const MAX_LABEL = "{{ $regMaxDateLabel }}";
    let allStates = [];
    let allAnchals = [];

    const reasonConfigs = {
        NOT_COMING: {
            label: 'नहीं आने का कारण (Reason for Not Coming) <span class="text-danger">*</span>',
            placeholder: 'नहीं आने का कारण लिखें...',
            chips: ['स्वास्थ्य कारण', 'पारिवारिक कार्यक्रम', 'व्यापार / कार्य व्यस्तता', 'यात्रा / टिकट समस्या', 'अन्य कारण']
        },
        NOT_SURE: {
            label: 'अनिश्चितता का कारण / संभावित स्थिति (Not Sure Reason) <span class="text-danger">*</span>',
            placeholder: 'विवरण लिखें...',
            chips: ['कार्यक्रम तय होने पर बताएंगे', 'परिवार से चर्चा शेष', 'टिकट कन्फर्म नहीं', 'स्वास्थ्य स्थिति पर निर्भर', 'अन्य']
        },
        CALL_NOT_RECEIVED: {
            label: 'कॉल रिसीव न होने का कारण / स्थिति (Call Status) <span class="text-danger">*</span>',
            placeholder: 'कॉल की स्थिति लिखें...',
            chips: ['रिंग गई - कॉल रिसीव नहीं हुआ', 'फोन स्विच ऑफ', 'कॉल व्यस्त / कट गया', 'नेटवर्क से बाहर', 'दोबारा कॉल करना है']
        }
    };

    function renderChips(status) {
        const cfg = reasonConfigs[status];
        if (!cfg) return;
        $('#oc_reason_label').html(cfg.label);
        $('#oc_reason_input').attr('placeholder', cfg.placeholder);
        $('#oc_quick_chips').html(cfg.chips.map(t => `<button type="button" class="btn btn-sm btn-outline-secondary oc-chip py-0 px-2">${t}</button>`).join(''));
    }

    $(document).on('click', '.oc-chip', function () {
        const txt = $(this).text().trim();
        const $ta = $('#oc_reason_input');
        const cur = $ta.val().trim();
        $ta.val(!cur ? txt : (cur.includes(txt) ? cur : cur + ' - ' + txt)).focus();
    });

    function setFullFieldsRequired(required) {
        $('#oc_father_name').prop('required', required);
        $('#oc_post').prop('required', required);
        $('.oc-dept-radio').first().prop('required', required);
        $('.oc-req-star').toggle(required);
    }

    $('#oc_post').on('change', function () {
        if ($(this).val() === 'OTHER') {
            $('#oc_other_post').show().prop('required', true);
        } else {
            $('#oc_other_post').hide().prop('required', false).val('');
        }
    });

    $("input[name='attendance_status']").on('change', function () {
        const val = $(this).val();
        if (val === 'COMING') {
            $('#oc_is_coming_hidden').val('1');
            setFullFieldsRequired(true);
            $('#oc_stay_section').show();
            $("input[name='stay_arrangement']").prop('disabled', false).prop('required', true);
            if (window.setAccompanyingSectionVisible) window.setAccompanyingSectionVisible(true);
            $('#oc_reason_section').hide();
            $('#oc_reason_input').prop('disabled', true).prop('required', false).val('');
            $('#oc_submit_btn').hide();
        } else {
            $('#oc_is_coming_hidden').val('0');
            $('#oc_stay_section, #oc_travel_section').hide();
            $("input[name='stay_arrangement']").prop('disabled', true).prop('required', false).prop('checked', false);
            $('#oc_travel_section input, #oc_travel_section select').prop('disabled', true).prop('required', false);
            if (window.setAccompanyingSectionVisible) window.setAccompanyingSectionVisible(false);
            setFullFieldsRequired(val !== 'CALL_NOT_RECEIVED');
            renderChips(val);
            $('#oc_reason_section').show();
            $('#oc_reason_input').prop('disabled', false).prop('required', true);
            $('#oc_submit_btn').show();
        }
    });

    $("input[name='stay_arrangement']").on('change', function () {
        if ($(this).val() === 'SANGH KI VYAVASTA') {
            $('#oc_travel_section').show();
            $('#oc_travel_section input, #oc_travel_section select').prop('disabled', false);
            $('#oc_travel_type, #oc_check_in_date, #oc_check_in_time, #oc_check_out_date, #oc_check_out_time').prop('required', true);
            $('#oc_submit_btn').show();
        } else {
            $('#oc_travel_section').hide();
            $('#oc_travel_section input, #oc_travel_section select').prop('disabled', true).prop('required', false);
            $('#oc_submit_btn').show();
        }
    });

    $('#oc_travel_type').on('change', function () {
        if ($(this).val() === 'Train') {
            $('#oc_train_wrap').show();
            $('#oc_train_number').prop('required', true);
        } else {
            $('#oc_train_wrap').hide();
            $('#oc_train_number').prop('required', false).val('');
        }
    });

    $('#oc_check_in_date, #oc_check_out_date').on('blur', function () {
        const val = $(this).val();
        if (val && (val < MIN_DATE || val > MAX_DATE)) {
            Swal.fire('अमान्य दिनांक!', `दिनांक केवल ${MIN_LABEL} से ${MAX_LABEL} के बीच ही चुनी जा सकती है।`, 'error');
            $(this).val('');
        }
    });

    $('#oc_name, #oc_father_name').on('input', function () {
        this.value = this.value.replace(/[^a-zA-Z\s]/g, '').toUpperCase();
    });
    $('#oc_phone, #oc_aadhar').on('input', function () {
        this.value = this.value.replace(/\D/g, '');
    });

    // Load Cities / States / Anchals from sadhumargi API
    $.get({ url: `${apiBase}/get_cities_all`, headers: { Authorization: `Bearer ${apiToken}`, Accept: 'application/json' } }, function (res) {
        if (res.status) {
            const $c = $('#oc_city').empty().append('<option value="">Select City</option>');
            res.anchals.forEach(c => $c.append(`<option value="${c.city_id}">${c.city_name}</option>`));
        }
    });
    $.get({ url: `${apiBase}/states`, headers: { Authorization: `Bearer ${apiToken}`, Accept: 'application/json' } }, function (res) {
        if (res.status) {
            allStates = res.states;
            const $s = $('#oc_state').empty().append('<option value="">Select State</option>');
            allStates.forEach(s => $s.append(`<option value="${s.state_id}">${s.state_name}</option>`));
        }
    });
    $.get({ url: `${apiBase}/anchals`, headers: { Authorization: `Bearer ${apiToken}`, Accept: 'application/json' } }, function (res) {
        if (res.status) {
            allAnchals = res.anchals;
            const $a = $('#oc_aanchal').empty().append('<option value="">Select Aanchal</option>');
            allAnchals.forEach(a => $a.append(`<option value="${a.anchal_id}">${a.name}</option>`));
        }
    });

    $('#oc_city').on('change', function () {
        const cityId = $(this).val();
        if (!cityId) return;
        $.get({ url: `${apiBase}/location-details/${cityId}`, headers: { Authorization: `Bearer ${apiToken}`, Accept: 'application/json' } }, function (res) {
            if (res.status) {
                $('#oc_state').val(res.data.state.state_id);
                $('#oc_aanchal').val(res.data.anchal.anchal_id);
            }
        });
    });

    // Check duplicate phone + Phone lookup -> MID profiles
    let lastCheckedOcPhone = '';
    let isCheckingOcPhone = false;

    function runOcPhoneDuplicateAndLookup($phoneField, phone) {
        if (phone.length !== 10 || !/^\d{10}$/.test(phone)) return;
        if (phone === lastCheckedOcPhone || isCheckingOcPhone) return;

        let matchedCompanion = false;
        $('.acc-phone-input').each(function () {
            if ($(this).val().trim() === phone) matchedCompanion = true;
        });
        if (matchedCompanion) {
            Swal.fire('Duplicate Mobile!', `मोबाइल नंबर ${phone} साथी सदस्य के रूप में इसी फॉर्म में पहले से दर्ज है।`, 'error').then(() => {
                lastCheckedOcPhone = '';
                $phoneField.val('');
            });
            return;
        }

        isCheckingOcPhone = true;
        lastCheckedOcPhone = phone;

        $.ajax({
            url: '/check-duplicate-phone',
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: {
                phone: phone,
                event_id: $("input[name='event_id']").val()
            },
            success: function (dupRes) {
                isCheckingOcPhone = false;
                if (dupRes.exists) {
                    lastCheckedOcPhone = '';
                    if (dupRes.edit_url && dupRes.existing_summary) {
                        var s = dupRes.existing_summary;
                        var statusMap = {
                            'COMING': 'आ रहे हैं (Coming)',
                            'NOT_COMING': 'नहीं आ रहे (Not Coming)',
                            'NOT_SURE': 'निश्चित नहीं (Not Sure)',
                            'CALL_NOT_RECEIVED': 'Call Not Received'
                        };
                        var stLabel = statusMap[s.attendance_status] || s.attendance_status || '-';
                        var flagHtml = s.called_already_registered
                            ? '<span class="badge bg-success">हाँ — Called (Already Reg.)</span>' + (s.already_registered_called_by ? ' <small>(' + $('<div>').text(s.already_registered_called_by).html() + ')</small>' : '')
                            : '<span class="badge bg-secondary">नहीं</span>';

                        Swal.fire({
                            icon: 'info',
                            title: 'पहले से पंजीकृत (Already Registered)',
                            html: '<div class="text-start small" style="line-height:1.7;">' +
                                  '<div><b>नाम:</b> ' + $('<div>').text(s.name || '-').html() + '</div>' +
                                  '<div><b>मोबाइल:</b> ' + $('<div>').text(s.phone || '').html() + '</div>' +
                                  '<div><b>विभाग:</b> ' + $('<div>').text(s.department || '-').html() + '</div>' +
                                  '<div><b>स्थिति:</b> ' + $('<div>').text(stLabel).html() + '</div>' +
                                  '<div><b>Already Reg. Call Flag:</b> ' + flagHtml + '</div>' +
                                  '<hr class="my-2">' +
                                  '<div class="text-muted">यदि आपने इन्हें कॉल किया है, तो आप इनकी डिटेल्स एडिट करके <b>"Called, But Already Registered"</b> फ्लैग मार्क कर सकते हैं।</div>' +
                                  '</div>',
                            showCancelButton: true,
                            confirmButtonText: '<i class="bi bi-pencil-square"></i> Edit Details & Mark Called (Already Reg.)',
                            cancelButtonText: 'दूसरा नंबर डालें',
                            confirmButtonColor: '#1a73e8',
                            width: 520
                        }).then(function (result) {
                            if (result.isConfirmed) {
                                window.location.href = dupRes.edit_url;
                            } else {
                                $phoneField.val('');
                            }
                        });
                    } else {
                        Swal.fire('Duplicate Mobile!', dupRes.message || 'यह मोबाइल नंबर इस इवेंट में पहले से पंजीकृत है!', 'error').then(() => {
                            $phoneField.val('');
                        });
                    }
                    return;
                }

                $('#oc_nameLoader').show();
                $.ajax({
                    url: `${apiBase}/fetch-profiles`,
                    method: 'POST',
                    headers: { Authorization: `Bearer ${apiToken}`, Accept: 'application/json' },
                    data: { mobile_number: phone },
                    success: function (res) {
                        if (res.profiles && res.profiles.length > 0) {
                            const first = res.profiles[0];
                            const suggestions = res.profiles.map(p => ({
                                label: `${p.first_name} ${p.last_name}`,
                                value: `${p.first_name} ${p.last_name}`,
                                member_id: p.member_id,
                                father_name: p.father_name || p.fathers_name || p.guardian_name || ''
                            }));
                            $('#oc_name').autocomplete({
                                source: suggestions,
                                minLength: 0,
                                select: function (e, ui) {
                                    $('#oc_mid').val(ui.item.member_id);
                                    if (ui.item.father_name) $('#oc_father_name').val(ui.item.father_name.toUpperCase());
                                }
                            }).focus().autocomplete('search', '');
                            const fn = first.father_name || first.fathers_name || first.guardian_name || '';
                            $('#oc_father_name').val(fn ? fn.toUpperCase() : '');
                            if (first.city) {
                                $('#oc_city option').filter(function () {
                                    return $(this).text().trim() === first.city.trim();
                                }).prop('selected', true).trigger('change');
                            }
                        }
                    },
                    complete: function () {
                        $('#oc_nameLoader').hide();
                    }
                });
            },
            error: function () {
                isCheckingOcPhone = false;
            }
        });
    }

    $('#oc_phone').on('input', function () {
        const $phoneField = $(this);
        const digits = $phoneField.val().replace(/\D/g, '').slice(0, 10);
        if ($phoneField.val() !== digits) {
            $phoneField.val(digits);
        }
        if (digits.length < 10) {
            lastCheckedOcPhone = '';
            return;
        }
        runOcPhoneDuplicateAndLookup($phoneField, digits);
    });

    $('#oc_phone').on('blur', function () {
        const $phoneField = $(this);
        const phone = $phoneField.val().trim();
        if (phone.length === 10) {
            runOcPhoneDuplicateAndLookup($phoneField, phone);
        }
    });

    // Submit calling form
    $('#officeCallingForm').on('submit', function (e) {
        e.preventDefault();
        const ocIn = $('#oc_check_in_date').val();
        const ocOut = $('#oc_check_out_date').val();
        if ((ocIn && (ocIn < MIN_DATE || ocIn > MAX_DATE)) || (ocOut && (ocOut < MIN_DATE || ocOut > MAX_DATE))) {
            Swal.fire('अमान्य दिनांक!', `दिनांक केवल ${MIN_LABEL} से ${MAX_LABEL} के बीच ही चुनी जा सकती है।`, 'error');
            return;
        }
        $.ajax({
            url: "{{ route('admin.calling.store') }}",
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: $(this).serialize(),
            beforeSend: function () {
                Swal.fire({ title: 'Saving...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
            },
            success: function (res) {
                Swal.fire('Saved!', res.message, 'success').then(() => location.reload());
            },
            error: function (xhr) {
                Swal.fire('Error!', xhr.responseJSON?.message || 'Failed to save calling record.', 'error');
            }
        });
    });
});
</script>
@endsection
