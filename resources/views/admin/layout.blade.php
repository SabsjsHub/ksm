<!DOCTYPE html>
<html lang="hi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Admin Console') | SABSJS आवास-निवास</title>

  <!-- Fonts: Inter + Noto Sans Devanagari -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    :root {
      --sidebar-w: 264px;
      --header-h: 64px;
      --footer-h: 48px;

      /* Enterprise Material Design 3 Tokens */
      --md-primary: #1a73e8;
      --md-primary-hover: #1557b0;
      --md-primary-soft: #e8f0fe;
      --md-primary-border: #d2e3fc;

      --md-surface: #ffffff;
      --md-surface-subtle: #f8fafc;
      --md-canvas: #f4f6f9;
      --md-border: #e2e8f0;
      --md-border-strong: #cbd5e1;

      --md-text: #0f172a;
      --md-text-secondary: #475569;
      --md-text-muted: #64748b;

      --md-success: #137333;
      --md-success-soft: #e6f4ea;
      --md-warning: #b06000;
      --md-warning-soft: #fef7e0;
      --md-danger: #c5221f;
      --md-danger-soft: #fce8e6;
      --md-info: #0284c7;
      --md-info-soft: #e0f2fe;

      --md-shadow-1: 0 1px 2px rgba(15, 23, 42, 0.05), 0 1px 3px rgba(15, 23, 42, 0.04);
      --md-shadow-2: 0 4px 12px rgba(15, 23, 42, 0.08), 0 1px 3px rgba(15, 23, 42, 0.05);
      --md-radius: 12px;
      --md-radius-sm: 8px;
    }

    * { box-sizing: border-box; }

    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
      font-family: 'Inter', 'Noto Sans Devanagari', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background: var(--md-canvas);
      color: var(--md-text);
      font-size: 14px;
      -webkit-font-smoothing: antialiased;
    }

    .tabular-nums { font-variant-numeric: tabular-nums; }

    /* ============ NAVIGATION DRAWER (SIDEBAR) ============ */
    .sidebar {
      position: fixed;
      left: 0; top: 0; bottom: 0;
      width: var(--sidebar-w);
      background: var(--md-surface);
      border-right: 1px solid var(--md-border);
      color: var(--md-text);
      display: flex;
      flex-direction: column;
      transition: transform .25s cubic-bezier(0.4, 0, 0.2, 1);
      z-index: 1200;
    }

    .sidebar.closed {
      transform: translateX(-100%);
    }

    .brand-compact {
      height: var(--header-h);
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 0 18px;
      border-bottom: 1px solid var(--md-border);
      flex-shrink: 0;
    }

    .brand-compact img {
      width: 36px;
      height: 36px;
      border-radius: 8px;
      object-fit: contain;
      border: 1px solid var(--md-border);
      background: #fff;
      padding: 2px;
    }

    .brand-compact .title {
      font-weight: 700;
      font-size: 14px;
      color: var(--md-text);
      line-height: 1.2;
    }

    .brand-compact .sub {
      font-size: 11px;
      color: var(--md-text-muted);
      font-weight: 500;
    }

    .sidebar-body {
      flex: 1;
      overflow-y: auto;
      overflow-x: hidden;
      padding: 14px 12px 24px;
    }

    .sidebar-body::-webkit-scrollbar { width: 6px; }
    .sidebar-body::-webkit-scrollbar-track { background: transparent; }
    .sidebar-body::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 6px; }

    .menu-section {
      margin-top: 16px;
    }
    .menu-section:first-child { margin-top: 0; }

    .menu-label {
      font-size: 11px;
      font-weight: 700;
      color: var(--md-text-muted);
      text-transform: uppercase;
      letter-spacing: 0.06em;
      padding: 0 12px 6px;
    }

    .menu .menu-item {
      display: flex;
      align-items: center;
      gap: 11px;
      padding: 9px 12px;
      border-radius: var(--md-radius-sm);
      color: var(--md-text-secondary);
      text-decoration: none;
      font-weight: 500;
      font-size: 13.5px;
      margin-bottom: 2px;
      border: none;
      background: transparent;
      width: 100%;
      text-align: left;
      transition: background-color 0.15s ease, color 0.15s ease;
    }

    .menu .menu-item i {
      width: 20px;
      text-align: center;
      font-size: 16px;
      color: var(--md-text-muted);
      transition: color 0.15s ease;
    }

    .menu .menu-item:hover {
      background: var(--md-surface-subtle);
      color: var(--md-text);
    }

    .menu .menu-item:hover i {
      color: var(--md-text);
    }

    .menu .menu-item.active {
      background: var(--md-primary-soft);
      color: var(--md-primary);
      font-weight: 600;
    }

    .menu .menu-item.active i {
      color: var(--md-primary);
    }

    .submenu {
      padding-left: 32px;
      margin: 2px 0 6px;
    }

    .submenu a {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 7px 10px;
      color: var(--md-text-secondary);
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      border-radius: 6px;
      margin-bottom: 2px;
      transition: background-color 0.15s ease, color 0.15s ease;
    }

    .submenu a:hover {
      background: var(--md-surface-subtle);
      color: var(--md-primary);
    }

    .sidebar-user-card {
      padding: 12px 14px;
      border-top: 1px solid var(--md-border);
      background: var(--md-surface-subtle);
      display: flex;
      align-items: center;
      gap: 10px;
      flex-shrink: 0;
    }

    .user-avatar-sm {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: var(--md-primary-soft);
      color: var(--md-primary);
      font-weight: 700;
      font-size: 13px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    /* ============ MAIN SHELL & TOPBAR ============ */
    .main {
      margin-left: var(--sidebar-w);
      transition: margin-left .25s cubic-bezier(0.4, 0, 0.2, 1);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .main.full { margin-left: 0; }

    .topbar {
      height: var(--header-h);
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 0 24px;
      background: var(--md-surface);
      border-bottom: 1px solid var(--md-border);
      position: sticky;
      top: 0;
      z-index: 1100;
    }

    .toggle-btn {
      width: 38px;
      height: 38px;
      border-radius: 8px;
      border: 1px solid var(--md-border);
      background: var(--md-surface);
      color: var(--md-text-secondary);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 18px;
      transition: all 0.15s ease;
    }

    .toggle-btn:hover {
      background: var(--md-surface-subtle);
      color: var(--md-text);
      border-color: var(--md-border-strong);
    }

    .page-heading {
      font-size: 16px;
      font-weight: 600;
      color: var(--md-text);
      margin: 0;
      letter-spacing: -0.01em;
    }

    .topbar-event-pill {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 5px 12px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 600;
      background: var(--md-surface-subtle);
      border: 1px solid var(--md-border);
      color: var(--md-text-secondary);
    }

    .status-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      display: inline-block;
    }
    .status-dot.open { background: #16a34a; box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.18); }
    .status-dot.closed { background: #dc2626; box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.18); }

    .header-nav {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .header-nav-item {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 7px 12px;
      border-radius: 8px;
      background: transparent;
      color: var(--md-text-secondary);
      text-decoration: none;
      font-weight: 500;
      font-size: 13px;
      border: 1px solid transparent;
      cursor: pointer;
      transition: all 0.15s ease;
      white-space: nowrap;
    }

    .header-nav-item:hover {
      background: var(--md-surface-subtle);
      color: var(--md-text);
    }

    .header-nav-item.active {
      background: var(--md-primary-soft);
      color: var(--md-primary);
      font-weight: 600;
    }

    .logout-btn {
      color: var(--md-danger) !important;
      border-color: #fecaca !important;
      background: #fef2f2 !important;
    }
    .logout-btn:hover {
      background: #fee2e2 !important;
    }

    /* ============ CONTENT & FOOTER ============ */
    .content-wrap {
      padding: 24px 28px;
      flex: 1;
      background: var(--md-canvas);
      min-height: calc(100vh - var(--header-h) - var(--footer-h));
    }

    .site-footer {
      height: var(--footer-h);
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--md-surface);
      border-top: 1px solid var(--md-border);
      color: var(--md-text-muted);
      font-size: 12.5px;
      gap: 10px;
    }

    /* ============ GLOBAL ENTERPRISE MATERIAL DATA UI OVERRIDES ============ */
    .content-wrap .card {
      background: var(--md-surface);
      border: 1px solid var(--md-border) !important;
      border-radius: var(--md-radius) !important;
      box-shadow: var(--md-shadow-1) !important;
    }

    .content-wrap .card-header {
      background: var(--md-surface) !important;
      color: var(--md-text) !important;
      border-bottom: 1px solid var(--md-border) !important;
      font-weight: 600;
      padding: 14px 20px;
    }

    /* Normalize legacy inline dark/gradient card headers cleanly */
    .content-wrap .card-header.text-white {
      background: var(--md-surface-subtle) !important;
      color: var(--md-text) !important;
    }
    .content-wrap .card-header.text-white * {
      color: var(--md-text);
    }
    .content-wrap .card-header.text-white .btn-warning {
      color: #0f172a !important;
    }

    .content-wrap .table {
      font-size: 13.5px;
      margin-bottom: 0;
    }

    .content-wrap .table thead th,
    .content-wrap .table thead.text-white th {
      background: var(--md-surface-subtle) !important;
      color: var(--md-text-secondary) !important;
      font-size: 11.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      border-bottom: 1px solid var(--md-border) !important;
      border-top: none !important;
      padding-top: 12px;
      padding-bottom: 12px;
      white-space: nowrap;
    }

    .content-wrap .table tbody td {
      border-color: #f1f5f9 !important;
      padding-top: 12px;
      padding-bottom: 12px;
      vertical-align: middle;
      color: var(--md-text);
    }

    .content-wrap .table-hover tbody tr:hover {
      background-color: #f8fafc !important;
    }

    .content-wrap .form-control,
    .content-wrap .form-select {
      border-color: var(--md-border-strong);
      border-radius: var(--md-radius-sm);
      font-size: 13.5px;
      color: var(--md-text);
    }

    .content-wrap .form-control:focus,
    .content-wrap .form-select:focus {
      border-color: var(--md-primary);
      box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.14);
    }

    .content-wrap .btn {
      border-radius: var(--md-radius-sm);
      font-weight: 500;
      font-size: 13.5px;
      transition: all 0.15s ease;
    }

    .content-wrap .btn-primary,
    .content-wrap .btn-gradient-primary {
      background: var(--md-primary) !important;
      border-color: var(--md-primary) !important;
      color: #fff !important;
    }

    .content-wrap .btn-primary:hover,
    .content-wrap .btn-gradient-primary:hover {
      background: var(--md-primary-hover) !important;
      border-color: var(--md-primary-hover) !important;
    }

    .content-wrap .btn-gradient-success {
      background: #137333 !important;
      border-color: #137333 !important;
      color: #fff !important;
    }

    .content-wrap .btn-gradient-info {
      background: #0284c7 !important;
      border-color: #0284c7 !important;
      color: #fff !important;
    }

    .md-page-header {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      margin-bottom: 20px;
    }

    .md-page-title {
      font-size: 20px;
      font-weight: 700;
      color: var(--md-text);
      margin: 0 0 2px 0;
      letter-spacing: -0.02em;
    }

    .md-page-subtitle {
      font-size: 13px;
      color: var(--md-text-muted);
      margin: 0;
    }

    .md-kpi-card {
      background: var(--md-surface);
      border: 1px solid var(--md-border);
      border-radius: var(--md-radius);
      padding: 18px 20px;
      box-shadow: var(--md-shadow-1);
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
      height: 100%;
    }

    .md-kpi-card:hover {
      border-color: var(--md-primary-border);
      box-shadow: var(--md-shadow-2);
    }

    .md-kpi-icon {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      flex-shrink: 0;
    }

    .md-chip {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 4px 10px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 600;
      line-height: 1.2;
    }
    .md-chip-primary { background: var(--md-primary-soft); color: var(--md-primary); }
    .md-chip-success { background: var(--md-success-soft); color: var(--md-success); }
    .md-chip-warning { background: var(--md-warning-soft); color: var(--md-warning); }
    .md-chip-danger  { background: var(--md-danger-soft); color: var(--md-danger); }
    .md-chip-neutral { background: #f1f5f9; color: #475569; }

    .modal { z-index: 9999 !important; }
    .modal-backdrop { z-index: 9998 !important; }
    .modal-content {
      border: 1px solid var(--md-border) !important;
      border-radius: 14px !important;
      box-shadow: 0 20px 40px rgba(15, 23, 42, 0.16) !important;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 991.98px) {
      .main { margin-left: 0; }
      .content-wrap { padding: 18px 16px; }
      .topbar { padding: 0 14px; }
    }

    @media (max-width: 575.98px) {
      .topbar-event-pill { display: none; }
    }
  </style>
  @stack('styles')
</head>
<body>
@php
  $authUser = Auth::user();
  $navActiveEvent = \App\Models\Event::getActiveEvent();
  $navRegOpen = (\Illuminate\Support\Facades\Storage::disk('local')->get('registration_status.txt') ?? 'open') === 'open'
      && ($navActiveEvent ? $navActiveEvent->is_registration_open : true);
@endphp

  <!-- NAVIGATION DRAWER -->
  <aside id="sidebar" class="sidebar" aria-label="Sidebar">
    <div class="brand-compact">
      <img src="{{ asset('images/logo.png') }}" alt="logo">
      <div>
        <div class="title">SABSJS आवास-निवास</div>
        <div class="sub">Enterprise Console</div>
      </div>
    </div>

    <div class="sidebar-body">
      <nav class="menu">
        <div class="menu-section">
          <div class="menu-label">Overview</div>
          <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
          </a>
        </div>

        <div class="menu-section">
          <div class="menu-label">Operations & Data</div>
          @if(!$authUser?->isReportViewer())
            <a href="{{ route('admin.calling.index') }}" class="menu-item {{ request()->routeIs('admin.calling.index') ? 'active' : '' }}">
              <i class="bi bi-headset"></i>
              <span>Office Calling Desk</span>
            </a>
          @endif
          <a href="{{ url('/formsreport') }}" class="menu-item {{ request()->routeIs('forms.index', 'admin.forms') ? 'active' : '' }}">
            <i class="bi bi-table"></i>
            <span>Registrations Data</span>
          </a>
          @if($authUser?->canViewCallingReport())
            <a href="{{ route('admin.calling.report') }}" class="menu-item {{ request()->routeIs('admin.calling.report') ? 'active' : '' }}">
              <i class="bi bi-bar-chart-line-fill"></i>
              <span>Staff Calling Report</span>
            </a>
          @endif
        </div>

        @if($authUser?->isSuperAdmin())
          <div class="menu-section">
            <div class="menu-label">Super Admin Controls</div>
            <a href="{{ route('admin.events.index') }}" class="menu-item {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
              <i class="bi bi-calendar2-event-fill"></i>
              <span>Events, Home & Modal</span>
            </a>
            <a href="{{ route('admin.posts.index') }}" class="menu-item {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
              <i class="bi bi-award-fill"></i>
              <span>Manage Posts (पद)</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
              <i class="bi bi-people-fill"></i>
              <span>User Accounts</span>
            </a>
          </div>
        @endif

        @if($authUser?->isSuperAdmin())
          <div class="menu-section">
            <div class="menu-label">Accommodation & Reports</div>
            <button class="menu-item d-flex justify-content-between align-items-center"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuHotels"
                    aria-expanded="{{ request()->is('hotels*') ? 'true' : 'false' }}"
                    aria-controls="menuHotels">
              <span class="d-flex align-items-center gap-2"><i class="bi bi-building"></i> Manage Hotels</span>
              <i class="bi bi-chevron-down small"></i>
            </button>
            <div id="menuHotels" class="submenu collapse {{ request()->is('hotels*') ? 'show' : '' }}">
              <a href="{{ url('/hotels/create') }}"><i class="bi bi-plus-circle"></i> Add Hotel</a>
              <a href="{{ url('/hotels') }}"><i class="bi bi-eye"></i> View Hotels</a>
            </div>

            <button class="menu-item d-flex justify-content-between align-items-center"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuReports"
                    aria-expanded="{{ request()->is('admin/feedback*', 'select-hotel*', 'admin/room*') ? 'true' : 'false' }}"
                    aria-controls="menuReports">
              <span class="d-flex align-items-center gap-2"><i class="bi bi-folder2-open"></i> All Reports</span>
              <i class="bi bi-chevron-down small"></i>
            </button>
            <div id="menuReports" class="submenu collapse {{ request()->is('admin/feedback*', 'select-hotel*', 'admin/room*') ? 'show' : '' }}">
              <a href="{{ route('admin.feedback.index') }}"><i class="bi bi-chat-dots"></i> फीडबैक</a>
              <a href="{{ route('select.hotel') }}"><i class="bi bi-info-circle"></i> होटल जानकारी</a>
              <a href="{{ route('rooms.export.all') }}"><i class="bi bi-file-earmark-excel"></i> डाउनलोड एक्सेल</a>
              <a href="{{ url('/admin/room-features-page') }}"><i class="bi bi-door-closed"></i> कमरे की सुविधाएं</a>
              <a href="{{ route('admin.room.report') }}"><i class="bi bi-clipboard-check"></i> रूम रिपोर्ट</a>
            </div>
          </div>
        @endif
      </nav>
    </div>

    <div class="sidebar-user-card">
      <div class="user-avatar-sm">
        {{ strtoupper(substr($authUser?->name ?? 'A', 0, 1)) }}
      </div>
      <div class="flex-grow-1 overflow-hidden">
        <div class="fw-semibold text-truncate" style="font-size: 13px;">{{ $authUser?->name ?? 'Admin' }}</div>
        <div class="text-muted text-truncate" style="font-size: 11px;">{{ $authUser?->roleLabel() ?? 'Admin' }}</div>
      </div>
      <form method="POST" action="{{ route('logout') }}" class="m-0">
        @csrf
        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" title="Logout">
          <i class="bi bi-box-arrow-right"></i>
        </button>
      </form>
    </div>
  </aside>

  <!-- MAIN -->
  <div id="main" class="main">

    <!-- TOP APP BAR -->
    <header class="topbar">
      <button id="toggleBtn" class="toggle-btn" title="Toggle navigation">
        <i id="toggleIcon" class="bi bi-list"></i>
      </button>

      <h1 class="page-heading text-truncate">@yield('page_title', 'SABSJS Admin Console')</h1>

      @if($navActiveEvent)
        <span class="topbar-event-pill d-none d-md-inline-flex">
          <span class="status-dot {{ $navRegOpen ? 'open' : 'closed' }}"></span>
          <span class="text-truncate" style="max-width: 240px;">{{ $navActiveEvent->title }}</span>
        </span>
      @endif

      <nav class="header-nav ms-auto d-none d-xl-flex align-items-center">
        <a href="{{ route('admin.dashboard') }}" class="header-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
          <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
        </a>
        @if(!$authUser?->isReportViewer())
          <a href="{{ route('admin.calling.index') }}" class="header-nav-item {{ request()->routeIs('admin.calling.index') ? 'active' : '' }}">
            <i class="bi bi-headset"></i><span>Calling</span>
          </a>
        @endif
        <a href="{{ url('/formsreport') }}" class="header-nav-item {{ request()->routeIs('forms.index', 'admin.forms') ? 'active' : '' }}">
          <i class="bi bi-table"></i><span>Data</span>
        </a>
        @if($authUser?->canViewCallingReport())
          <a href="{{ route('admin.calling.report') }}" class="header-nav-item {{ request()->routeIs('admin.calling.report') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i><span>Call Report</span>
          </a>
        @endif
        @if($authUser?->isSuperAdmin())
          <a href="{{ route('admin.events.index') }}" class="header-nav-item {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
            <i class="bi bi-calendar2-event"></i><span>Events</span>
          </a>
          <a href="{{ route('admin.posts.index') }}" class="header-nav-item {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
            <i class="bi bi-award"></i><span>Posts</span>
          </a>
          <a href="{{ route('admin.users.index') }}" class="header-nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i><span>Users</span>
          </a>
        @endif
        <form method="POST" action="{{ route('logout') }}" class="d-inline ms-1">
          @csrf
          <button type="submit" class="header-nav-item logout-btn">
            <i class="bi bi-box-arrow-right"></i><span>Logout</span>
          </button>
        </form>
      </nav>
    </header>

    <!-- CONTENT -->
    <div class="content-wrap">
      @yield('content')
    </div>

    <!-- FOOTER -->
    <footer class="site-footer">
      <span>&copy; {{ date('Y') }} श्री अखिल भारतवर्षीय साधुमार्गी जैन संघ — IT Department</span>
      <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-bs-toggle="modal" data-bs-target="#infoModal">
        <i class="bi bi-info-circle"></i>
      </button>
    </footer>

    <!-- Contact Info Modal -->
    <div class="modal fade" id="infoModal" tabindex="-1" aria-labelledby="infoModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title fw-bold" id="infoModalLabel"><i class="bi bi-person-circle me-2 text-primary"></i>Contact Information</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p class="mb-2"><strong>Department:</strong> IT Department</p>
            <p class="mb-0"><strong>Mobile:</strong> +91 9636501008</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (function () {
      const sidebar = document.getElementById('sidebar');
      const main = document.getElementById('main');
      const toggleBtn = document.getElementById('toggleBtn');

      function applyResponsiveDrawer() {
        if (window.innerWidth < 992) {
          sidebar.classList.add('closed');
          main.classList.add('full');
        } else {
          sidebar.classList.remove('closed');
          main.classList.remove('full');
        }
      }

      toggleBtn?.addEventListener('click', () => {
        sidebar.classList.toggle('closed');
        main.classList.toggle('full');
      });

      applyResponsiveDrawer();
      window.addEventListener('resize', applyResponsiveDrawer);
    })();
  </script>
  @stack('scripts')
</body>
</html>
