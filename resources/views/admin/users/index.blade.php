@extends('admin.layout')
@section('page_title', 'User Accounts')

@section('content')
<div class="container-fluid px-0">
    <div class="md-page-header">
        <div>
            <h2 class="md-page-title">User Accounts & Role Permissions</h2>
            <p class="md-page-subtitle">Manage Super Admin, unit-scoped Department Users, and Office Calling Staff accounts.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i> Create User Account
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="px-3 py-3">ID</th>
                            <th class="px-3 py-3">Name</th>
                            <th class="px-3 py-3">Email</th>
                            <th class="px-3 py-3">Role</th>
                            <th class="px-3 py-3">Allowed Units (इकाई)</th>
                            <th class="px-3 py-3 text-center">Status</th>
                            <th class="px-3 py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                            <tr>
                                <td class="px-3 py-3"><span class="badge bg-light text-dark">#{{ $u->id }}</span></td>
                                <td class="px-3 py-3 fw-semibold">
                                    {{ $u->name }}
                                    @if($u->id === Auth::id())
                                        <span class="badge bg-info text-dark ms-1">You</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3">{{ $u->email }}</td>
                                <td class="px-3 py-3">
                                    @if($u->isSuperAdmin())
                                        <span class="badge bg-danger">Super Admin (Full Edits)</span>
                                    @elseif($u->isOfficeStaff())
                                        <span class="badge bg-primary">Office Calling Staff</span>
                                    @elseif($u->isReportViewer())
                                        <span class="badge bg-info text-dark">Registrations & Calling Viewer</span>
                                    @else
                                        <span class="badge bg-success">Department User</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3">
                                    @if($u->hasAllDepartments())
                                        <span class="badge bg-dark">तीनों (All 3 Units)</span>
                                    @else
                                        @foreach($u->getAllowedDepartments() as $dept)
                                            <span class="badge bg-secondary me-1">{{ \App\Models\User::ALL_DEPARTMENTS[$dept] ?? $dept }}</span>
                                        @endforeach
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-center">
                                    @if($u->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil-square me-1"></i>Edit
                                        </a>
                                        @if($u->id !== Auth::id())
                                            <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Delete user {{ $u->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
