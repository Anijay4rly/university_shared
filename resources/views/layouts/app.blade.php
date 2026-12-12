<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $title ?? 'University Portal')</title>
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
    <style>
        :root {
            --bg-main: #f4f6f9;
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
            --accent: #3b82f6;
            --text-light: #e2e8f0;
            --text-muted: #94a3b8;
            --sidebar-w: 225px;
            --sidebar-collapsed: 68px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { display: flex; background: var(--bg-main); min-height: 100vh; color: #1e293b; overflow-x: hidden; }

        /* Font Awesome & SVG sizing */
        i.fas, i.far, i.fab, i.fa { font-size: 0.95rem !important; line-height: 1 !important; }
        .content-area svg { width: 16px !important; height: 16px !important; max-width: 16px !important; max-height: 16px !important; display: inline-block; flex-shrink: 0; }
        .content-area td svg.h-12, .content-area td svg.w-12 { width: 36px !important; height: 36px !important; max-width: 36px !important; max-height: 36px !important; margin: 0 auto 8px auto; }

        /* Sidebar */
        .sidebar { width: var(--sidebar-w); background: var(--sidebar-bg); color: var(--text-light); display: flex; flex-direction: column; transition: width 0.22s ease; position: fixed; top: 0; left: 0; height: 100vh; z-index: 100; }
        .sidebar.collapsed { width: var(--sidebar-collapsed); }
        .brand { height: 60px; display: flex; align-items: center; justify-content: space-between; padding: 0 14px; border-bottom: 1px solid #1e293b; }
        .brand-logo { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 0.95rem; color: #fff; text-decoration: none; white-space: nowrap; }
        .brand-logo i { color: var(--accent); width: 20px; text-align: center; }
        .toggle-btn { background: transparent; border: none; color: var(--text-muted); cursor: pointer; width: 32px; height: 32px; border-radius: 8px; display: grid; place-items: center; }
        .toggle-btn:hover { color: #fff; background: var(--sidebar-hover); }
        .nav-list { list-style: none; padding: 10px 8px; flex: 1; display: flex; flex-direction: column; gap: 4px; overflow-y: auto; }
        .nav-link { display: flex; align-items: center; gap: 12px; padding: 9px 12px; color: var(--text-muted); text-decoration: none; border-radius: 8px; font-size: 0.88rem; font-weight: 500; white-space: nowrap; }
        .nav-link i { width: 20px; text-align: center; flex-shrink: 0; }
        .nav-link:hover { background: var(--sidebar-hover); color: #fff; }
        .nav-link.active { background: var(--accent); color: #fff; }
        .sidebar.collapsed .label-text, .sidebar.collapsed .brand-logo { display: none; }
        .sidebar.collapsed .brand { justify-content: center; padding: 0; }
        .sidebar.collapsed .nav-link { justify-content: center; padding: 10px; }
        .sidebar-footer { padding: 10px 8px; border-top: 1px solid #1e293b; }
        .logout-btn { width: 100%; background: transparent; border: none; cursor: pointer; color: #f87171; }
        .logout-btn:hover { background: rgba(248, 113, 113, 0.14); color: #fca5a5; }

        /* Main Area */
        .main-wrapper { margin-left: var(--sidebar-w); flex: 1; min-width: 0; display: flex; flex-direction: column; transition: margin-left 0.22s ease; }
        .sidebar.collapsed ~ .main-wrapper { margin-left: var(--sidebar-collapsed); }
        /* Modern CMIS Top Bar */
        .topbar {
            min-height: 72px;
            background: linear-gradient(110deg, #0f766e, #164e63, #1e3a5f);
            color: #fff;
            padding: 0 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            box-shadow: 0 4px 16px rgba(15,23,42,.12);
            position: sticky;
            top: 0;
            z-index: 90;
        }
        .topbar-left, .topbar-right { display:flex; align-items:center; gap:16px; }
        .topbar h4 { font-size:1.05rem; font-weight:650; color:#fff; letter-spacing:.2px; }
        .topbar-toggle {
            width:40px; height:40px; border:1px solid rgba(255,255,255,.13);
            border-radius:11px; background:rgba(255,255,255,.08);
            color:#fff; cursor:pointer; display:grid; place-items:center;
            transition:.2s;
        }
        .topbar-toggle:hover, .topbar-icon-btn:hover { background:rgba(255,255,255,.17); }
        .topbar-icon-wrap { position:relative; }
        .topbar-icon-btn {
            width:40px; height:40px; border:1px solid rgba(255,255,255,.12);
            border-radius:11px; background:rgba(255,255,255,.07);
            color:#e2e8f0; cursor:pointer; display:grid; place-items:center;
            position:relative; transition:.2s;
        }
        .topbar-dot {
            position:absolute; top:8px; right:8px; width:8px; height:8px;
            background:#f97316; border:2px solid #172554; border-radius:50%;
        }
        .topbar-panel {
            display:none; position:absolute; top:52px; right:0; width:290px;
            background:#fff; color:#1e293b; border:1px solid #e2e8f0;
            border-radius:13px; box-shadow:0 15px 40px rgba(15,23,42,.18);
            padding:16px; z-index:120;
        }
        .topbar-panel.open { display:block; }
        .topbar-panel h5 { font-size:.9rem; margin-bottom:10px; color:#0f172a; }
        .topbar-empty { color:#64748b; font-size:.83rem; padding:14px 4px; }
        .profile-trigger {
            display:flex; align-items:center; gap:10px; padding:5px 10px 5px 6px;
            border:1px solid rgba(255,255,255,.13); border-radius:13px;
            background:rgba(255,255,255,.07); color:#fff; cursor:pointer;
            text-align:left;
        }
        .profile-trigger:hover { background:rgba(255,255,255,.14); }
        .profile-avatar {
            width:39px; height:39px; border-radius:12px; background:#3b82f6;
            color:#fff; display:grid; place-items:center; font-weight:750; font-size:.95rem;
        }
        .profile-info { display:flex; flex-direction:column; gap:3px; max-width:150px; }
        .profile-name { font-size:.83rem; font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .profile-role { color:#bfdbfe; font-size:.7rem; white-space:nowrap; }
        .profile-summary {
            padding: 13px;
            margin-bottom: 7px;
            border-radius: 10px;
            background: linear-gradient(120deg, #ecfeff, #eff6ff);
            border: 1px solid #ccfbf1;
        }
        .profile-summary-name { color: #134e4a; font-size: .9rem; font-weight: 750; }
        .profile-summary-email { color: #475569; font-size: .75rem; margin-top: 4px; overflow-wrap: anywhere; }
        .profile-summary-role { color: #0f766e; font-size: .72rem; margin-top: 5px; font-weight: 650; }
        .profile-menu {
            display:none; position:absolute; top:56px; right:0; width:220px;
            background:#fff; color:#1e293b; border:1px solid #e2e8f0;
            border-radius:13px; box-shadow:0 15px 40px rgba(15,23,42,.18);
            padding:8px; z-index:120;
        }
        .profile-menu.open { display:block; }
        .profile-menu a, .profile-menu button {
            display:flex; align-items:center; gap:10px; width:100%; padding:11px 12px;
            border:0; border-radius:8px; background:transparent; color:#334155;
            text-decoration:none; font-size:.84rem; cursor:pointer; text-align:left;
        }
        .profile-menu a:hover { background:#f1f5f9; }
        .profile-menu button { color:#dc2626; }
        .profile-menu button:hover { background:#fef2f2; }
        .profile-menu form { border-top:1px solid #e2e8f0; margin-top:5px; padding-top:5px; }
        .topbar-divider { width:1px; height:30px; background:rgba(255,255,255,.15); }
        @media(max-width:768px) {
            .topbar { min-height:64px; padding:0 12px; gap:8px; }
            .topbar-left, .topbar-right { gap:8px; }
            .topbar h4 { font-size:.9rem; }
            .topbar-toggle, .topbar-icon-btn { width:36px; height:36px; }
            .profile-trigger { padding:4px; border:0; background:transparent; }
            .profile-info, .profile-trigger > .fa-chevron-down { display:none; }
            .profile-avatar { width:36px; height:36px; }
            .topbar-panel { position:fixed; top:70px; right:10px; width:min(290px,calc(100vw - 20px)); }
            .profile-summary {
            padding: 13px;
            margin-bottom: 7px;
            border-radius: 10px;
            background: linear-gradient(120deg, #ecfeff, #eff6ff);
            border: 1px solid #ccfbf1;
        }
        .profile-summary-name { color: #134e4a; font-size: .9rem; font-weight: 750; }
        .profile-summary-email { color: #475569; font-size: .75rem; margin-top: 4px; overflow-wrap: anywhere; }
        .profile-summary-role { color: #0f766e; font-size: .72rem; margin-top: 5px; font-weight: 650; }
        .profile-menu { top:50px; }
        }
        .app-avatar { width: 32px; height: 32px; border-radius: 50%; background: #eff6ff; color: #2563eb; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700; flex-shrink: 0; }
        .app-badge { display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px; font-size: 0.74rem; font-weight: 600; background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; }
        .content-area { padding: 20px; width: 100%; }

        /* Dashboard & Section Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; margin-bottom: 20px; }
        .stat-card { background: #fff; padding: 16px; border-radius: 10px; border: 1px solid #e2e8f0; color: #1e293b; margin-bottom: 16px; }
        a.stat-card { text-decoration: none; display: flex; flex-direction: column; gap: 6px; margin-bottom: 0; }
        a.stat-card:hover { border-color: var(--accent); }
        .stat-top { display: flex; align-items: center; justify-content: space-between; color: #64748b; font-size: 0.85rem; }
        .stat-val { font-size: 1.45rem; font-weight: 700; color: #0f172a; }
        .section-header { background: #fff; padding: 16px 18px; border-radius: 10px; border: 1px solid #e2e8f0; margin-bottom: 16px; }
        .section-title { font-size: 1.15rem; font-weight: 700; color: #0f172a; }
        .section-subtitle { font-size: 0.85rem; color: #64748b; margin-top: 2px; }

        /* Layout & Form Helpers used by views */
        .flex { display: flex; }
        .flex-col { flex-direction: column; }
        .flex-1 { flex: 1; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .justify-end { justify-content: flex-end; }
        .gap-2 { gap: 8px; }
        .gap-3 { gap: 12px; }
        .gap-4 { gap: 16px; }
        .mb-6 { margin-bottom: 16px; }
        .mt-6 { margin-top: 16px; }
        .p-4 { padding: 12px 14px; }
        .px-3 { padding-left: 10px; padding-right: 10px; }
        .py-1\.5 { padding-top: 5px; padding-bottom: 5px; }
        .px-6 { padding-left: 14px; padding-right: 14px; }
        .py-4 { padding-top: 10px; padding-bottom: 10px; }
        .rounded-lg { border-radius: 7px; }
        .rounded-xl { border-radius: 10px; }
        .text-xs { font-size: 0.78rem; }
        .text-sm { font-size: 0.85rem; }
        .font-medium, .font-semibold { font-weight: 600; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-slate-400, .text-slate-500 { color: #64748b; }
        .text-slate-600, .text-ink { color: #1e293b; }
        .bg-slate-50 { background: #f8fafc; }
        .bg-white { background: #fff; }
        .overflow-x-auto { overflow-x: auto; }
        .overflow-hidden { overflow: hidden; }
        .whitespace-nowrap { white-space: nowrap; }

        .relative { position: relative; }
        .absolute { position: absolute; }
        .inset-y-0 { top: 0; bottom: 0; }
        .left-0 { left: 0; }
        .pl-3 { padding-left: 10px; }
        .pl-10 { padding-left: 34px !important; }
        .pointer-events-none { pointer-events: none; }

        .form-input {
            height: 36px;
            padding: 6px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.86rem;
            color: #0f172a;
            background: #fff;
            outline: none;
            min-width: 220px;
        }
        .form-input:focus { border-color: var(--accent); }
        .form-card { max-width: 720px; padding: 20px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-label { font-size: 0.85rem; font-weight: 600; color: #0f172a; }
        .form-label .req { color: #dc2626; }
        .form-control { width: 100%; height: 38px; padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.86rem; color: #0f172a; background: #fff; outline: none; }
        .form-control:focus { border-color: var(--accent); }
        .form-control.is-invalid { border-color: #ef4444; }
        .input-prefix-wrap { position: relative; display: flex; align-items: center; }
        .input-prefix { position: absolute; left: 10px; font-size: 0.78rem; font-weight: 700; color: #64748b; pointer-events: none; }
        .form-control.has-prefix { padding-left: 44px; }
        .form-error { font-size: 0.78rem; color: #dc2626; }
        .form-alert-error { margin-bottom: 16px; padding: 12px 14px; border-radius: 8px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: 0.84rem; }
        .form-alert-error ul { padding-left: 18px; margin: 0; }
        .form-actions { margin-top: 20px; padding-top: 16px; border-top: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .btn-secondary { display: inline-flex; align-items: center; gap: 6px; height: 36px; padding: 0 14px; background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.84rem; font-weight: 600; text-decoration: none; cursor: pointer; white-space: nowrap; }
        .btn-secondary:hover { background: #e2e8f0; }
        @media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } }

        .btn-primary,
        .content-area a[href*="create"],
        .content-area button[type="submit"]:not(.logout-btn) {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 36px;
            padding: 0 14px;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        /* Action buttons inside table */
        .content-area td a.px-3,
        .content-area td button.px-3 {
            height: auto;
            padding: 5px 10px;
            font-size: 0.78rem;
            border-radius: 6px;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
        }
        .text-brand-600 { color: #2563eb !important; background: #eff6ff !important; }
        .text-amber-600 { color: #b45309 !important; background: #fffbeb !important; }
        .text-red-600 { color: #dc2626 !important; background: #fef2f2 !important; }
        .content-area button.action-delete { height: auto; padding: 5px 10px; background: #fef2f2 !important; color: #dc2626 !important; border: 1px solid #fecaca; font-size: 0.78rem; border-radius: 6px; }
        .bg-emerald-50 { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }

        /* Table */
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 0.85rem; }
        th { background: #f8fafc; font-weight: 600; color: #475569; text-transform: uppercase; font-size: 0.74rem; letter-spacing: 0.04em; }
        tr:last-child td { border-bottom: none; }

        /* Pagination */
        nav[role="navigation"] { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        nav[role="navigation"] a,
        nav[role="navigation"] span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 30px;
            height: 30px;
            padding: 0 8px;
            border-radius: 6px;
            font-size: 0.82rem;
            text-decoration: none;
            color: #334155;
            background: #fff;
            border: 1px solid #cbd5e1;
        }
        nav[role="navigation"] span[aria-current="page"] span {
            background: var(--accent);
            color: #fff;
            border-color: var(--accent);
            min-width: 28px;
            height: 28px;
        }

        @media (min-width: 1024px) {
            .lg\:flex-row { flex-direction: row; }
            .lg\:items-center { align-items: center; }
            .lg\:justify-between { justify-content: space-between; }
            .lg\:w-auto { width: auto; }
            .lg\:w-72 { width: 18rem; }
        }
        @media (max-width: 768px) {
            .sidebar { width: var(--sidebar-collapsed); }
            .sidebar .label-text, .sidebar .brand-logo { display: none; }
            .sidebar .brand { justify-content: center; padding: 0; }
            .main-wrapper { margin-left: var(--sidebar-collapsed); }
            .content-area { padding: 14px; }
            .flex.items-center.gap-3 { flex-wrap: wrap; }
        }
            /* Clean white institutional topbar */
        .topbar {
            background: #ffffff !important;
            color: #1e293b !important;
            border-bottom: 1px solid #e5e7eb !important;
            box-shadow: 0 2px 10px rgba(15, 23, 42, .05) !important;
        }

        .topbar h4 {
            color: #1e293b !important;
            font-size: 1.08rem;
            font-weight: 750;
            margin: 0;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .institution-topbar-logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
            background: #ffffff;
            border-radius: 8px;
            flex-shrink: 0;
        }

        .topbar-right {
            color: #334155;
        }

        .topbar .profile-trigger,
        .topbar .topbar-icon-btn {
            color: #334155 !important;
        }

        .topbar .profile-trigger:hover,
        .topbar .topbar-icon-btn:hover {
            background: #f1f5f9 !important;
        }

        .topbar .profile-menu,
        .topbar .topbar-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 12px 30px rgba(15, 23, 42, .10);
        }
    </style>
</head>
<body>
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <a href="{{ route('dashboard') }}" class="brand-logo">
                <i class="fas fa-graduation-cap"></i>
                <span class="label-text">UNI-PORTAL</span>
            </a>
            <button type="button" class="toggle-btn" id="toggleSidebar" title="Menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        <ul class="nav-list">
            <li><a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard"><i class="fas fa-th-large"></i><span class="label-text">Dashboard</span></a></li>
            <li><a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" title="Students"><i class="fas fa-user-graduate"></i><span class="label-text">Students</span></a></li>
            <li><a href="{{ route('applications.index') }}" class="nav-link {{ request()->routeIs('applications.*') ? 'active' : '' }}" title="Admissions"><i class="fas fa-file-signature"></i><span class="label-text">Admissions</span></a></li>
            <li><a href="{{ route('programmes.index') }}" class="nav-link {{ request()->routeIs('programmes.*') ? 'active' : '' }}" title="Programmes"><i class="fas fa-layer-group"></i><span class="label-text">Programmes</span></a></li>
            <li><a href="{{ route('courses.index') }}" class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" title="Courses"><i class="fas fa-book-open"></i><span class="label-text">Courses</span></a></li>
            <li><a href="{{ route('results.index') }}" class="nav-link {{ request()->routeIs('results.*') ? 'active' : '' }}" title="Results"><i class="fas fa-chart-bar"></i><span class="label-text">Results</span></a></li>
            <li><a href="{{ route('payments.index') }}" class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}" title="Finance"><i class="fas fa-wallet"></i><span class="label-text">Finance</span></a></li>
            <li><a href="{{ route('workers.index') }}" class="nav-link {{ request()->routeIs('workers.*') ? 'active' : '' }}" title="Staff"><i class="fas fa-users-cog"></i><span class="label-text">Staff</span></a></li>
            <li><a href="{{ route('departments.index') }}" class="nav-link {{ request()->routeIs('departments.*') ? 'active' : '' }}" title="Departments"><i class="fas fa-building"></i><span class="label-text">Departments</span></a></li>
            <li><a href="{{ route('academic-years.index') }}" class="nav-link {{ request()->routeIs('academic-years.*') ? 'active' : '' }}" title="Academic Year"><i class="fas fa-calendar-alt"></i><span class="label-text">Academic Year</span></a></li>
            <li><a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" title="Users"><i class="fas fa-user-shield"></i><span class="label-text">Users</span></a></li>
            <li><a href="{{ route('settings.edit') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" title="Settings"><i class="fas fa-cog"></i><span class="label-text">Settings</span></a></li>
            <li><a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" title="Reports"><i class="fas fa-chart-bar"></i><span class="label-text">Reports</span></a></li>
            @if(auth()->user()?->canAccessActivityLogs())
            <li><a href="{{ route('activity-logs.index') }}" class="nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}" title="Activity Logs"><i class="fas fa-history"></i><span class="label-text">Activity Logs</span></a></li>
            @endif
        </ul>
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link logout-btn" title="Logout"><i class="fas fa-sign-out-alt"></i><span class="label-text">Logout</span></button>
            </form>
        </div>
    </aside>
    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
    @php($institution = \App\Models\InstitutionSetting::current())

    @if($institution->logo_path)
        <img
            src="{{ asset('storage/' . $institution->logo_path) }}"
            alt="Institution Logo"
            class="institution-topbar-logo"
        >
    @endif

    <h4>{{ $institution->institution_name }}</h4>
</div><div class="topbar-right">
                <div class="topbar-icon-wrap">
                    <button type="button" class="topbar-icon-btn" data-panel="notificationPanel" aria-label="Notifications" title="Notifications">
                        <i class="far fa-bell"></i>
                    </button>
                    <div class="topbar-panel" id="notificationPanel">
                        <h5><i class="far fa-bell"></i> Notifications</h5>
                        <div class="topbar-empty">Hakuna taarifa mpya kwa sasa.</div>
                    </div>
                </div>

                <div class="topbar-icon-wrap">
                    <button type="button" class="topbar-icon-btn" data-panel="messagePanel" aria-label="Messages" title="Messages">
                        <i class="far fa-envelope"></i>
                    </button>
                    <div class="topbar-panel" id="messagePanel">
                        <h5><i class="far fa-envelope"></i> Messages</h5>
                        <div class="topbar-empty">Hakuna ujumbe mpya kwa sasa.</div>
                    </div>
                </div>

                <div class="topbar-divider"></div>

                <div class="topbar-icon-wrap">
                    <button type="button" class="profile-trigger" id="profileTrigger" aria-expanded="false">
                        <span class="profile-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                        <span class="profile-info">
                            <span class="profile-name">{{ auth()->user()->name ?? 'User' }}</span>
                            <span class="profile-role">{{ auth()->user()->roles->pluck('name')->join(', ') ?: 'CMIS User' }}</span>
                        </span>
                        <i class="fas fa-chevron-down"></i>
                    </button>

                    <div class="profile-menu" id="profileMenu">
                        <div class="profile-summary">
                            <div class="profile-summary-name">{{ auth()->user()->name }}</div>
                            <div class="profile-summary-email">{{ auth()->user()->email }}</div>
                            <div class="profile-summary-role">{{ auth()->user()->roles->pluck('name')->join(', ') }}</div>
                        </div>
                        <a href="{{ route('settings.edit') }}"><i class="fas fa-user"></i> Profile / Account Settings</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>
        <main class="content-area">@yield('content')</main>
    </div>
    <script>
        const sidebar = document.getElementById('sidebar');

        function toggleSidebar() {
            sidebar.classList.toggle('collapsed');
        }

        document.getElementById('toggleSidebar')?.addEventListener('click', toggleSidebar);


        document.querySelectorAll('[data-panel]').forEach(button => {
            button.addEventListener('click', () => {
                const panel = document.getElementById(button.dataset.panel);
                const wasOpen = panel.classList.contains('open');
                document.querySelectorAll('.topbar-panel, .profile-menu').forEach(item => item.classList.remove('open'));
                if (!wasOpen) panel.classList.add('open');
            });
        });

        const profileTrigger = document.getElementById('profileTrigger');
        const profileMenu = document.getElementById('profileMenu');

        profileTrigger?.addEventListener('click', () => {
            const wasOpen = profileMenu.classList.contains('open');
            document.querySelectorAll('.topbar-panel, .profile-menu').forEach(item => item.classList.remove('open'));
            profileMenu.classList.toggle('open', !wasOpen);
            profileTrigger.setAttribute('aria-expanded', String(!wasOpen));
        });

        document.addEventListener('click', event => {
            if (!event.target.closest('.topbar-icon-wrap')) {
                document.querySelectorAll('.topbar-panel, .profile-menu').forEach(item => item.classList.remove('open'));
                profileTrigger?.setAttribute('aria-expanded', 'false');
            }
        });
    </script>
</body>
</html>



