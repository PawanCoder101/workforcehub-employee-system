<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employee Management - Enterprise Admin Panel</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @yield('styles')

    <style>
        :root {
            --bg-main: #07050f;
            --bg-sidebar: #0b0717;
            --bg-card: #110d21;
            --bg-card-hover: #1a1432;
            --primary-gradient: linear-gradient(135deg, #9333ea, #db2777);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border-color: rgba(255, 255, 255, 0.08);
        }

        /* Light Theme Variables */
        body.light-theme {
            --bg-main: #f1f5f9;
            --bg-sidebar: #ffffff;
            --bg-card: #ffffff;
            --bg-card-hover: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: rgba(0, 0, 0, 0.08);
        }

        * {
            font-family: 'Inter', sans-serif;
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            background: var(--bg-main);
            color: var(--text-main);
            min-height: 100%;
        }

        body {
            overflow-x: hidden;
        }

        /* TOPBAR */
        .topbar {
            height: 70px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: var(--bg-sidebar);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            z-index: 1030;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            gap: 10px;
        }

        .menu-btn {
            width: 38px;
            height: 38px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            background: var(--bg-card);
            color: var(--text-main);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .menu-btn:hover {
            background: var(--bg-card-hover);
            color: #db2777;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .search-box {
            width: 260px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 6px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .search-box:hover {
            border-color: #db2777;
        }

        .search-box input {
            width: 100%;
            background: transparent;
            border: none;
            outline: none;
            color: var(--text-main);
            font-size: 13px;
            cursor: pointer;
            pointer-events: none;
        }

        .search-shortcut {
            font-size: 10px;
            background: var(--border-color);
            padding: 2px 6px;
            border-radius: 5px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .search-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(5px);
            z-index: 1050;
            align-items: flex-start;
            justify-content: center;
            padding-top: 100px;
        }

        .search-modal-backdrop.show {
            display: flex;
        }

        .search-modal-box {
            width: 100%;
            max-width: 580px;
            background: var(--bg-card);
            border: 1px solid rgba(219, 39, 119, 0.3);
            border-radius: 16px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4), 0 0 20px rgba(147, 51, 234, 0.15);
            overflow: hidden;
            animation: slideDown 0.2s ease;
        }

        @keyframes slideDown {
            from { transform: translateY(-15px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .search-modal-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .search-modal-header i.search-icon-main {
            font-size: 18px;
            color: #db2777;
        }

        .search-modal-header input {
            width: 100%;
            background: transparent;
            border: none;
            outline: none;
            color: var(--text-main);
            font-size: 16px;
        }

        .search-modal-header input::placeholder {
            color: var(--text-muted);
        }

        .search-action-btns {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-search-submit {
            width: 32px;
            height: 32px;
            background: var(--primary-gradient);
            border: none;
            border-radius: 8px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 0 2px 8px rgba(219, 39, 119, 0.3);
        }

        .btn-search-submit:hover {
            opacity: 0.9;
            transform: scale(1.05);
        }

        body.light-theme .search-modal-header .btn-close {
            filter: none;
        }
        body:not(.light-theme) .search-modal-header .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        .search-modal-body {
            padding: 16px 20px;
        }

        .icon-btn {
            width: 38px;
            height: 38px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-main);
            text-decoration: none;
            transition: 0.2s ease;
            position: relative;
        }

        .icon-btn:hover {
            background: var(--bg-card-hover);
            color: #db2777;
        }

        .icon-btn .badge-dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 6px;
            height: 6px;
            background: #f43f5e;
            border-radius: 50%;
        }

        .btn-create {
            background: var(--primary-gradient);
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            font-size: 13px;
            padding: 7px 14px;
            display: flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 4px 12px rgba(147, 51, 234, 0.25);
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-create:hover {
            opacity: 0.92;
            color: white;
        }

        .user-profile-top {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            padding: 3px 10px 3px 3px;
            border-radius: 10px;
            text-decoration: none;
        }

        .user-profile-top img {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            object-fit: cover;
        }

        .user-profile-top span {
            color: var(--text-main);
            font-size: 13px;
            font-weight: 500;
        }

        /* SIDEBAR */
        .sidebar {
            width: 245px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 85px;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            z-index: 1020;
            transition: 0.3s ease;
            overflow-y: auto;
        }

        .sidebar-category {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            padding: 0 16px;
            margin-bottom: 6px;
            margin-top: 18px;
            font-weight: 700;
        }

        .nav-link {
            margin: 3px 12px;
            padding: 9px 12px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text-muted);
            font-weight: 500;
            font-size: 13px;
            transition: 0.2s ease;
        }

        .nav-link i {
            font-size: 16px;
            color: var(--text-muted);
            transition: 0.2s ease;
        }

        .nav-link:hover {
            color: var(--text-main);
            background: var(--bg-card-hover);
        }

        .nav-link:hover i {
            color: #db2777;
        }

        .nav-link.active {
            background: var(--primary-gradient);
            color: #ffffff;
            box-shadow: 0 4px 15px rgba(147, 51, 234, 0.3);
            padding: 5px;
        }

        .nav-link.active .icon-box {
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-link.active i {
            color: #ffffff;
            font-size: 17px;
        }

        .nav-link span {
            margin-left: 4px;
        }

        .sidebar-user-box {
            margin: 16px 12px;
            padding: 10px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sidebar-user-info {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .sidebar-user-info img {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            object-fit: cover;
        }

        .sidebar-user-info h6 {
            margin: 0;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-main);
        }

        .sidebar-user-info p {
            margin: 0;
            font-size: 10px;
            color: var(--text-muted);
        }

        .sidebar-logout-btn {
            background: transparent;
            border: none;
            color: var(--text-muted);
            font-size: 15px;
            cursor: pointer;
            transition: 0.2s;
        }

        .sidebar-logout-btn:hover {
            color: #f43f5e;
        }

        .main-content {
            margin-left: 245px;
            padding: 90px 24px 30px;
            min-height: 100vh;
        }

        .content-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 24px;
            min-height: calc(100vh - 135px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(3px);
            z-index: 1010;
        }

        .sidebar-overlay.show {
            display: block;
        }

        @media (max-width: 992px) {
            .sidebar {
                left: -245px;
            }
            .sidebar.show {
                left: 0;
            }
            .main-content {
                margin-left: 0;
                padding: 85px 15px 20px;
            }
            .search-box {
                display: none !important;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR OVERLAY -->
<div class="sidebar-overlay" id="overlay"></div>

<!-- SEARCH MODAL POPUP -->
<div class="search-modal-backdrop" id="searchModal">
    <div class="search-modal-box">
        <form action="{{ route('employees.index') }}" method="GET">
            <div class="search-modal-header">
                <i class="bi bi-search search-icon-main"></i>
                <input type="text" name="search" id="modalSearchInput" placeholder="Type employee name or ID and press enter..." autocomplete="off">
                
                <div class="search-action-btns">
                    <button type="submit" class="btn-search-submit" title="Search">
                        <i class="bi bi-arrow-right"></i>
                    </button>
                    <button type="button" class="btn-close" id="closeSearchModal" title="Close"></button>
                </div>
            </div>
            <div class="search-modal-body text-center text-muted small py-3">
                <span>Search through employees and records seamlessly. Press ESC to close.</span>
            </div>
        </form>
    </div>
</div>

<!-- TOPBAR -->
<div class="topbar">
    <div class="logo-section">
        <button class="menu-btn d-lg-none" id="menuToggle" type="button">
            <i class="bi bi-list"></i>
        </button>

        <a href="{{ route('dashboard') }}" class="brand-logo">
            <svg width="175" height="38" viewBox="0 0 175 38" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="0" y="1" width="36" height="36" rx="10" fill="url(#logo_grad)" />
                <circle cx="14" cy="13" r="3.5" fill="white"/>
                <path d="M8 25C8 23.067 9.567 21.5 11.5 21.5H16.5C18.433 21.5 20 23.067 20 25V26H8V25Z" fill="white"/>
                <circle cx="23" cy="16" r="2.5" fill="white" fill-opacity="0.7"/>
                <path d="M19.5 24C19.5 22.8954 20.3954 22 21.5 22H24.5C25.6046 22 26.5 22.8954 26.5 24V25H19.5V24Z" fill="white" fill-opacity="0.7"/>
                
                <text x="44" y="24" fill="var(--text-main)" font-family="'Inter', sans-serif" font-weight="700" font-size="15" letter-spacing="0.2">Grawio<tspan fill="#db2777">EMS</tspan></text>
                
                <defs>
                    <linearGradient id="logo_grad" x1="0" y1="1" x2="36" y2="37" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#9333ea"/>
                        <stop offset="1" stop-color="#db2777"/>
                    </linearGradient>
                </defs>
            </svg>
        </a>
    </div>

    <div class="topbar-actions">
        <div class="search-box" id="openSearchModal">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Search employees..." readonly>
            <span class="search-shortcut">⌘K</span>
        </div>

        <a href="{{ route('employees.create') }}" class="btn-create d-none d-sm-flex">
            <i class="bi bi-plus-lg"></i> Add Employee
        </a>

        <button class="icon-btn" id="themeToggle" title="Toggle Theme">
            <i class="bi bi-sun" id="themeIcon"></i>
        </button>

        <a href="#" class="icon-btn" title="Notifications">
            <i class="bi bi-bell"></i>
            <span class="badge-dot"></span>
        </a>

        @auth
        <div class="user-profile-top d-none d-md-flex">
            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100" alt="User">
            <span>{{ Auth::user()->name }}</span>
        </div>
        @endauth
    </div>
</div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <nav>
        <div class="sidebar-category">Overview</div>

        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
            @if(request()->is('dashboard'))
                <div class="icon-box"><i class="bi bi-speedometer2"></i></div>
            @else
                <i class="bi bi-speedometer2"></i>
            @endif
            <span>Dashboard</span>
        </a>

        <a href="{{ route('employees.index') }}" class="nav-link {{ request()->is('employees*') ? 'active' : '' }}">
            @if(request()->is('employees*'))
                <div class="icon-box"><i class="bi bi-people-fill"></i></div>
            @else
                <i class="bi bi-people-fill"></i>
            @endif
            <span>Employees</span>
        </a>

        <div class="sidebar-category">Management</div>

        <a href="{{ route('attendance.index') }}" class="nav-link {{ request()->is('attendance*') ? 'active' : '' }}">
            @if(request()->is('attendance*'))
                <div class="icon-box"><i class="bi bi-calendar-check"></i></div>
            @else
                <i class="bi bi-calendar-check"></i>
            @endif
            <span>Attendance</span>
        </a>

        <a href="{{ route('departments.index') }}" class="nav-link {{ request()->is('departments*') ? 'active' : '' }}">
            @if(request()->is('departments*'))
                <div class="icon-box"><i class="bi bi-building"></i></div>
            @else
                <i class="bi bi-building"></i>
            @endif
            <span>Departments</span>
        </a>

        <a href="{{ route('salaries.index') }}" class="nav-link {{ request()->is('salaries*') ? 'active' : '' }}">
            @if(request()->is('salaries*'))
                <div class="icon-box"><i class="bi bi-cash-stack"></i></div>
            @else
                <i class="bi bi-cash-stack"></i>
            @endif
            <span>Salary & Payroll</span>
        </a>

        <a href="{{ route('leaves.index') }}" class="nav-link {{ request()->is('leaves*') ? 'active' : '' }}">
            @if(request()->is('leaves*'))
                <div class="icon-box"><i class="bi bi-calendar-event"></i></div>
            @else
                <i class="bi bi-calendar-event"></i>
            @endif
            <span>Leave Requests</span>
        </a>
    </nav>

    @auth
    <div class="sidebar-user-box">
        <div class="sidebar-user-info">
            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100" alt="User">
            <div>
                <h6>{{ Auth::user()->name }}</h6>
                <p>System Admin</p>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="sidebar-logout-btn" title="Logout">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>
    </div>
    @endauth
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="content-card">
        @yield('content')
    </div>
</div>

<!-- LOADER COMPONENT INCLUSION -->
@include('components.loader')

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const menu = document.getElementById('menuToggle');

    menu?.addEventListener('click', function () {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    });

    overlay?.addEventListener('click', function () {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    });

    // 1. Sidebar links click karne par loader dikhayega
    document.querySelectorAll('.sidebar .nav-link').forEach(function (link) {
        link.addEventListener('click', function (e) {
            if (typeof showLoader === 'function') {
                showLoader();
            }
            
            if (window.innerWidth <= 992) {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            }
        });
    });

    // 2. FOOLPROOF FORM & BUTTON CLICK LOADER
    // Ye sabhi submit buttons aur forms par direct kaam karega
    document.addEventListener('click', function(e) {
        // Agar user ne kisi form ke andar submit type ke button ya Add/Save button par click kiya hai
        const submitBtn = e.target.closest('button[type="submit"], input[type="submit"]');
        if (submitBtn) {
            const form = submitBtn.closest('form');
            if (form) {
                // Check karo ki form me HTML5 validation pass ho rahi hai ya nahi
                if (form.checkValidity()) {
                    if (typeof showLoader === 'function') {
                        showLoader();
                    }
                }
            }
        }
    });

    // Baaki search aur theme toggle code...
    const searchBoxTrigger = document.getElementById('openSearchModal');
    const searchModal = document.getElementById('searchModal');
    const closeSearchModal = document.getElementById('closeSearchModal');
    const modalSearchInput = document.getElementById('modalSearchInput');

    searchBoxTrigger?.addEventListener('click', function () {
        searchModal.classList.add('show');
        modalSearchInput.focus();
    });

    closeSearchModal?.addEventListener('click', function () {
        searchModal.classList.remove('show');
    });

    searchModal?.addEventListener('click', function (e) {
        if (e.target === searchModal) {
            searchModal.classList.remove('show');
        }
    });

    document.addEventListener('keydown', function (e) {
        if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            searchModal.classList.add('show');
            modalSearchInput.focus();
        }
        if (e.key === 'Escape') {
            searchModal.classList.remove('show');
        }
    });

    const themeToggleBtn = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');

    if (localStorage.getItem('theme') === 'light') {
        document.body.classList.add('light-theme');
        if(themeIcon) {
            themeIcon.classList.remove('bi-sun');
            themeIcon.classList.add('bi-moon');
        }
    } else {
        document.body.classList.remove('light-theme');
        if(themeIcon) {
            themeIcon.classList.remove('bi-moon');
            themeIcon.classList.add('bi-sun');
        }
    }

    themeToggleBtn?.addEventListener('click', function () {
        document.body.classList.toggle('light-theme');

        if (document.body.classList.contains('light-theme')) {
            localStorage.setItem('theme', 'light');
            themeIcon.classList.remove('bi-sun');
            themeIcon.classList.add('bi-moon');
        } else {
            localStorage.setItem('theme', 'dark');
            themeIcon.classList.remove('bi-moon');
            themeIcon.classList.add('bi-sun');
        }
    });
</script>

</body>
</html>