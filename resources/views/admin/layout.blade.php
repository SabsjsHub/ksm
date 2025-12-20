<!DOCTYPE html>
<html lang="hi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    :root{
      --sidebar-w: 280px;
      --header-h: 70px;
      --footer-h: 52px;
      
      /* Vibrant Gradients */
      --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --gradient-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      --gradient-success: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
      --gradient-dark: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
      --gradient-sunset: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
      --gradient-ocean: linear-gradient(135deg, #2e3192 0%, #1bffff 100%);
      --gradient-purple: linear-gradient(135deg, #a855f7 0%, #6366f1 100%);
      
      --muted-bg: #f8f9fc;
      --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
      --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.12);
      --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.15);
    }
    
    *{box-sizing:border-box; margin:0; padding:0;}
    
    html,body{
      height:100%;
      font-family: 'Inter', 'Segoe UI', Roboto, Arial, sans-serif;
      background: var(--muted-bg);
      color:#1e293b;
    }

    /* ============ SIDEBAR ============ */
    .sidebar {
      position: fixed;
      left: 0; top: 0; bottom: 0;
      width: var(--sidebar-w);
      background: var(--gradient-dark);
      color: #ffffff;
      padding: 24px 16px;
      transition: transform .35s cubic-bezier(0.4, 0, 0.2, 1), width .35s cubic-bezier(0.4, 0, 0.2, 1);
      z-index: 1200;
      overflow: hidden;
      box-shadow: 4px 0 24px rgba(30, 60, 114, 0.3);
    }
    
    .sidebar.closed { 
      transform: translateX(-100%); 
    }

    .sidebar-body {
      height: calc(100vh - 60px);
      overflow-y: auto;
      overflow-x: hidden;
      padding-bottom: 60px;
      padding-right: 8px;
    }

    /* Brand Section */
    .brand-compact { 
      display:flex;
      align-items:center;
      gap:14px;
      padding: 16px 12px;
      margin-bottom: 20px;
      background: rgba(255, 255, 255, 0.08);
      border-radius: 12px;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .brand-compact img{ 
      width:52px;
      height:52px;
      border-radius:12px;
      object-fit:cover;
      border:2px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
      background: white;
      padding: 4px;
    }
    
    .brand-compact .title { 
      font-weight:700; 
      font-size:15px; 
      color:#ffffff; 
      letter-spacing:0.3px;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }
    
    .brand-compact .sub { 
      font-size:12px; 
      color:rgba(255, 255, 255, 0.75);
      font-weight: 500;
    }

    /* Menu Sections */
    .sidebar .menu { margin-top:8px; }
    
    .menu-section { 
      margin-top:16px; 
      padding-top:8px;
    }
    
    .menu-section:first-child {
      margin-top: 0;
      padding-top: 0;
    }
    
    .menu-section > div:first-child {
      font-size:11px;
      color:rgba(255, 255, 255, 0.5);
      font-weight:700;
      margin-bottom:10px;
      padding: 0 12px;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    
    /* Menu Items */
    .menu .menu-item {
      display:flex;
      align-items:center;
      gap:12px;
      padding:12px 14px;
      border-radius:10px;
      color:rgba(255, 255, 255, 0.9);
      text-decoration:none;
      font-weight:600;
      font-size:14px;
      margin-bottom:6px;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
    }
    
    .menu .menu-item::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 3px;
      background: var(--gradient-sunset);
      transform: scaleY(0);
      transition: transform 0.3s ease;
    }
    
    .menu .menu-item:hover { 
      background: rgba(255, 255, 255, 0.12);
      color:#fff;
      transform: translateX(4px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    
    .menu .menu-item:hover::before {
      transform: scaleY(1);
    }
    
    .menu .menu-item.active {
      background: rgba(255, 255, 255, 0.15);
      color: #ffffff;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
    
    .menu .menu-item.active::before {
      transform: scaleY(1);
    }
    
    .menu .menu-item i{ 
      width:24px; 
      text-align:center; 
      font-size:18px;
      color: rgba(255, 255, 255, 0.95);
    }

    /* Submenu */
    .submenu {
      padding-left: 48px;
      margin-top: 4px;
      margin-bottom: 8px;
    }

    .submenu a { 
      display:flex;
      align-items: center;
      padding:10px 12px;
      color:rgba(255, 255, 255, 0.8);
      text-decoration:none;
      font-weight:500;
      font-size:13px;
      border-radius: 8px;
      margin-bottom: 4px;
      transition: all 0.3s ease;
    }
    
    .submenu a:hover { 
      color:#fff;
      background: rgba(255, 255, 255, 0.08);
      transform: translateX(4px);
    }
    
    .submenu a i {
      margin-right: 8px;
      font-size: 14px;
    }

    /* Sidebar Scrollbar */
    .sidebar-body::-webkit-scrollbar { width:8px; }
    .sidebar-body::-webkit-scrollbar-track { background: transparent; }
    .sidebar-body::-webkit-scrollbar-thumb { 
      background: rgba(255, 255, 255, 0.15);
      border-radius:10px;
      border: 2px solid transparent;
      background-clip: padding-box;
    }
    .sidebar-body::-webkit-scrollbar-thumb:hover { 
      background: rgba(255, 255, 255, 0.25);
      background-clip: padding-box;
    }

    /* ============ MAIN ============ */
    .main {
      margin-left: var(--sidebar-w);
      transition: margin-left .35s cubic-bezier(0.4, 0, 0.2, 1);
      min-height:100vh;
      display:flex;
      flex-direction:column;
    }
    
    .main.full { margin-left: 0; }

    /* ============ TOPBAR ============ */
    .topbar {
      height: var(--header-h);
      display:flex;
      align-items:center;
      gap:16px;
      padding: 0 28px;
      background: var(--gradient-primary);
      box-shadow: 0 4px 20px rgba(102, 126, 234, 0.25);
      position: sticky;
      top: 0;
      z-index: 1100;
    }
    
    .toggle-wrap { 
      display:flex;
      align-items:center;
      gap:14px;
    }
    
    .toggle-btn {
      width:44px;
      height:44px;
      border-radius:10px;
      border:none;
      background: rgba(255, 255, 255, 0.2);
      color: white;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      cursor:pointer;
      font-size:20px;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
    }
    
    .toggle-btn:hover {
      background: rgba(255, 255, 255, 0.3);
      transform: scale(1.05);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    
    .page-heading { 
      font-size:22px;
      font-weight:700;
      color:#ffffff;
      margin:0;
      text-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
      letter-spacing: 0.3px;
    }

    /* ============ CONTENT ============ */
    .content-wrap {
      padding:28px 32px;
      flex:1;
      background: var(--muted-bg);
      overflow-y: auto;
      min-height: calc(100vh - var(--header-h) - var(--footer-h));
    }

    /* Content Scrollbar */
    .content-wrap::-webkit-scrollbar { width:10px; }
    .content-wrap::-webkit-scrollbar-track { background: transparent; }
    .content-wrap::-webkit-scrollbar-thumb { 
      background: rgba(30, 41, 59, 0.15);
      border-radius:10px;
      border:2px solid transparent;
      background-clip: padding-box;
    }
    .content-wrap::-webkit-scrollbar-thumb:hover { 
      background: rgba(30, 41, 59, 0.25);
      background-clip: padding-box;
    }

    /* ============ FOOTER ============ */
    .site-footer {
      height: var(--footer-h);
      display:flex;
      align-items:center;
      justify-content:center;
      background: var(--gradient-dark);
      color:#ffffff;
      font-size:13px;
      font-weight:500;
      box-shadow: 0 -4px 20px rgba(30, 60, 114, 0.2);
      gap: 12px;
    }
    
    .site-footer .btn {
      transition: all 0.3s ease;
    }
    
    .site-footer .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(255, 255, 255, 0.2);
    }

    /* ============ HEADER NAVIGATION ============ */
    .header-nav {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .header-nav-item {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 16px;
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.15);
      color: white;
      text-decoration: none;
      font-weight: 600;
      font-size: 14px;
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
      white-space: nowrap;
    }

    .header-nav-item:hover {
      background: rgba(255, 255, 255, 0.25);
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .header-nav-item i {
      font-size: 16px;
    }

    .header-nav .dropdown-toggle::after {
      margin-left: 6px;
    }

    .header-nav .dropdown-menu {
      background: white;
      border: none;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
      border-radius: 10px;
      padding: 8px;
      margin-top: 8px;
      min-width: 200px;
    }

    .header-nav .dropdown-item {
      padding: 10px 14px;
      border-radius: 6px;
      font-size: 14px;
      font-weight: 500;
      transition: all 0.2s ease;
      display: flex;
      align-items: center;
    }

    .header-nav .dropdown-item:hover {
      background: var(--muted-bg);
      color: #667eea;
      transform: translateX(4px);
    }

    .logout-btn {
      background: rgba(239, 68, 68, 0.2) !important;
      border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .logout-btn:hover {
      background: rgba(239, 68, 68, 0.3) !important;
      border-color: rgba(255, 255, 255, 0.5);
    }


    /* ============ RESPONSIVE ============ */
    @media (max-width: 1000px){
      :root { --sidebar-w: 260px; }
    }
    
    @media (max-width: 780px){
      .sidebar { 
        width: 85%;
        box-shadow: 8px 0 32px rgba(30, 60, 114, 0.4);
      }
      .main { margin-left: 0; }
      .content-wrap { 
        padding: 20px 16px;
        min-height: calc(100vh - var(--header-h) - var(--footer-h));
      }
      .topbar {
        padding: 0 16px;
      }
      .page-heading {
        font-size: 18px;
      }
    }
    
    @media (max-width: 480px) {
      .page-heading {
        display: none;
      }
    }
  </style>
</head>
<body>

  <!-- SIDEBAR -->
  <aside id="sidebar" class="sidebar closed" aria-label="Sidebar">
    <div class="brand-compact">
      <img src="{{ asset('images/logo.png') }}" alt="logo">
      <div>
        <div class="title">SABSJS आवास-निवास </div>
        <div class="sub">Admin Dashboard</div>
      </div>
    </div>

    <div class="sidebar-body">
      <nav class="menu">
        <div class="menu-section">
          <a href="{{ route('admin.dashboard') }}" class="menu-item active">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
          </a>
        </div>

        <div class="menu-section">
          <div style="font-size:12px;color:rgba(230,238,248,0.6);font-weight:700;margin-bottom:8px;">REGISTRATION</div>
          <a href="{{ url('/formsreport') }}" class="menu-item">
            <i class="bi bi-person-badge"></i>
            <span>Total Registration</span>
          </a>
        </div>

        <div class="menu-section">
          <div style="font-size:12px;color:rgba(230,238,248,0.6);font-weight:700;margin-bottom:8px;">HOTELS</div>
          <button class="menu-item btn btn-blank w-100 d-flex justify-content-between align-items-center text-start"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#menuHotels"
                  aria-expanded="false"
                  aria-controls="menuHotels">
            <span><i class="bi bi-building"></i> Manage Hotels</span>
            <i class="bi bi-caret-down-fill"></i>
          </button>
          <div id="menuHotels" class="submenu collapse ps-3">
            <a href="{{ url('/hotels/create') }}" class="d-flex align-items-center gap-2">
              <i class="bi bi-plus-square"></i> Add Hotel
            </a>
            <a href="{{ url('/hotels') }}" class="d-flex align-items-center gap-2">
              <i class="bi bi-eye"></i> View Hotel
            </a>
          </div>
        </div>

        <div class="menu-section">
          <div style="font-size:12px;color:rgba(230,238,248,0.6);font-weight:700;margin-bottom:8px;">REPORTS</div>
          <button class="menu-item btn btn-blank w-100 d-flex justify-content-between align-items-center text-start"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#menuReports"
                  aria-expanded="false"
                  aria-controls="menuReports">
            <span><i class="bi bi-folder2-open"></i> All Reports</span>
            <i class="bi bi-caret-down-fill"></i>
          </button>
          <div id="menuReports" class="submenu collapse ps-3">
            <a href="{{ route('admin.feedback.index') }}" class="d-flex align-items-center gap-2">
              <i class="bi bi-chat-dots text-warning"></i> फीडबैक
            </a>
            <a href="{{ route('select.hotel') }}" class="d-flex align-items-center gap-2">
              <i class="bi bi-info-circle text-secondary"></i> होटल जानकारी
            </a>
            <a href="{{ route('rooms.export.all') }}" class="d-flex align-items-center gap-2">
              <i class="bi bi-file-earmark-excel text-success"></i> डाउनलोड एक्सेल
            </a>
            <a href="{{ url('/admin/room-features-page') }}" class="d-flex align-items-center gap-2">
              <i class="bi bi-door-closed text-primary"></i> कमरे की सुविधाएं
            </a>
            <a href="{{ route('admin.room.report') }}" class="d-flex align-items-center gap-2">
              <i class="bi bi-clipboard-check text-success"></i> रूम रिपोर्ट
            </a>
          </div>
        </div>

        <div style="height:14px"></div>

        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="menu-item btn btn-blank w-100 text-start">
            <i class="bi bi-box-arrow-right"></i> Logout
          </button>
        </form>
      </nav>
    </div>
  </aside>

  <!-- MAIN -->
  <div id="main" class="main full">

    <!-- TOPBAR -->
    <header class="topbar">
      <div class="toggle-wrap">
        <button id="toggleBtn" class="toggle-btn" title="Toggle sidebar">
          <i id="toggleIcon" class="bi bi-list"></i>
        </button>
      </div>
      <h3 class="page-heading">Admin Dashboard</h3>
      
      <!-- Header Navigation Menu -->
      <nav class="header-nav ms-auto d-none d-lg-flex align-items-center gap-2">
        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}" class="header-nav-item">
          <i class="bi bi-grid-fill"></i>
          <span>Dashboard</span>
        </a>
        
        <!-- Registration -->
        <a href="{{ url('/formsreport') }}" class="header-nav-item">
          <i class="bi bi-person-badge"></i>
          <span>Registration</span>
        </a>
        
        <!-- Hotels Dropdown -->
        <div class="dropdown">
          <button class="header-nav-item dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-building"></i>
            <span>Hotels</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="{{ url('/hotels/create') }}">
              <i class="bi bi-plus-square me-2"></i>Add Hotel
            </a></li>
            <li><a class="dropdown-item" href="{{ url('/hotels') }}">
              <i class="bi bi-eye me-2"></i>View Hotel
            </a></li>
          </ul>
        </div>
        
        <!-- Reports Dropdown -->
        <div class="dropdown">
          <button class="header-nav-item dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-folder2-open"></i>
            <span>Reports</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="{{ route('admin.feedback.index') }}">
              <i class="bi bi-chat-dots text-warning me-2"></i>फीडबैक
            </a></li>
            <li><a class="dropdown-item" href="{{ route('select.hotel') }}">
              <i class="bi bi-info-circle text-secondary me-2"></i>होटल जानकारी
            </a></li>
            <li><a class="dropdown-item" href="{{ route('rooms.export.all') }}">
              <i class="bi bi-file-earmark-excel text-success me-2"></i>डाउनलोड एक्सेल
            </a></li>
            <li><a class="dropdown-item" href="{{ url('/admin/room-features-page') }}">
              <i class="bi bi-door-closed text-primary me-2"></i>कमरे की सुविधाएं
            </a></li>
            <li><a class="dropdown-item" href="{{ route('admin.room.report') }}">
              <i class="bi bi-clipboard-check text-success me-2"></i>रूम रिपोर्ट
            </a></li>
          </ul>
        </div>
        
        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}" class="d-inline">
          @csrf
          <button type="submit" class="header-nav-item logout-btn">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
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
      &copy; 2025 श्री अखिल भारतवर्षीय साधुमार्गी जैन संघ. केंद्र कार्यालय IT DEPARTMENT 
      <button type="button" class="btn btn-sm btn-outline-dark ms-2" data-bs-toggle="modal" data-bs-target="#infoModal">
        <i class="bi bi-info-circle"></i>
      </button>
    </footer>

    <!-- Modal -->
    <div class="modal fade" id="infoModal" tabindex="-1" aria-labelledby="infoModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow">
          <div class="modal-header bg-dark text-white">
            <h5 class="modal-title" id="infoModalLabel"><i class="bi bi-person-circle"></i> Contact Information</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p><strong>Name:</strong> IT Department</p>
            <p><strong>Mobile:</strong> +91 9636501008</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    (function(){
      const sidebar = document.getElementById('sidebar');
      const main = document.getElementById('main');
      const toggleBtn = document.getElementById('toggleBtn');
      const toggleIcon = document.getElementById('toggleIcon');

      toggleBtn.addEventListener('click', () => {
        const closed = sidebar.classList.toggle('closed');
        main.classList.toggle('full');
        toggleIcon.classList.toggle('bi-x-lg');
        toggleIcon.classList.toggle('bi-list');

        if(closed){
          document.querySelectorAll('.submenu.show').forEach(s => {
            const bs = bootstrap.Collapse.getInstance(s);
            if(bs) bs.hide();
          });
        }
      });

      document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(btn=>{
        btn.addEventListener('click', ()=>{
          const icon = btn.querySelector('.bi-caret-down-fill');
          const target = document.querySelector(btn.getAttribute('data-bs-target'));
          setTimeout(()=> {
            if(target.classList.contains('show')) icon.style.transform = 'rotate(180deg)';
            else icon.style.transform = 'rotate(0deg)';
          }, 200);
        });
      });

      function handleResize(){
        if(window.innerWidth < 780){
          sidebar.classList.add('closed');
          main.classList.add('full');
          toggleIcon.classList.remove('bi-list');
          toggleIcon.classList.add('bi-x-lg');
        }
        // Sidebar stays closed by default on larger screens too
        // User can manually open it with toggle button
      }
      handleResize();
      window.addEventListener('resize', handleResize);
    })();
  </script>
</body>
</html>
