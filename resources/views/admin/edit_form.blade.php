@extends('admin.layout')

@section('title', 'Edit Registration #' . $form->id)

@section('content')
@php
    $fromCalling = !empty($fromCalling);
    $currentStatus = old('attendance_status', $form->attendance_status ?: ($form->is_coming ? 'COMING' : 'NOT_COMING'));
    $postValues = $posts->pluck('value')->toArray();
    $rawPost = old('post', $form->post);
    $isCustomPost = $rawPost !== null && $rawPost !== '' && !in_array($rawPost, $postValues, true);
    $selectedPost = $isCustomPost ? 'OTHER' : $rawPost;
    $customPostText = old('other_post_text', $isCustomPost ? $rawPost : '');

    $minDate = $event && $event->reg_min_date ? \Carbon\Carbon::parse($event->reg_min_date)->format('Y-m-d') : null;
    $maxDate = $event && $event->reg_max_date ? \Carbon\Carbon::parse($event->reg_max_date)->format('Y-m-d') : null;

    $rawMembers = old('accompanying_members', $form->accompanying_members ?? []);
    if (!is_array($rawMembers)) {
        $rawMembers = [];
    }
    $accCount = (int) old('accompanying_count', $form->accompanying_count ?? count($rawMembers));

    $flagChecked = (bool) old('called_already_registered', $fromCalling ? true : (bool) $form->called_already_registered);
    $backUrl = $fromCalling ? route('admin.calling.index') : route('forms.index');
@endphp

<div class="md-page-header">
    <div>
        <h4 class="mb-1 fw-bold">
            <i class="bi bi-pencil-square text-primary me-1"></i>
            Edit Registration #{{ $form->id }}
        </h4>
        <div class="text-muted small">
            @if($event)
                Event: <strong>{{ $event->name }}</strong>
            @endif
            @if($form->filled_by === 'OFFICE_STAFF' && $form->filled_by_name)
                &nbsp;|&nbsp; Office Call by: <strong>{{ $form->filled_by_name }}</strong>
            @endif
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ $backUrl }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>
            {{ $fromCalling ? 'Back to Office Calling Desk' : 'Back to All Registrations' }}
        </a>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm mb-3">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> कृपया नीचे दी गई त्रुटियां ठीक करें:</div>
        <ul class="mb-0 ps-3 small">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger border-0 shadow-sm mb-3">{{ session('error') }}</div>
@endif

<form action="{{ route('forms.update', $form->id) }}" method="POST" id="editRegistrationForm">
    @csrf
    @method('PUT')
    @if($fromCalling)
        <input type="hidden" name="redirect_to" value="calling">
    @endif

    {{-- Highlighted Flag Card: Called, But Already Registered --}}
    <div class="card border-0 shadow-sm mb-3 {{ ($fromCalling || $form->called_already_registered) ? 'border-start border-4 border-primary' : '' }}" style="background: #f4f8ff;">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                <div class="form-check form-switch fs-6 mb-0">
                    <input class="form-check-input" type="checkbox" role="switch"
                           id="called_already_registered" name="called_already_registered" value="1"
                           {{ $flagChecked ? 'checked' : '' }}>
                    <label class="form-check-label fw-bold text-primary" for="called_already_registered">
                        <i class="bi bi-telephone-check-fill me-1"></i>
                        Called, But Already Registered (कॉल किया गया — पहले से पंजीकृत)
                    </label>
                </div>

                @if($form->called_already_registered && $form->already_registered_called_by)
                    <span class="md-chip bg-success bg-opacity-10 text-success">
                        <i class="bi bi-check-circle-fill me-1"></i>
                        Marked by {{ $form->already_registered_called_by }}
                        @if($form->already_registered_called_at)
                            ({{ $form->already_registered_called_at->format('d M Y, h:i A') }})
                        @endif
                    </span>
                @endif
            </div>

            <div class="small text-muted mb-2">
                यदि ऑफिस स्टाफ ने पहले से पंजीकृत सदस्य को कॉल किया है और उनकी जानकारी अपडेट की जा रही है, तो यह फ्लैग ऑन रखें ताकि कॉलिंग रिपोर्ट में यह कॉल काउंट हो।
            </div>

            <div>
                <label for="already_registered_call_note" class="form-label small fw-semibold mb-1">
                    Call Note / Remark (कॉल नोट — वैकल्पिक)
                </label>
                <textarea name="already_registered_call_note" id="already_registered_call_note"
                          class="form-control form-control-sm" rows="2" maxlength="500"
                          placeholder="जैसे: सदस्य से बात हुई, आने की पुष्टि / ट्रैवल विवरण अपडेट किया गया">{{ old('already_registered_call_note', $form->already_registered_call_note) }}</textarea>
            </div>
        </div>
    </div>

    {{-- Section 1: Member Basic Details --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white py-2 fw-bold">
            <i class="bi bi-person-vcard text-primary me-1"></i> 1. सदस्य विवरण (Member Details)
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="edit_name" class="form-label fw-semibold">पूरा नाम (Full Name) <span class="text-danger">*</span></label>
                    <input type="text" id="edit_name" name="name" class="form-control" required
                           value="{{ old('name', $form->name) }}">
                </div>
                <div class="col-md-4">
                    <label for="edit_father_name" class="form-label fw-semibold">पिता / पति का नाम</label>
                    <input type="text" id="edit_father_name" name="father_name" class="form-control"
                           value="{{ old('father_name', $form->father_name) }}">
                </div>
                <div class="col-md-4">
                    <label for="edit_phone" class="form-label fw-semibold">मोबाइल नंबर (10 अंक) <span class="text-danger">*</span></label>
                    <input type="text" id="edit_phone" name="phone" class="form-control" required
                           maxlength="10" pattern="[0-9]{10}" inputmode="numeric"
                           value="{{ old('phone', $form->phone) }}">
                    <div id="editPhoneWarning" class="text-danger small mt-1 d-none"></div>
                </div>
                <div class="col-md-4">
                    <label for="edit_mid" class="form-label fw-semibold">MID (सदस्य आईडी)</label>
                    <input type="text" id="edit_mid" name="mid" class="form-control"
                           value="{{ old('mid', $form->mid) }}">
                </div>
                <div class="col-md-4">
                    <label for="edit_aadhar" class="form-label fw-semibold">आधार नंबर (12 अंक — वैकल्पिक)</label>
                    <input type="text" id="edit_aadhar" name="aadhar_number" class="form-control"
                           maxlength="12" pattern="[0-9]{12}" inputmode="numeric"
                           value="{{ old('aadhar_number', $form->aadhar_number) }}">
                </div>
            </div>
        </div>
    </div>

    {{-- Section 2: Department, Post & Attendance Status --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white py-2 fw-bold">
            <i class="bi bi-building text-primary me-1"></i> 2. संघ, पद एवं उपस्थिति स्थिति (Department, Post & Attendance)
        </div>
        <div class="card-body">
            {{-- Department --}}
            <div class="mb-3">
                <label class="form-label fw-semibold d-block">आप किस संघ से हैं? (Department)</label>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($allowedDepartments as $deptKey)
                        @php $deptLabel = \App\Models\User::ALL_DEPARTMENTS[$deptKey] ?? $deptKey; @endphp
                        <label class="btn btn-outline-primary btn-sm px-3 py-2">
                            <input type="radio" class="form-check-input me-1" name="department" value="{{ $deptKey }}"
                                   {{ old('department', $form->department) === $deptKey ? 'checked' : '' }}>
                            {{ $deptLabel }}
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Post --}}
            <div class="mb-3">
                <label class="form-label fw-semibold d-block">संघ में पद (Post)</label>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($posts as $postItem)
                        <label class="btn btn-outline-secondary btn-sm px-3 py-1">
                            <input type="radio" class="form-check-input me-1 post-radio" name="post" value="{{ $postItem->value }}"
                                   {{ $selectedPost === $postItem->value ? 'checked' : '' }}>
                            {{ $postItem->name }}
                        </label>
                    @endforeach
                    <label class="btn btn-outline-secondary btn-sm px-3 py-1">
                        <input type="radio" class="form-check-input me-1 post-radio" name="post" value="OTHER"
                               {{ $selectedPost === 'OTHER' ? 'checked' : '' }}>
                        Other (अन्य)
                    </label>
                </div>
                <div id="otherPostContainer" class="mt-2 {{ $selectedPost === 'OTHER' ? '' : 'd-none' }}" style="max-width: 420px;">
                    <input type="text" name="other_post_text" id="other_post_text" class="form-control form-control-sm"
                           placeholder="कृपया अन्य पद लिखें" value="{{ $customPostText }}">
                </div>
            </div>

            {{-- Attendance Status --}}
            <div class="mb-3">
                <label class="form-label fw-semibold d-block">उपस्थिति स्थिति (Attendance Status) <span class="text-danger">*</span></label>
                <div class="d-flex flex-wrap gap-2">
                    @php
                        $statuses = [
                            'COMING' => ['label' => 'हाँ, आ रहे हैं (Coming)', 'cls' => 'btn-outline-success'],
                            'NOT_COMING' => ['label' => 'नहीं आ रहे हैं (Not Coming)', 'cls' => 'btn-outline-danger'],
                            'NOT_SURE' => ['label' => 'निश्चित नहीं है (Not Sure)', 'cls' => 'btn-outline-warning'],
                            'CALL_NOT_RECEIVED' => ['label' => 'कॉल रिसीव नहीं हुआ (Call Not Received)', 'cls' => 'btn-outline-secondary'],
                        ];
                    @endphp
                    @foreach($statuses as $stVal => $stMeta)
                        <label class="btn {{ $stMeta['cls'] }} btn-sm px-3 py-2">
                            <input type="radio" class="form-check-input me-1 attendance-radio" name="attendance_status"
                                   value="{{ $stVal }}" {{ $currentStatus === $stVal ? 'checked' : '' }} required>
                            {{ $stMeta['label'] }}
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Reason when NOT COMING / NOT SURE / CALL NOT RECEIVED --}}
            <div id="reasonContainer" class="{{ $currentStatus === 'COMING' ? 'd-none' : '' }}">
                <label for="non_attendance_reason" class="form-label fw-semibold text-danger">
                    कारण / विवरण (Reason) <span class="text-danger">*</span>
                </label>
                <textarea name="non_attendance_reason" id="non_attendance_reason" rows="2" class="form-control"
                          placeholder="न आने / निश्चित न होने / कॉल न उठाने का कारण लिखें">{{ old('non_attendance_reason', $form->non_attendance_reason) }}</textarea>
            </div>
        </div>
    </div>

    {{-- Section 3: Travel, Stay & Companions (Only when COMING) --}}
    <div id="comingDetailsSection" class="{{ $currentStatus === 'COMING' ? '' : 'd-none' }}">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white py-2 fw-bold">
                <i class="bi bi-suitcase2 text-primary me-1"></i> 3. आवास एवं यात्रा विवरण (Stay & Travel Details)
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold d-block">रुकने की व्यवस्था (Stay Arrangement)</label>
                        <div class="d-flex flex-wrap gap-3 pt-1">
                            <label class="form-check-label">
                                <input type="radio" class="form-check-input me-1" name="stay_arrangement" value="SANGH KI VYAVASTA"
                                       {{ old('stay_arrangement', $form->stay_arrangement) === 'SANGH KI VYAVASTA' ? 'checked' : '' }}>
                                संघ की व्यवस्था
                            </label>
                            <label class="form-check-label">
                                <input type="radio" class="form-check-input me-1" name="stay_arrangement" value="SWAM KI VYAWASTA"
                                       {{ old('stay_arrangement', $form->stay_arrangement) === 'SWAM KI VYAWASTA' ? 'checked' : '' }}>
                                स्वयं की व्यवस्था
                            </label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="edit_travel_type" class="form-label fw-semibold">यात्रा का माध्यम (Travel Type)</label>
                        <select name="travel_type" id="edit_travel_type" class="form-select">
                            <option value="">-- चुनें --</option>
                            @foreach(['Flight', 'Train', 'Bus', 'Car'] as $tt)
                                <option value="{{ $tt }}" {{ old('travel_type', $form->travel_type) === $tt ? 'selected' : '' }}>{{ $tt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="edit_train_number" class="form-label fw-semibold">आने वाली ट्रेन / फ्लाइट नं.</label>
                        <input type="text" id="edit_train_number" name="train_number" class="form-control"
                               value="{{ old('train_number', $form->train_number) }}">
                    </div>
                    <div class="col-md-3">
                        <label for="edit_return_train_number" class="form-label fw-semibold">वापसी ट्रेन / फ्लाइट नं.</label>
                        <input type="text" id="edit_return_train_number" name="return_train_number" class="form-control"
                               value="{{ old('return_train_number', $form->return_train_number) }}">
                    </div>
                    <div class="col-md-3">
                        <label for="edit_check_in_date" class="form-label fw-semibold">आगमन तिथि (Check-in Date)</label>
                        <input type="date" id="edit_check_in_date" name="check_in_date" class="form-control"
                               @if($minDate) min="{{ $minDate }}" @endif @if($maxDate) max="{{ $maxDate }}" @endif
                               value="{{ old('check_in_date', $form->check_in_date ? \Carbon\Carbon::parse($form->check_in_date)->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="edit_check_in_time" class="form-label fw-semibold">आगमन समय (Check-in Time)</label>
                        <input type="time" id="edit_check_in_time" name="check_in_time" class="form-control"
                               value="{{ old('check_in_time', $form->check_in_time) }}">
                    </div>
                    <div class="col-md-3">
                        <label for="edit_check_out_date" class="form-label fw-semibold">प्रस्थान तिथि (Check-out Date)</label>
                        <input type="date" id="edit_check_out_date" name="check_out_date" class="form-control"
                               @if($minDate) min="{{ $minDate }}" @endif @if($maxDate) max="{{ $maxDate }}" @endif
                               value="{{ old('check_out_date', $form->check_out_date ? \Carbon\Carbon::parse($form->check_out_date)->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="edit_check_out_time" class="form-label fw-semibold">प्रस्थान समय (Check-out Time)</label>
                        <input type="time" id="edit_check_out_time" name="check_out_time" class="form-control"
                               value="{{ old('check_out_time', $form->check_out_time) }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 4: Companions --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white py-2 fw-bold d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span><i class="bi bi-people-fill text-primary me-1"></i> 4. साथ आने वाले सदस्य (Accompanying Members)</span>
                <div class="d-flex align-items-center gap-2">
                    <span class="small text-muted">संख्या:</span>
                    <input type="number" name="accompanying_count" id="accompanying_count"
                           class="form-control form-control-sm text-center" style="width: 80px;"
                           min="0" max="50" value="{{ $accCount }}">
                    <div class="btn-group btn-group-sm">
                        @for($n = 0; $n <= 5; $n++)
                            <button type="button" class="btn btn-outline-secondary acc-quick-btn" data-count="{{ $n }}">{{ $n }}</button>
                        @endfor
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div id="accRowsContainer" class="row g-2"></div>
                <div id="accEmptyMsg" class="text-muted small {{ $accCount > 0 ? 'd-none' : '' }}">
                    कोई अतिरिक्त सदस्य नहीं जोड़ा गया है। ऊपर संख्या चुनें या टाइप करें (नाम अनिवार्य, मोबाइल वैकल्पिक)।
                </div>
            </div>
        </div>
    </div>

    {{-- Remarks & Save --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="mb-3">
                <label for="edit_remarks" class="form-label fw-semibold">रिमार्क्स / विशेष टिप्पणी (Remarks)</label>
                <textarea name="remarks" id="edit_remarks" rows="2" class="form-control"
                          placeholder="कोई अन्य जानकारी या निर्देश">{{ old('remarks', $form->remarks) }}</textarea>
            </div>
            <div class="d-flex flex-wrap justify-content-end gap-2">
                <a href="{{ $backUrl }}" class="btn btn-outline-secondary">रद्द करें (Cancel)</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check2-circle me-1"></i> Save Changes
                </button>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var formId = {{ (int) $form->id }};
    var eventId = {{ (int) ($form->event_id ?? 0) }};
    var csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    // 1. Other post toggle
    document.querySelectorAll('.post-radio').forEach(function (radio) {
        radio.addEventListener('change', function () {
            var box = document.getElementById('otherPostContainer');
            var inp = document.getElementById('other_post_text');
            if (this.value === 'OTHER' && this.checked) {
                box.classList.remove('d-none');
                inp.required = true;
            } else {
                box.classList.add('d-none');
                inp.required = false;
            }
        });
    });

    // 2. Attendance status toggle (COMING vs others)
    function syncAttendanceSections() {
        var checked = document.querySelector('.attendance-radio:checked');
        var val = checked ? checked.value : 'COMING';
        var reasonBox = document.getElementById('reasonContainer');
        var reasonInput = document.getElementById('non_attendance_reason');
        var comingSec = document.getElementById('comingDetailsSection');

        if (val === 'COMING') {
            reasonBox.classList.add('d-none');
            reasonInput.required = false;
            comingSec.classList.remove('d-none');
        } else {
            reasonBox.classList.remove('d-none');
            reasonInput.required = true;
            comingSec.classList.add('d-none');
        }
    }
    document.querySelectorAll('.attendance-radio').forEach(function (radio) {
        radio.addEventListener('change', syncAttendanceSections);
    });
    syncAttendanceSections();

    // 3. Accompanying Members Builder
    var initialMembers = @json(array_values($rawMembers));
    var countInput = document.getElementById('accompanying_count');
    var container = document.getElementById('accRowsContainer');
    var emptyMsg = document.getElementById('accEmptyMsg');

    function escapeHtml(str) {
        return String(str || '').replace(/[&<>"']/g, function (m) {
            return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m];
        });
    }

    function snapshotCurrentMembers() {
        var list = [];
        container.querySelectorAll('.acc-row-item').forEach(function (row) {
            var nameEl = row.querySelector('.acc-name-input');
            var phoneEl = row.querySelector('.acc-phone-input');
            list.push({
                name: nameEl ? nameEl.value : '',
                phone: phoneEl ? phoneEl.value : ''
            });
        });
        return list.length ? list : initialMembers;
    }

    function renderCompanionRows(count) {
        count = Math.max(0, Math.min(50, parseInt(count, 10) || 0));
        var existing = snapshotCurrentMembers();
        initialMembers = existing;

        container.innerHTML = '';
        if (count === 0) {
            emptyMsg.classList.remove('d-none');
            return;
        }
        emptyMsg.classList.add('d-none');

        for (var i = 0; i < count; i++) {
            var m = existing[i] || { name: '', phone: '' };
            var col = document.createElement('div');
            col.className = 'col-12 acc-row-item';
            col.innerHTML =
                '<div class="p-2 border rounded bg-light row g-2 align-items-center">' +
                    '<div class="col-auto"><span class="badge bg-primary">' + (i + 1) + '</span></div>' +
                    '<div class="col-md-5">' +
                        '<input type="text" name="accompanying_members[' + i + '][name]" class="form-control form-control-sm acc-name-input" required placeholder="सदस्य का नाम *" value="' + escapeHtml(m.name) + '">' +
                    '</div>' +
                    '<div class="col-md-5">' +
                        '<input type="text" name="accompanying_members[' + i + '][phone]" class="form-control form-control-sm acc-phone-input" maxlength="10" pattern="[0-9]{10}" inputmode="numeric" placeholder="मोबाइल नंबर (वैकल्पिक - 10 अंक)" value="' + escapeHtml(m.phone) + '">' +
                    '</div>' +
                '</div>';
            container.appendChild(col);
        }
    }

    countInput.addEventListener('input', function () {
        renderCompanionRows(this.value);
    });
    document.querySelectorAll('.acc-quick-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            countInput.value = this.dataset.count;
            renderCompanionRows(this.dataset.count);
        });
    });
    renderCompanionRows(countInput.value);

    // 4. Duplicate mobile check on main phone & companion phones (excluding current form)
    async function checkPhoneDuplicate(phone) {
        if (!/^\d{10}$/.test(phone) || !eventId) return { exists: false };
        var res = await fetch('/check-duplicate-phone', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                phone: phone,
                event_id: eventId,
                exclude_form_id: formId
            })
        });
        return await res.json();
    }

    var editPhoneEl = document.getElementById('edit_phone');
    var editPhoneWarn = document.getElementById('editPhoneWarning');
    var lastCheckedEditPhone = editPhoneEl ? editPhoneEl.value.trim() : '';

    async function runEditMainPhoneCheck(val) {
        if (!/^\d{10}$/.test(val) || val === lastCheckedEditPhone) return;
        lastCheckedEditPhone = val;
        editPhoneWarn.classList.add('d-none');
        try {
            var data = await checkPhoneDuplicate(val);
            if (data.exists) {
                lastCheckedEditPhone = '';
                editPhoneWarn.textContent = data.message || 'यह मोबाइल नंबर इस इवेंट में किसी अन्य रजिस्ट्रेशन में मौजूद है।';
                editPhoneWarn.classList.remove('d-none');
                Swal.fire('Duplicate Mobile!', editPhoneWarn.textContent, 'error');
            }
        } catch (e) {
            lastCheckedEditPhone = '';
        }
    }

    if (editPhoneEl) {
        editPhoneEl.addEventListener('input', function () {
            var digits = this.value.replace(/\D/g, '').slice(0, 10);
            if (this.value !== digits) this.value = digits;
            editPhoneWarn.classList.add('d-none');
            if (digits.length < 10) {
                lastCheckedEditPhone = '';
                return;
            }
            runEditMainPhoneCheck(digits);
        });
        editPhoneEl.addEventListener('blur', function () {
            runEditMainPhoneCheck(this.value.trim());
        });
    }

    async function runEditCompanionCheck(target, checkLengthOnBlur) {
        var val = target.value.trim();
        if (!val) {
            target.dataset.lastCheckedPhone = '';
            return;
        }
        if (!/^\d{10}$/.test(val)) {
            if (checkLengthOnBlur) {
                Swal.fire('गलत मोबाइल नंबर', 'साथ आने वाले सदस्य का मोबाइल नंबर 10 अंकों का होना चाहिए।', 'warning');
            }
            return;
        }
        if (target.dataset.lastCheckedPhone === val) return;

        var phones = [];
        if (editPhoneEl && /^\d{10}$/.test(editPhoneEl.value.trim())) phones.push(editPhoneEl.value.trim());
        container.querySelectorAll('.acc-phone-input').forEach(function (inp) {
            if (inp !== target && /^\d{10}$/.test(inp.value.trim())) {
                phones.push(inp.value.trim());
            }
        });
        if (phones.includes(val)) {
            target.dataset.lastCheckedPhone = '';
            Swal.fire('Duplicate Mobile!', 'यह मोबाइल नंबर मुख्य सदस्य या किसी अन्य साथी के साथ डुप्लिकेट है।', 'error');
            target.value = '';
            return;
        }
        target.dataset.lastCheckedPhone = val;
        try {
            var data = await checkPhoneDuplicate(val);
            if (data.exists) {
                target.dataset.lastCheckedPhone = '';
                Swal.fire('Duplicate Mobile!', data.message || 'यह मोबाइल नंबर इस इवेंट में पहले से पंजीकृत है।', 'error');
                target.value = '';
            }
        } catch (err) {
            target.dataset.lastCheckedPhone = '';
        }
    }

    container.addEventListener('input', function (e) {
        if (!e.target.classList.contains('acc-phone-input')) return;
        var digits = e.target.value.replace(/\D/g, '').slice(0, 10);
        if (e.target.value !== digits) e.target.value = digits;
        if (digits.length < 10) {
            e.target.dataset.lastCheckedPhone = '';
            return;
        }
        runEditCompanionCheck(e.target, false);
    });

    container.addEventListener('focusout', function (e) {
        if (!e.target.classList.contains('acc-phone-input')) return;
        runEditCompanionCheck(e.target, true);
    });
});
</script>
@endpush
@endsection
