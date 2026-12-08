<!-- Shared Accompanying Members Section (Used on /form & Admin Calling Desk) -->
<div class="col-12 mb-3" id="accompanyingSection" style="display: none;">
    <div class="p-3 rounded border bg-light shadow-sm" style="border-color: #0d6efd !important;">
        <div class="row g-3 align-items-center">
            <div class="col-md-5">
                <label class="form-label fw-bold mb-1" for="accompanying_count_input">
                    👥 आपके साथ और कितने जने आ रहे हैं?
                    <small class="text-muted fw-normal d-block">(How many more members are coming with you?)</small>
                </label>
            </div>
            <div class="col-md-3">
                <input type="number" name="accompanying_count" id="accompanying_count_input"
                       class="form-control shadow-sm fw-bold" min="0" max="20" value="0" disabled>
            </div>
            <div class="col-md-4">
                <div class="d-flex flex-wrap gap-1">
                    @foreach([0, 1, 2, 3, 4, 5] as $cnt)
                        <button type="button" class="btn btn-sm {{ $cnt === 0 ? 'btn-primary' : 'btn-outline-primary' }} acc-quick-btn" data-count="{{ $cnt }}">
                            {{ $cnt === 0 ? '0 (अकेले)' : $cnt }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <div id="accompanyingRows" class="mt-3 row g-2" style="display: none;"></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const section = document.getElementById('accompanyingSection');
    const countInput = document.getElementById('accompanying_count_input');
    const rowsContainer = document.getElementById('accompanyingRows');
    const quickBtns = document.querySelectorAll('.acc-quick-btn');

    function escapeAttr(val) {
        return String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    function syncQuickButtons(count) {
        quickBtns.forEach(btn => {
            const c = parseInt(btn.getAttribute('data-count'), 10);
            btn.classList.toggle('btn-primary', c === count);
            btn.classList.toggle('btn-outline-primary', c !== count);
        });
    }

    function renderAccompanyingRows(rawCount) {
        let count = parseInt(rawCount, 10);
        if (isNaN(count) || count < 0) count = 0;
        if (count > 20) {
            count = 20;
            countInput.value = 20;
        }
        syncQuickButtons(count);

        // Preserve existing typed values when resizing
        const existing = [];
        rowsContainer.querySelectorAll('.acc-member-row').forEach((row, idx) => {
            existing[idx] = {
                name: row.querySelector('.acc-name-input')?.value || '',
                phone: row.querySelector('.acc-phone-input')?.value || '',
            };
        });

        if (count === 0) {
            rowsContainer.innerHTML = '';
            rowsContainer.style.display = 'none';
            return;
        }

        let html = '';
        for (let i = 0; i < count; i++) {
            const prev = existing[i] || { name: '', phone: '' };
            html += `
                <div class="col-12 acc-member-row">
                    <div class="p-2 bg-white rounded border">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-1 text-center fw-bold text-primary small">
                                #${i + 1}
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small mb-1 fw-semibold">
                                    सदस्य ${i + 1} का नाम <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="accompanying_members[${i}][name]"
                                       class="form-control form-control-sm acc-name-input"
                                       placeholder="पूरा नाम दर्ज करें (Required)"
                                       value="${escapeAttr(prev.name)}"
                                       required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small mb-1 fw-semibold">
                                    मोबाइल नंबर <span class="text-muted fw-normal">(Optional / वैकल्पिक)</span>
                                </label>
                                <input type="text"
                                       name="accompanying_members[${i}][phone]"
                                       class="form-control form-control-sm acc-phone-input"
                                       maxlength="10"
                                       placeholder="10 अंकों का मोबाइल नंबर (जरूरी नहीं)"
                                       value="${escapeAttr(prev.phone)}">
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        rowsContainer.innerHTML = html;
        rowsContainer.style.display = 'flex';
    }

    countInput?.addEventListener('input', function () {
        renderAccompanyingRows(this.value);
    });
    countInput?.addEventListener('change', function () {
        if (this.value === '' || parseInt(this.value, 10) < 0) {
            this.value = 0;
        }
        renderAccompanyingRows(this.value);
    });

    quickBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const c = parseInt(this.getAttribute('data-count'), 10);
            countInput.value = c;
            renderAccompanyingRows(c);
        });
    });

    rowsContainer?.addEventListener('input', function (e) {
        if (e.target.classList.contains('acc-phone-input')) {
            e.target.value = e.target.value.replace(/\D/g, '').slice(0, 10);
        }
    });

    function validateCompanionPhoneInput(input, checkLengthOnBlur) {
        const phone = input.value.trim();
        if (!phone) {
            input.dataset.lastCheckedPhone = '';
            return;
        }

        const alertError = (msg) => {
            input.dataset.lastCheckedPhone = '';
            if (window.Swal) {
                Swal.fire('Duplicate / Invalid Mobile!', msg, 'error').then(() => { input.value = ''; });
            } else {
                alert(msg);
            }
            input.value = '';
        };

        if (phone.length !== 10) {
            if (checkLengthOnBlur) {
                alertError('यदि मोबाइल नंबर दर्ज कर रहे हैं तो कृपया 10 अंकों का नंबर लिखें या इसे खाली छोड़ दें।');
            }
            return;
        }

        if (input.dataset.lastCheckedPhone === phone) {
            return;
        }

        const formEl = input.closest('form');
        const mainPhone = formEl?.querySelector('input[name="phone"]')?.value?.trim() || '';
        if (mainPhone && mainPhone === phone) {
            alertError(`मोबाइल नंबर ${phone} मुख्य सदस्य के रूप में पहले से दर्ज है। कृपया अलग नंबर दर्ज करें या खाली छोड़ दें।`);
            return;
        }

        let dupWithSibling = false;
        rowsContainer.querySelectorAll('.acc-phone-input').forEach(other => {
            if (other !== input && other.value.trim() === phone) {
                dupWithSibling = true;
            }
        });
        if (dupWithSibling) {
            alertError(`मोबाइल नंबर ${phone} इसी फॉर्म में किसी अन्य साथी सदस्य के लिए पहले से दर्ज है।`);
            return;
        }

        input.dataset.lastCheckedPhone = phone;
        const eventId = formEl?.querySelector('input[name="event_id"]')?.value || '';
        fetch('/check-duplicate-phone', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify({ phone: phone, event_id: eventId })
        })
        .then(r => r.json())
        .then(data => {
            if (data.exists) {
                if (data.already_registered_info && typeof window.showAlreadyRegisteredDetails === 'function') {
                    input.dataset.lastCheckedPhone = '';
                    window.showAlreadyRegisteredDetails(data.already_registered_info, $(input));
                } else if (data.already_registered_info) {
                    const i = data.already_registered_info;
                    alertError(`${i.headline || 'यह मोबाइल नंबर पहले से पंजीकृत है!'} (${i.name || ''}) — ${i.edit_notice || 'एडिट करने के लिए कार्यालय पर संपर्क करें।'}`);
                } else {
                    alertError(data.message || `मोबाइल नंबर ${phone} इस इवेंट में पहले से पंजीकृत है!`);
                }
            }
        })
        .catch(() => {
            input.dataset.lastCheckedPhone = '';
        });
    }

    rowsContainer?.addEventListener('input', function (e) {
        if (!e.target.classList.contains('acc-phone-input')) return;
        const digits = e.target.value.replace(/\D/g, '').slice(0, 10);
        if (e.target.value !== digits) {
            e.target.value = digits;
        }
        if (digits.length < 10) {
            e.target.dataset.lastCheckedPhone = '';
            return;
        }
        validateCompanionPhoneInput(e.target, false);
    });

    rowsContainer?.addEventListener('focusout', function (e) {
        if (!e.target.classList.contains('acc-phone-input')) return;
        validateCompanionPhoneInput(e.target, true);
    });

    window.setAccompanyingSectionVisible = function (visible) {
        if (!section) return;
        if (visible) {
            section.style.display = '';
            countInput.disabled = false;
            renderAccompanyingRows(countInput.value);
        } else {
            section.style.display = 'none';
            countInput.disabled = true;
            countInput.value = 0;
            renderAccompanyingRows(0);
        }
    };

    window.resetAccompanyingMembers = function () {
        window.setAccompanyingSectionVisible(false);
    };
});
</script>
