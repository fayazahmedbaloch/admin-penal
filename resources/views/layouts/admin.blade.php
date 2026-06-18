<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Airbrush Ordering System</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('favi_icon.png') }}" type="image/svg+xml">
    <link rel="alternate icon" href="{{ asset('favi_icon.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.5.2/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

    <style>
        .size-checkbox {
            display: inline-flex;
        }

        .size-checkbox .btn {
            white-space: nowrap;
        }

        .size-checkbox input.btn-check:checked + label {
            background-color: #2563eb;
            color: #fff;
            border-color: #2563eb;
        }

        .size-checkbox label.btn {
            padding: 0.35rem 0.9rem;
            font-size: 0.9rem;
        }

        select[multiple] {
            min-height: 220px;
        }
        :root {
            --sidebar-width: 280px;
            --sidebar-bg: #1e293b;
            --sidebar-hover: #334155;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --body-bg: #f5f7fb;
            --card-border: #eef2f7;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --sky: #38bdf8;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            min-height: 100%;
            margin: 0;
            overflow-x: hidden;
            background: var(--body-bg);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--text-dark);
        }

        body {
            overflow-y: auto;
        }

        /* =========================
           Premium Sidebar
        ========================= */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background:
                linear-gradient(180deg, #162235 0%, #1e293b 45%, #111827 100%);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 18px 0 45px rgba(15, 23, 42, 0.16);
            transition: transform 0.25s ease;
        }

        .sidebar-brand {
            height: 96px;
            padding: 0 22px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            flex-shrink: 0;
        }

        .sidebar-brand h5 {
            margin: 0;
            color: #ffffff;
            font-size: 20px;
            font-weight: 850;
            letter-spacing: -0.04em;
            display: flex;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
        }

        .sidebar-brand h5 i {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: rgba(56, 189, 248, 0.12);
            border: 1px solid rgba(56, 189, 248, 0.28);
            color: var(--sky);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .sidebar-nav {
            list-style: none;
            padding: 18px 12px 28px;
            margin: 0;
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-nav::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.25);
            border-radius: 999px;
        }

        .nav-item {
            margin-bottom: 7px;
        }

        .sidebar .nav-link {
            min-height: 50px;
            padding: 0 15px;
            border-radius: 14px;
            color: #cbd5e1;
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 15px;
            font-weight: 650;
            text-decoration: none;
            position: relative;
            transition: all 0.22s ease;
        }

        .sidebar .nav-link i {
            width: 24px;
            min-width: 24px;
            height: 24px;
            font-size: 19px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #b6c6db;
            transition: all 0.22s ease;
        }

        .sidebar .nav-link span {
            line-height: 1.25;
        }

        .sidebar .nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.075);
            transform: translateX(3px);
        }

        .sidebar .nav-link:hover i {
            color: var(--sky);
        }

        .sidebar .nav-link.active {
            color: #ffffff;
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.18), rgba(99, 102, 241, 0.20));
            box-shadow:
                inset 3px 0 0 var(--sky),
                0 12px 30px rgba(15, 23, 42, 0.18);
        }

        .sidebar .nav-link.active i {
            color: var(--sky);
        }

        .sidebar .nav-link.active::after {
            content: "";
            position: absolute;
            right: 14px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--sky);
            box-shadow: 0 0 0 5px rgba(56, 189, 248, 0.12);
        }

        .submenu {
            margin: 6px 0 12px 42px;
            padding-left: 12px;
            border-left: 1px dashed rgba(203, 213, 225, 0.22);
        }

        .submenu .nav-link {
            min-height: 38px;
            padding: 0 12px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            color: #b6c6db;
            gap: 10px;
        }

        .submenu .nav-link i {
            font-size: 15px;
            width: 18px;
            min-width: 18px;
        }

        .submenu .nav-link:hover {
            background: rgba(255, 255, 255, 0.06);
            transform: translateX(2px);
        }

        .submenu .nav-link.active {
            background: rgba(56, 189, 248, 0.12);
            color: #ffffff;
            box-shadow: none;
        }

        .submenu .nav-link.active::after {
            display: none;
        }

        .sidebar-footer {
            padding: 16px 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(15, 23, 42, 0.38);
            color: #cbd5e1;
            font-size: 13px;
            flex-shrink: 0;
        }

        .sidebar-footer-card {
            padding: 13px 14px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.065);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-footer strong {
            color: #ffffff;
            font-weight: 800;
        }

        .sidebar-footer .role-text {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 4px;
        }

        /* =========================
           Main Layout
        ========================= */

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            background: var(--body-bg);
        }

        .topbar {
            height: 82px;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .page-title h4 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.03em;
        }

        .page-title p {
            margin: 3px 0 0;
            font-size: 14px;
            color: var(--text-muted);
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            flex-shrink: 0;
        }

        .date-filter {
            height: 44px;
            min-width: 220px;
            border: 1px solid #dbe3ef;
            border-radius: 10px;
            padding: 0 14px;
            background-color: #ffffff;
            color: var(--text-dark);
            font-size: 14px;
            box-shadow: none;
        }

        .date-filter:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.10);
        }

        .btn-create {
            height: 44px;
            padding: 0 18px;
            border-radius: 10px;
            border: none;
            background: var(--primary);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 700;
            line-height: 1;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-create:hover,
        .btn-create:focus {
            background: var(--primary-dark);
            color: #ffffff;
        }

        .mobile-menu-btn {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: none;
            align-items: center;
            justify-content: center;
            border: 1px solid #dbe3ef;
            background: #ffffff;
            color: var(--text-dark);
        }

        .user-dropdown-toggle {
            height: 44px;
            min-width: 54px;
            border-radius: 12px;
            padding: 0 8px;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: var(--text-dark);
        }

        .user-dropdown-toggle::after {
            margin-left: 2px;
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            object-fit: cover;
        }

        .content {
            padding: 32px;
        }

        /* =========================
           Common Components
        ========================= */

        .dashboard-card,
        .card {
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }

        .stat-card {
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
            min-height: 120px;
        }

        .stat-card .icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: rgba(99, 102, 241, 0.08);
            color: #6366f1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .stat-card h6 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: #475569;
        }

        .stat-card h3 {
            margin: 4px 0 0;
            font-size: 30px;
            line-height: 1;
            font-weight: 800;
            color: var(--text-dark);
        }

        .stat-card .helper {
            margin-top: 8px;
            font-size: 13px;
            color: var(--text-muted);
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            color: var(--text-dark);
            font-size: 14px;
            font-weight: 800;
            border-bottom-color: #e5e7eb;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
            color: #334155;
            font-size: 14px;
        }

        .table-hover tbody tr:hover {
            background-color: #fbfdff;
        }

        .pagination,
        nav[aria-label="Pagination Navigation"] {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.35rem;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-direction: column-reverse;
        }

        .pagination a,
        .pagination span,
        nav[aria-label="Pagination Navigation"] a,
        nav[aria-label="Pagination Navigation"] span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.2rem;
            min-height: 2.2rem;
            padding: 0.35rem 0.65rem;
            border-radius: 0.65rem;
            font-size: 0.85rem;
            text-decoration: none;
            border: 1px solid #d1d5db;
            color: #334155;
            background: #ffffff;
        }

        .pagination svg,
        nav[aria-label="Pagination Navigation"] svg {
            width: 1rem !important;
            height: 1rem !important;
        }

        .pagination a:hover,
        nav[aria-label="Pagination Navigation"] a:hover {
            color: #1d4ed8;
        }

        .pagination .active,
        nav[aria-label="Pagination Navigation"] .active {
            background: #e2e8f0;
            border-color: #cbd5e1;
        }

        .badge {
            padding: 7px 10px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 999px;
        }

        .empty-state {
            padding: 42px 20px;
            text-align: center;
            color: var(--text-muted);
        }

        .empty-state-icon {
            width: 56px;
            height: 56px;
            margin: 0 auto 14px;
            border-radius: 18px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 24px;
        }

        .sidebar-overlay {
            display: none;
        }

        /* =========================
           Responsive
        ========================= */

        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-menu-btn {
                display: inline-flex;
            }

            .topbar {
                padding: 0 18px;
            }

            .date-filter {
                min-width: 145px;
            }

            .sidebar-overlay {
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.45);
                z-index: 950;
            }

            .sidebar-overlay.show {
                display: block;
            }
        }

        @media (max-width: 767px) {
            .topbar {
                height: auto;
                min-height: 82px;
                padding: 16px;
                flex-direction: column;
                align-items: flex-start;
            }

            .topbar-actions {
                width: 100%;
                justify-content: flex-start;
                flex-wrap: wrap;
            }

            .date-filter {
                flex: 1;
                min-width: 160px;
            }

            .content {
                padding: 20px 16px;
            }

            .page-title h4 {
                font-size: 22px;
            }
        }

        @media (max-width: 480px) {
            .topbar-actions {
                display: grid;
                grid-template-columns: 1fr auto auto;
                width: 100%;
            }

            .date-filter {
                width: 100%;
            }

            .btn-create {
                width: 100%;
                grid-column: 1 / -1;
            }
        }
        table{
            text-align: center;
        }
    </style>

    @yield('styles')
</head>

<body>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <aside class="sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('logo.png') }}" alt="Airbrush Admin" style="height: 64px; width: auto; object-fit: contain;">
        </div>

        <ul class="sidebar-nav">
            <li class="nav-item">
                <a class="nav-link @if(Route::currentRouteName() === 'admin.dashboard') active @endif" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            @if(Auth::user()->hasRole('Administrator') || Auth::user()->hasRole('Manager') || Auth::user()->can('view orders'))
                <li class="nav-item">
                    <a class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.orders')) active @endif" href="{{ route('admin.orders.index') }}">
                        <i class="bi bi-bag"></i>
                        <span>Orders</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link @if(Route::currentRouteName() === 'admin.production-queue.index') active @endif" href="{{ route('admin.production-queue.index') }}">
                        <i class="bi bi-list-task"></i>
                        <span>Production Queue</span>
                    </a>
                </li>
            @endif

            @if(Auth::user()->hasRole('Administrator') || Auth::user()->can('view designs'))
                <li class="nav-item">
                    <a class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.designs') || str_starts_with(Route::currentRouteName(), 'admin.product-types') || str_starts_with(Route::currentRouteName(), 'admin.product-sizes') || str_starts_with(Route::currentRouteName(), 'admin.colors')) active @endif" href="{{ route('admin.designs.index') }}">
                        <i class="bi bi-box-seam"></i>
                        <span>Product Catalog</span>
                    </a>

                    <div class="submenu">
                        <a class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.product-types')) active @endif" href="{{ route('admin.product-types.index') }}">
                            <i class="bi bi-tags"></i>
                            <span>Product Types</span>
                        </a>

                        <a class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.product-sizes')) active @endif" href="{{ route('admin.product-sizes.index') }}">
                            <i class="bi bi-arrows-expand"></i>
                            <span>Product Sizes</span>
                        </a>

                        <a class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.designs')) active @endif" href="{{ route('admin.designs.index') }}">
                            <i class="bi bi-palette"></i>
                            <span>Style Gallery</span>
                        </a>

                        <a class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.colors')) active @endif" href="{{ route('admin.colors.index') }}">
                            <i class="bi bi-droplet"></i>
                            <span>Colors</span>
                        </a>
                    </div>
                </li>
            @endif

            @if(Auth::user()->hasRole('Administrator') || Auth::user()->can('view sms'))
                <li class="nav-item">
                    <a class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.sms')) active @endif" href="{{ route('admin.sms.templates.index') }}">
                        <i class="bi bi-chat-dots"></i>
                        <span>SMS</span>
                    </a>

                    <div class="submenu">
                        <a class="nav-link @if(Route::currentRouteName() === 'admin.sms.templates.index') active @endif" href="{{ route('admin.sms.templates.index') }}">
                            <i class="bi bi-envelope"></i>
                            <span>Templates</span>
                        </a>

                        <a class="nav-link @if(Route::currentRouteName() === 'admin.sms.logs.index') active @endif" href="{{ route('admin.sms.logs.index') }}">
                            <i class="bi bi-journal-text"></i>
                            <span>Logs</span>
                        </a>
                    </div>
                </li>
            @endif

            @if(Auth::user()->hasRole('Administrator') || Auth::user()->hasRole('Manager') || Auth::user()->can('view reports'))
                <li class="nav-item">
                    <a class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.reports')) active @endif" href="{{ route('admin.reports.index') }}">
                        <i class="bi bi-graph-up"></i>
                        <span>Reports</span>
                    </a>
                </li>
            @endif

            @if(Auth::user()->hasRole('Administrator') || Auth::user()->can('view users'))
                <li class="nav-item">
                    <a class="nav-link @if(Route::currentRouteName() === 'admin.users.index') active @endif" href="{{ route('admin.users.index') }}">
                        <i class="bi bi-people"></i>
                        <span>Users</span>
                    </a>
                </li>
            @endif

            @if(Auth::user()->hasRole('Administrator'))
                <li class="nav-item">
                    <a class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.settings')) active @endif" href="{{ Route::has('admin.settings.index') ? route('admin.settings.index') : '#' }}">
                        <i class="bi bi-gear"></i>
                        <span>Settings</span>
                    </a>
                </li>
            @endif
        </ul>

        <div class="sidebar-footer">
            <div class="sidebar-footer-card">
                <div>
                    Signed in as <strong>{{ Auth::user()->name }}</strong>
                </div>
                <div class="role-text">
                    Role: {{ Auth::user()->roles->pluck('name')->first() ?? 'User' }}
                </div>
            </div>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div class="page-title">
                <h4>@yield('page-title', 'Dashboard')</h4>
                <p>@yield('page-subtitle', 'Monitor orders, production queue and customer pickup status')</p>
            </div>

            <div class="topbar-actions">
                <select class="form-select date-filter" onchange="window.location.href='?range=' + this.value">
                    <option value="today" @if(request('range', 'today') === 'today') selected @endif>Today</option>
                    <option value="week" @if(request('range') === 'week') selected @endif>This Week</option>
                    <option value="month" @if(request('range') === 'month') selected @endif>This Month</option>
                </select>

                <a href="{{ route('admin.orders.create') }}" class="btn-create">
                    <i class="bi bi-plus-lg"></i>
                    <span>Create Order</span>
                </a>

                <button type="button" class="mobile-menu-btn" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>

                <div class="dropdown">
                    <a href="#" class="user-dropdown-toggle dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <img
                            src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=7c3aed&color=fff"
                            alt="avatar"
                            class="user-avatar"
                        >
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="dropdown-header">
                            <strong>{{ Auth::user()->name }}</strong>
                            <div style="font-size: 12px; color: #64748b;">
                                {{ Auth::user()->email ?? '' }}
                            </div>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item" href="{{ route('admin.profile.show') }}">
                                <i class="bi bi-person me-2"></i> Profile
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="{{ route('admin.settings.index') }}">
                                <i class="bi bi-gear me-2"></i> Settings
                            </a>
                        </li>

                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger" type="submit">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <section class="content">
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');

            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        }
    </script>

    @yield('scripts')
</body>
</html>