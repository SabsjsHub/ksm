@extends('admin.layout')
@section('page_title', 'Events, Home & Modal')

@section('content')
<div class="container-fluid px-0">
    <div class="md-page-header">
        <div>
            <h2 class="md-page-title">Events & Modal Management</h2>
            <p class="md-page-subtitle">Manage date-specific events, home hero banners, and popup modal schedules while preserving historical registrations.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('forms.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-table me-1"></i> All Registrations ({{ $totalRegistrations }})
            </a>
            <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Create New Event
            </a>
        </div>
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

    <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center gap-2 mb-3">
        <i class="bi bi-info-circle-fill fs-5"></i>
        <div>
            <strong>Single Active Registration Rule:</strong> At a time, only <strong>one</strong> event's registration can remain open. Opening registration for another event automatically closes the previous one and sets the new one active.
        </div>
    </div>

    @if($legacyCount > 0)
        <div class="alert alert-info border-0 shadow-sm d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
            <div>
                <i class="bi bi-archive-fill me-2"></i>
                <strong>Old / Legacy Registrations Preserved:</strong>
                There {{ $legacyCount === 1 ? 'is' : 'are' }} <strong>{{ $legacyCount }}</strong> registration(s) from before event tracking was added. All old records remain safely stored.
            </div>
            <a href="{{ route('forms.index', ['event_id' => 'legacy']) }}" class="btn btn-sm btn-info text-white fw-semibold">
                <i class="bi bi-eye me-1"></i> View Legacy Data
            </a>
        </div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="px-3 py-3">Event</th>
                            <th class="px-3 py-3">Location & Dates</th>
                            <th class="px-3 py-3">Form Allowed Dates</th>
                            <th class="px-3 py-3 text-center">Registrations</th>
                            <th class="px-3 py-3 text-center">Status</th>
                            <th class="px-3 py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $event)
                            <tr class="{{ $event->is_active ? 'table-success bg-opacity-25' : '' }}">
                                <td class="px-3 py-3">
                                    <div class="fw-bold text-dark">{{ $event->title }}</div>
                                    @if($event->subtitle)
                                        <small class="text-muted d-block">{{ $event->subtitle }}</small>
                                    @endif
                                    @if($event->modal_title)
                                        <small class="text-primary d-block mt-1">
                                            <i class="bi bi-window me-1"></i>Modal: {{ Str::limit($event->modal_title, 45) }}
                                        </small>
                                    @endif
                                </td>
                                <td class="px-3 py-3">
                                    <div class="small fw-semibold">
                                        <i class="bi bi-geo-alt text-danger me-1"></i>{{ $event->location ?: 'N/A' }}
                                    </div>
                                    <div class="small text-muted">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        {{ $event->display_date ?: ($event->start_date->format('d M Y') . ' - ' . $event->end_date->format('d M Y')) }}
                                    </div>
                                    <small class="text-muted">
                                        ({{ $event->start_date->format('d/m/Y') }} - {{ $event->end_date->format('d/m/Y') }})
                                    </small>
                                </td>
                                <td class="px-3 py-3">
                                    <span class="badge bg-light text-dark border">
                                        {{ $event->reg_min_date->format('d M Y') }} → {{ $event->reg_max_date->format('d M Y') }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <a href="{{ route('forms.index', ['event_id' => $event->id]) }}" class="badge bg-primary text-decoration-none fs-6 px-3 py-2">
                                        {{ $event->forms_count }}
                                    </a>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <div class="d-flex flex-column gap-1 align-items-center">
                                        @if($event->is_active)
                                            <span class="badge bg-success">
                                                <i class="bi bi-broadcast me-1"></i>Active Event
                                            </span>
                                        @else
                                            <form action="{{ route('admin.events.activate', $event->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-xs btn-outline-success btn-sm py-0 px-2" title="Make this the live event on Home & /form">
                                                    Set Active
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('admin.events.toggle-registration', $event->id) }}" method="POST"
                                              @if(!$event->is_registration_open)
                                                  onsubmit="return confirm('Opening registration for this event will automatically close any other open registration and set this event as Active. Continue?')"
                                              @endif>
                                            @csrf
                                            <button type="submit" class="btn btn-sm py-0 px-2 {{ $event->is_registration_open ? 'btn-success' : 'btn-outline-danger' }}">
                                                {{ $event->is_registration_open ? 'Reg: Open (Live)' : 'Reg: Closed' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td class="px-3 py-3 text-center">
                                    <div class="d-flex gap-2 justify-content-center flex-wrap">
                                        <a href="{{ route('admin.events.edit', $event->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Event & Modal Details">
                                            <i class="bi bi-pencil-square me-1"></i>Edit & Modal
                                        </a>
                                        <a href="{{ route('forms.index', ['event_id' => $event->id]) }}" class="btn btn-sm btn-outline-info" title="View Registrations">
                                            <i class="bi bi-people"></i>
                                        </a>
                                        <a href="{{ route('form', ['event_id' => $event->id]) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Open Registration Form">
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                        @if($event->forms_count === 0)
                                            <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Delete this event?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Event">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Protected: has existing registrations">
                                                <i class="bi bi-shield-lock"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    No events created yet. Click <strong>Create New Event</strong> to add your first event.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
