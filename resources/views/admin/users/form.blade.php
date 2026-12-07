@extends('admin.layout')
@section('page_title', $isEdit ? 'Edit User Account' : 'Create User Account')

@section('content')
@php
    $selectedRole = old('role', $user->role ?? \App\Models\User::ROLE_DEPT_USER);
    $selectedDepts = old('allowed_departments', $user->allowed_departments ?? array_keys($departments));
    if (!is_array($selectedDepts)) {
        $selectedDepts = [];
    }
@endphp

<div class="container-fluid px-0" style="max-width: 860px;">
    <div class="md-page-header">
        <div>
            <h2 class="md-page-title">{{ $isEdit ? 'Edit User Account' : 'Create New User Account' }}</h2>
            <p class="md-page-subtitle">Assign account role and unit permissions (श्री संघ / महिला समिति / युवा संघ).</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Users
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ $isEdit ? route('admin.users.update', $user->id) : route('admin.users.store') }}" method="POST">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required
                               placeholder="e.g., Rahul Sharma"
                               value="{{ old('name', $user->name) }}">
                        <small class="text-muted">For Office Staff, this name auto-fills on the Calling Desk form.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Login Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required
                               placeholder="staff@example.com"
                               value="{{ old('email', $user->email) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Password {{ $isEdit ? '(Leave blank to keep existing)' : '' }}
                            @if(!$isEdit)<span class="text-danger">*</span>@endif
                        </label>
                        <input type="password" name="password" class="form-control" {{ $isEdit ? '' : 'required' }} minlength="6">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" {{ $isEdit ? '' : 'required' }} minlength="6">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Account Role <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            <div class="col-md-3">
                                <label class="border rounded p-3 d-block h-100 bg-light" style="cursor: pointer;">
                                    <input type="radio" name="role" value="super_admin" class="form-check-input me-1 role-radio"
                                           {{ $selectedRole === 'super_admin' ? 'checked' : '' }}
                                           {{ $isEdit && $user->id === Auth::id() ? 'disabled' : '' }}>
                                    <strong class="text-danger">Super Admin</strong>
                                    <div class="small text-muted mt-1">Full edits (Events, Home, Modal, Posts, Hotels, Users) & all reports.</div>
                                </label>
                            </div>
                            <div class="col-md-3">
                                <label class="border rounded p-3 d-block h-100 bg-light" style="cursor: pointer;">
                                    <input type="radio" name="role" value="dept_user" class="form-check-input me-1 role-radio"
                                           {{ $selectedRole === 'dept_user' ? 'checked' : '' }}
                                           {{ $isEdit && $user->id === Auth::id() ? 'disabled' : '' }}>
                                    <strong class="text-success">Department User</strong>
                                    <div class="small text-muted mt-1">Current event registrations, edits & calling for assigned unit(s).</div>
                                </label>
                            </div>
                            <div class="col-md-3">
                                <label class="border rounded p-3 d-block h-100 bg-light" style="cursor: pointer;">
                                    <input type="radio" name="role" value="office_staff" class="form-check-input me-1 role-radio"
                                           {{ $selectedRole === 'office_staff' ? 'checked' : '' }}
                                           {{ $isEdit && $user->id === Auth::id() ? 'disabled' : '' }}>
                                    <strong class="text-primary">Office Calling Staff</strong>
                                    <div class="small text-muted mt-1">Dedicated Office Calling Desk with auto-filled name + call logs.</div>
                                </label>
                            </div>
                            <div class="col-md-3">
                                <label class="border rounded p-3 d-block h-100 bg-light" style="cursor: pointer;">
                                    <input type="radio" name="role" value="report_viewer" class="form-check-input me-1 role-radio"
                                           {{ $selectedRole === 'report_viewer' ? 'checked' : '' }}
                                           {{ $isEdit && $user->id === Auth::id() ? 'disabled' : '' }}>
                                    <strong class="text-info-emphasis">Reg. & Calling Viewer</strong>
                                    <div class="small text-muted mt-1">View-only access to Current Event Registrations & Staff Calling Report.</div>
                                </label>
                            </div>
                        </div>
                        @if($isEdit && $user->id === Auth::id())
                            <input type="hidden" name="role" value="super_admin">
                        @endif
                    </div>

                    <div class="col-12" id="departmentsSection">
                        <div class="p-3 rounded border bg-light">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                <label class="form-label fw-semibold mb-0">Unit / Department Access (इकाई अनुमति) <span class="text-danger">*</span></label>
                                <div class="d-flex gap-1 flex-wrap">
                                    <button type="button" class="btn btn-xs btn-outline-secondary btn-sm py-0 px-2 dept-preset" data-depts='["SHRI SANGH"]'>श्री संघ Only</button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary btn-sm py-0 px-2 dept-preset" data-depts='["MAHILA SAMITI"]'>महिला समिति Only</button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary btn-sm py-0 px-2 dept-preset" data-depts='["YUVA SANGH"]'>युवा संघ Only</button>
                                    <button type="button" class="btn btn-xs btn-outline-primary btn-sm py-0 px-2 dept-preset" data-depts='["SHRI SANGH","MAHILA SAMITI","YUVA SANGH"]'>तीनों (All 3)</button>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-4 mt-2">
                                @foreach($departments as $deptKey => $deptLabel)
                                    <div class="form-check">
                                        <input class="form-check-input dept-checkbox" type="checkbox"
                                               name="allowed_departments[]"
                                               value="{{ $deptKey }}"
                                               id="dept_{{ $deptKey }}"
                                               {{ in_array($deptKey, $selectedDepts, true) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold" for="dept_{{ $deptKey }}">{{ $deptLabel }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                   {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}
                                   {{ $isEdit && $user->id === Auth::id() ? 'disabled' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_active">Account Active (Allow Login)</label>
                        </div>
                        @if($isEdit && $user->id === Auth::id())
                            <input type="hidden" name="is_active" value="1">
                        @endif
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                        <i class="bi bi-save me-1"></i>{{ $isEdit ? 'Update User Account' : 'Create User Account' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const roleRadios = document.querySelectorAll('.role-radio');
    const deptSection = document.getElementById('departmentsSection');
    const deptCheckboxes = document.querySelectorAll('.dept-checkbox');

    function syncRoleUI() {
        const checked = document.querySelector('.role-radio:checked');
        const isSuper = checked && checked.value === 'super_admin';
        deptSection.style.opacity = isSuper ? '0.6' : '1';
        if (isSuper) {
            deptCheckboxes.forEach(cb => cb.checked = true);
        }
    }

    roleRadios.forEach(r => r.addEventListener('change', syncRoleUI));
    syncRoleUI();

    document.querySelectorAll('.dept-preset').forEach(btn => {
        btn.addEventListener('click', function () {
            const list = JSON.parse(this.getAttribute('data-depts'));
            deptCheckboxes.forEach(cb => {
                cb.checked = list.includes(cb.value);
            });
        });
    });
});
</script>
@endsection
